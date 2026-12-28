<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create();
        $this->actingAs($this->owner);
    }

    private function expense(): array
    {
        $this->post('/categories', ['name' => 'Продукты', 'type' => 'expense', 'limit' => '300'])
            ->assertSessionHasNoErrors();

        return [
            'category_id' => $this->owner->categories()->firstOrFail()->id,
            'amount' => '180', 'date' => today()->toDateString(),
            'tags' => 'дом, семья, дом', 'description' => 'Магазин',
        ];
    }

    public function test_registration_login_and_logout(): void
    {
        $this->post('/logout')->assertRedirect('/login');
        $this->get('/transactions')->assertRedirect('/login');
        $data = ['email' => 'NEW@example.test', 'password' => 'Example123'];
        $this->post('/register', $data + ['name' => 'Анна', 'password_confirmation' => $data['password']])
            ->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'new@example.test']);
        $this->get('/')->assertOk()->assertSee('Добавьте расход');
        $this->post('/logout');
        $this->post('/login', $data)->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_monthly_balance_alert_and_recalculation(): void
    {
        $data = $this->expense();
        $salary = $this->owner->categories()->create(['type' => 'income', 'name' => 'Зарплата']);
        $this->post('/transactions', ['category_id' => $salary->id, 'amount' => '1200'] + $data);
        $this->post('/transactions', $data)->assertSessionHasNoErrors();
        $this->post('/transactions', ['amount' => '140'] + $data);
        $this->get('/')->assertOk()->assertSee('880,00')->assertSee('лимит превышен на 20,00');
        $last = $this->owner->latestTransaction;
        $this->put('/transactions/'.$last->id, ['amount' => '100', 'tags' => 'семья'] + $data)
            ->assertSessionHasNoErrors();
        $this->assertCount(1, $last->tags);
        $this->get('/')->assertSee('920,00')->assertDontSee('лимит превышен');
        $this->get('/categories')->assertSee('Осталось 20,00');
        $previous = today()->subMonthNoOverflow();
        $this->put('/transactions/'.$last->id, ['date' => $previous->toDateString()] + $data);
        $this->get('/?month='.$previous->format('Y-m'))->assertSee('−180,00');
        $this->get('/')->assertSee('1 020,00');
        $this->delete('/transactions/'.$last->id)->assertRedirect();
        $this->assertDatabaseMissing('tag_transaction', ['transaction_id' => $last->id]);
    }

    public function test_limits_and_invalid_input(): void
    {
        $data = $this->expense();
        foreach (['0', '-1', '1.999', '1e3', '1 2'] as $bad) {
            $this->post('/transactions', ['amount' => $bad] + $data)->assertSessionHasErrors('amount');
        }
        $this->post('/transactions', ['amount' => '300'] + $data);
        $this->get('/')->assertSee('месячный лимит исчерпан');
        $path = '/categories/'.$data['category_id'];
        $this->put($path, ['name' => 'Продукты', 'type' => 'income'])->assertSessionHasErrors('type');
        $this->delete($path)->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $data['category_id'], 'type' => 'expense']);
        $this->post('/categories', ['name' => 'Прочее', 'type' => 'expense', 'limit' => ''])->assertSessionHasNoErrors();
    }

    public function test_foreign_data_is_private(): void
    {
        $data = $this->expense();
        $this->post('/transactions', $data);
        $goal = $this->owner->goals()->create(['name' => 'Ноутбук', 'current_minor' => 50, 'target_minor' => 100]);
        $this->actingAs(User::factory()->create());
        foreach (['categories/'.$data['category_id'], 'transactions/'.$this->owner->latestTransaction->id, 'goals/'.$goal->id] as $path) {
            $this->get('/'.$path.'/edit')->assertForbidden();
            $this->delete('/'.$path)->assertForbidden();
            $this->put('/'.$path, [])->assertForbidden();
        }
        $this->post('/transactions', $data)->assertSessionHasErrors('category_id');
        $this->get('/')->assertDontSee('Магазин')->assertDontSee('Ноутбук');
        $this->get('/transactions')->assertDontSee('Продукты');
    }

    public function test_goal_progress(): void
    {
        $data = ['name' => 'Ноутбук', 'target' => '2000', 'current' => '500'];
        $this->post('/goals', $data)->assertSessionHasNoErrors();
        $this->get('/goals')->assertSee('25%')->assertSee('1 500,00');
        $path = '/goals/'.$this->owner->goals()->firstOrFail()->id;
        $this->put($path, ['current' => '2000'] + $data);
        $this->get('/')->assertSee('100%')->assertSee('достигнута');
        $this->delete($path);
        $this->get('/')->assertDontSee('Ноутбук');
    }

    public function test_search_sort_pagination_and_tags(): void
    {
        $data = $this->expense();
        for ($i = 1; $i <= 12; $i++) {
            $this->post('/transactions', ['amount' => (string) $i] + $data);
        }
        $this->assertDatabaseCount('tags', 2);
        $this->get('/transactions?search=МАГАЗИН&sort=amount')->assertOk()
            ->assertSee('page=2')->assertSeeInOrder(['12,00', '11,00']);
        $this->get('/transactions?search=СЕМЬЯ&page=2')->assertSee('Магазин');
        $this->get('/transactions?search=такси')->assertDontSee('Магазин');
    }
}

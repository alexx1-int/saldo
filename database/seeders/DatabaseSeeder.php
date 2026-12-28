<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function () {
            User::firstOrCreate(['email' => 'second@example.test'], [
                'name' => 'Алексей Орлов', 'password' => 'Budget2026',
            ]);
            $user = User::firstOrCreate(['email' => 'demo@example.test'], [
                'name' => 'Анна Волкова', 'password' => 'Budget2026',
            ]);
            if (! $user->wasRecentlyCreated) {
                return;
            }

            $categories = [];
            foreach (['Продукты' => 45000, 'Жильё' => 65000, 'Транспорт' => 12000, 'Кафе' => 10000,
                'Отдых' => 15000, 'Покупки' => 20000, 'Здоровье' => null, 'Зарплата' => null, 'Подработка' => null] as $name => $limit) {
                $categories[$name] = $user->categories()->create([
                    'name' => $name, 'limit_minor' => $limit,
                    'type' => in_array($name, ['Зарплата', 'Подработка']) ? 'income' : 'expense',
                ]);
            }
            $rows = [
                ['Зарплата', 260000, 'Зарплата за месяц'],
                ['Жильё', 50000, 'Аренда квартиры'],
                ['Кафе', 4230, 'Ужин с друзьями'],
                ['Транспорт', 5000, 'Проездной'],
                ['Продукты', 12030, 'Продукты на неделю'],
                ['Отдых', 5400, 'Билеты в театр'],
                ['Продукты', 9390, 'Покупки на рынке'],
                ['Жильё', 7800, 'Коммунальные услуги'],
                ['Отдых', 6200, 'Концерт'],
                ['Кафе', 3840, 'Обед в городе'],
                ['Покупки', 12900, 'Кроссовки'],
                ['Транспорт', 2140, 'Такси домой'],
                ['Подработка', 45000, 'Дизайн презентации'],
                ['Продукты', 8760, 'Покупки в супермаркете'],
                ['Кафе', 2350, 'Завтрак в кофейне'],
            ];
            $home = $user->tags()->create(['name' => 'дом']);
            foreach ($rows as $i => [$name, $amount, $description]) {
                $transaction = $user->transactions()->create([
                    'category_id' => $categories[$name]->id, 'amount_minor' => $amount,
                    'date' => today()->day(max(1, today()->day - count($rows) + $i + 1)),
                    'description' => $description,
                ]);
                if (in_array($name, ['Продукты', 'Жильё'])) {
                    $transaction->tags()->attach($home);
                }
            }

            foreach ([['Отпуск у моря', 350000, 245000], ['Новый ноутбук', 280000, 126000],
                ['Финансовая подушка', 600000, 168000]] as [$name,$target,$current]) {
                $user->goals()->create(['name' => $name, 'target_minor' => $target, 'current_minor' => $current]);
            }
        });
    }
}

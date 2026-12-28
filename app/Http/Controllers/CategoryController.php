<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\BudgetMonth;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $month = BudgetMonth::selected($request);
        $categories = $request->user()->categories()
            ->withSum(['transactions as total' => fn ($query) => $query->whereBetween('date', [
                $month->toDateString(), $month->endOfMonth()->toDateString(),
            ])], 'amount_minor')->orderBy('name')->get()->groupBy('type');

        return view('categories.index', compact('categories', 'month'));
    }

    public function create(): View
    {
        return view('categories.form', ['category' => new Category]);
    }

    public function edit(Category $category): View
    {
        return view('categories.form', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->categories()->create($this->fields($request));

        return to_route('categories.index')->with('success', 'Категория добавлена.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $fields = $this->fields($request, $category);
        DB::transaction(function () use ($category, $fields) {
            $category->refresh();
            if ($category->type !== $fields['type'] && $category->transactions()->exists()) {
                throw ValidationException::withMessages(['type' => 'У категории с операциями нельзя менять тип.']);
            }
            $category->update($fields);
        });

        return to_route('categories.index')->with('success', 'Категория обновлена.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        return DB::transaction(function () use ($category) {
            if ($category->transactions()->exists()) {
                return back()->with('error', 'Сначала перенесите операции в другую категорию.');
            }
            $category->delete();

            return to_route('categories.index')->with('success', 'Категория удалена.');
        });
    }

    private function fields(Request $request, ?Category $category = null): array
    {
        $unique = Rule::unique('categories')->where('user_id', $request->user()->id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', $unique->ignore($category)],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'limit' => ['exclude_unless:type,expense', ...Money::rules(optional: true)],
        ]);

        return [
            'name' => $data['name'],
            'type' => $data['type'],
            'limit_minor' => isset($data['limit']) ? Money::minor($data['limit']) : null,
        ];
    }
}

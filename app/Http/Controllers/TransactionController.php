<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use App\Support\BudgetMonth;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $month = BudgetMonth::selected($request);
        $categories = $request->user()->categories()->orderBy('name')->get();
        $category = $request->integer('category');
        $sort = $request->query('sort') === 'amount' ? 'amount' : 'date';
        $search = is_string($request->query('search')) ? mb_substr(trim($request->query('search')), 0, 100) : '';
        $query = $request->user()->transactions()->with(['category', 'tags'])
            ->whereBetween('date', [$month->toDateString(), $month->endOfMonth()->toDateString()]);
        if ($category) {
            $query->where('category_id', $category);
        }
        if ($search !== '') {
            $query->getConnection()->getPdo()->sqliteCreateFunction('fold', fn ($s) => mb_strtolower($s ?? ''), 1);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('instr(fold(description), fold(?)) > 0', [$search])
                    ->orWhereHas('tags', fn ($tag) => $tag->whereRaw('instr(fold(name), fold(?)) > 0', [$search]));
            });
        }
        $transactions = $query->orderByDesc($sort === 'amount' ? 'amount_minor' : 'date')
            ->orderByDesc('id')->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions', 'month', 'search', 'categories', 'category', 'sort'));
    }

    public function create(Request $request): View
    {
        return $this->form($request, new Transaction);
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        return $this->form($request, $transaction);
    }

    private function form(Request $request, Transaction $transaction): View
    {
        $categories = $request->user()->categories()->orderBy('name')->get()->groupBy('type');
        $month = BudgetMonth::selected($request);
        $date = $transaction->date ?? ($month->isPast() && ! $month->isCurrentMonth() ? $month : today());

        return view('transactions.form', compact('categories', 'transaction', 'date'));
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $transaction = new Transaction;
        $transaction->user()->associate($request->user());

        return $this->save($request, $transaction);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        return $this->save($request, $transaction);
    }

    private function save(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($request, $transaction) {
            $transaction->fill($request->safe()->only(['date', 'category_id', 'description']));
            $transaction->amount_minor = Money::minor($request->validated('amount'));
            $transaction->save();
            $ids = $request->tagNames()->map(fn ($name) => $request->user()->tags()->firstOrCreate(['name' => $name])->id);
            $transaction->tags()->sync($ids);
        });

        return to_route('transactions.index', ['month' => $transaction->date->format('Y-m')])
            ->with('success', 'Операция сохранена.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return to_route('transactions.index', ['month' => $transaction->date->format('Y-m')])
            ->with('success', 'Операция удалена.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\BudgetMonth;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $month = BudgetMonth::selected($request);
        $user = $request->user();
        $range = [$month->toDateString(), $month->endOfMonth()->toDateString()];
        $categories = $user->categories()
            ->withSum(['transactions as total' => fn ($q) => $q->whereBetween('date', $range)], 'amount_minor')
            ->get();
        $expenses = $categories->filter(fn (Category $item) => $item->isExpense())
            ->where('total', '>', 0)->sortByDesc('total')->values();
        $spent = $expenses->sum('total');
        $income = $categories->where('type', 'income')->sum('total');
        $goals = $user->goals()->latest('id')->get();
        $recent = $user->transactions()->with('category')->whereBetween('date', $range)
            ->orderByDesc('date')->orderByDesc('id')->limit(5)->get();

        $alerts = [];
        foreach ($expenses as $item) {
            if ($item->limit_minor && $item->total >= $item->limit_minor) {
                $excess = $item->total - $item->limit_minor;
                $alerts[] = '«'.$item->name.'» — '.($excess
                    ? 'лимит превышен на '.Money::format($excess).' BYN'
                    : 'месячный лимит исчерпан');
            }
        }
        foreach ($goals as $goal) {
            if ($goal->progress() === 100) {
                $alerts[] = 'Цель «'.$goal->name.'» достигнута';
            }
        }

        return view('dashboard', compact('month', 'expenses', 'spent', 'income', 'goals', 'recent', 'alerts'));
    }
}

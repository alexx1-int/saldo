<?php

namespace App\Http\Controllers;

use App\Models\Goal;
use App\Support\Money;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoalController extends Controller
{
    public function index(Request $request): View
    {
        return view('goals.index', ['goals' => $request->user()->goals()->latest('id')->get()]);
    }

    public function create(): View
    {
        return view('goals.form', ['goal' => new Goal]);
    }

    public function edit(Goal $goal): View
    {
        return view('goals.form', compact('goal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $goal = $request->user()->goals()->create($this->fields($request));

        return $this->saved($goal);
    }

    public function update(Request $request, Goal $goal): RedirectResponse
    {
        $goal->update($this->fields($request));

        return $this->saved($goal);
    }

    private function fields(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'current' => Money::rules(allowZero: true),
            'target' => Money::rules(),
        ]);

        return [
            'name' => $data['name'],
            'current_minor' => Money::minor($data['current']),
            'target_minor' => Money::minor($data['target']),
        ];
    }

    private function saved(Goal $goal): RedirectResponse
    {
        $message = $goal->progress() === 100 ? 'Цель «'.$goal->name.'» достигнута!' : 'Цель сохранена.';

        return to_route('goals.index')->with('success', $message);
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        $goal->delete();

        return to_route('goals.index')->with('success', 'Цель удалена.');
    }
}

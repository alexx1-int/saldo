<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Goal;
use App\Models\Transaction;
use App\Policies\BudgetPolicy;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        foreach ([Category::class, Transaction::class, Goal::class] as $model) {
            Gate::policy($model, BudgetPolicy::class);
        }

        Blade::directive('money', fn ($expression) => "<?php echo \\App\\Support\\Money::format($expression); ?>");
    }
}

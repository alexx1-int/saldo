@props(['month'])
<div class="month">
    @foreach ([-1,1] as $step)
        @if ($step === 1)
            <label>
                <i data-lucide="calendar-days"></i>
                {{ $month->translatedFormat('F Y') }}
                <input type="month" min="1900-01" max="2099-12" value="{{ $month->format('Y-m') }}" aria-label="Выбрать месяц" data-month>
            </label>
        @endif
        @php($period = $month->addMonths($step))
        <a aria-label="{{ $step === 1 ? 'Следующий месяц' : 'Предыдущий месяц' }}"
           @if ($period->year >= 1900 && $period->year <= 2099)
           href="{{ request()->fullUrlWithQuery(['month'=>$period->format('Y-m'), 'page'=>null]) }}"
           @endif><i data-lucide="chevron-{{ $step === 1 ? 'right' : 'left' }}"></i></a>
    @endforeach
</div>

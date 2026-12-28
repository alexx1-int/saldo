@props(['items','tags'=>false])
<div class="rows">
    @forelse($items as $item)
        <a class="row" href="{{ route('transactions.edit', $item) }}">
            <span class="badge {{ $item->category->type }}"><i data-lucide="{{ $item->category->icon() }}"></i></span>
            <span class="grow min-w-0">
                <strong class="block truncate">{{ $item->description ?? $item->category->name }}</strong>
                <span class="muted">{{ $item->category->name }} · {{ $item->date->format('d.m.Y') }}</span>
                @if($tags)
                    @foreach($item->tags as $tag)
                        <span class="tag">#{{ $tag->name }}</span>
                    @endforeach
                @endif
            </span>
            <strong class="amount {{ $item->category->type }}">{{ $item->category->isExpense() ? '−' : '+' }}@money($item->amount_minor) <small>BYN</small></strong>
            <i data-lucide="chevron-right"></i>
        </a>
    @empty
        <p class="empty">За выбранный период операций нет.</p>
    @endforelse
</div>

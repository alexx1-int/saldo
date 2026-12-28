@props(['goal'])
<a class="goal" href="{{ route('goals.edit',$goal) }}">
    <div class="between"><strong>{{ $goal->name }}</strong><b>{{ $goal->progress() }}%</b></div>
    <div class="track"><div style="width: {{ $goal->progress() }}%"></div></div>
    <p class="muted">@money($goal->current_minor) из @money($goal->target_minor) BYN</p>
</a>

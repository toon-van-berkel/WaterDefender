@props(['statistics' => [], 'label' => 'Statistics'])

@if ($statistics !== [])
    <div class="statistics-list" aria-label="{{ $label }}">
        @foreach ($statistics as $statistic)
            <div class="statistics-list__item">
                <strong>{{ $statistic['value'] }}</strong>
                <span>{{ $statistic['label'] }}</span>
            </div>
        @endforeach
    </div>
@endif

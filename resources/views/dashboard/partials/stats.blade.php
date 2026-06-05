<div class="metric-grid">
    @foreach ($stats as $stat)
        <div class="metric-card text-dark">
            <span>{{ $stat['label'] }}</span>
            <strong>{{ $stat['value'] }}</strong>
            <div class="mini-label">{{ $stat['note'] }}</div>
        </div>
    @endforeach
</div>

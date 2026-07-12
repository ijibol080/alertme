@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
    <div class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p class="subtitle">A quick visual overview of community hazard reports, recent submissions, and category distribution.</p>
        </div>
        <a class="button" href="{{ route('hazards.create') }}">Add Report</a>
    </div>

    <div class="grid stats">
        <div class="stat-card">
            <span>Total Reports</span>
            <strong>{{ $totalHazards }}</strong>
        </div>
        <div class="stat-card orange">
            <span>Reports Today</span>
            <strong>{{ $todayHazards }}</strong>
        </div>
        <div class="stat-card violet">
            <span>Reporters</span>
            <strong>{{ $reporterCount }}</strong>
        </div>
    </div>

    <div class="grid content-grid" style="margin-top: 18px;">
        <section class="panel">
            <div class="split-header">
                <h2>7-Day Report Activity</h2>
                <span class="muted">Data visualization</span>
            </div>
            @php
                $trendByDate = $trend->pluck('total', 'report_date');
                $maxTrend = max(1, (int) $trend->max('total'));
            @endphp
            <div class="trend">
                @for ($i = 6; $i >= 0; $i--)
                    @php
                        $date = now()->subDays($i);
                        $key = $date->format('Y-m-d');
                        $count = (int) ($trendByDate[$key] ?? 0);
                        $height = 8 + (($count / $maxTrend) * 140);
                    @endphp
                    <div class="trend-item">
                        <div class="trend-bar" style="height: {{ $height }}px;" title="{{ $count }} reports"></div>
                        <span class="trend-label">{{ $date->format('D') }}</span>
                    </div>
                @endfor
            </div>
        </section>

        <aside class="panel">
            <h2>Category Distribution</h2>
            @php
                $maxCategory = max(1, (int) $categoryCounts->max('total'));
            @endphp
            <div class="bar-list">
                @forelse ($categoryCounts as $category)
                    <div class="bar-row">
                        <div class="bar-label">
                            <span>{{ $category->category }}</span>
                            <span>{{ $category->total }}</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill" style="width: {{ max(8, ($category->total / $maxCategory) * 100) }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="muted">No category data yet.</p>
                @endforelse
            </div>
        </aside>
    </div>

    <section class="panel" style="margin-top: 18px;">
        <div class="split-header">
            <h2>Latest Hazard Reports</h2>
            <a class="button secondary" href="{{ route('hazards.index') }}">View All</a>
        </div>
        @include('hazards.partials.table', ['hazards' => $latestHazards, 'compact' => true])
    </section>
@endsection

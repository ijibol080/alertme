@extends('layouts.app', ['title' => 'Hazard Report List'])

@section('content')
    <div class="topbar">
        <div>
            <h1>Hazard Report List</h1>
            <p class="subtitle">Manage submitted reports from the web dashboard and Android mobile app.</p>
        </div>
        <a class="button" href="{{ route('hazards.create') }}">Add Report</a>
    </div>

    <section class="panel">
        <div class="split-header">
            <h2>Reports</h2>
            <span class="muted">{{ $hazards->total() }} total records</span>
        </div>
        @include('hazards.partials.table', ['hazards' => $hazards, 'compact' => false])
        <div class="pagination">{{ $hazards->links() }}</div>
    </section>
@endsection

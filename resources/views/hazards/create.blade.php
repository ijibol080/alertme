@extends('layouts.app', ['title' => 'Add Hazard Report'])

@section('content')
    <div class="topbar">
        <div>
            <h1>Add Hazard Report</h1>
            <p class="subtitle">Enter a new hazard report from the web server-side application.</p>
        </div>
    </div>

    <div class="panel">
        <form method="POST" action="{{ route('hazards.store') }}">
            @csrf
            @include('hazards.partials.form')
            <div class="actions" style="margin-top: 18px;">
                <button class="button" type="submit">Save Report</button>
                <a class="button secondary" href="{{ route('hazards.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection

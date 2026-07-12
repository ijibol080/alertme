@extends('layouts.app', ['title' => 'Edit Hazard Report'])

@section('content')
    <div class="topbar">
        <div>
            <h1>Edit Hazard Report</h1>
            <p class="subtitle">Update stored hazard details and reporter information.</p>
        </div>
    </div>

    <div class="panel">
        <form method="POST" action="{{ route('hazards.update', $hazard) }}">
            @csrf
            @method('PUT')
            @include('hazards.partials.form')
            <div class="actions" style="margin-top: 18px;">
                <button class="button" type="submit">Update Report</button>
                <a class="button secondary" href="{{ route('hazards.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection

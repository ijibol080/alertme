@extends('layouts.app', ['title' => 'User/Reporter Information'])

@section('content')
    <div class="topbar">
        <div>
            <h1>User/Reporter Information</h1>
            <p class="subtitle">Reporter names, report counts, and latest submission times.</p>
        </div>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Reporter</th>
                    <th>Total Reports</th>
                    <th>Latest Report</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reporters as $reporter)
                    <tr>
                        <td>{{ $reporter->user_name ?: 'Anonymous Reporter' }}</td>
                        <td>{{ $reporter->total }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($reporter->latest_report)->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="muted">No reporter information yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $reporters->links() }}</div>
    </div>
@endsection

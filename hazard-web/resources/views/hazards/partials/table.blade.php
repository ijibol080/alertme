<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Reporter</th>
                <th>Category</th>
                <th>Detail</th>
                <th>Description</th>
                <th>Coordinates</th>
                <th>Device</th>
                <th>Date and Time</th>
                @unless ($compact ?? false)
                    <th>Actions</th>
                @endunless
            </tr>
        </thead>
        <tbody>
            @forelse ($hazards as $hazard)
                <tr>
                    <td>{{ $hazard->id }}</td>
                    <td>{{ $hazard->user_name ?: 'Anonymous Reporter' }}</td>
                    <td><span class="badge">{{ $hazard->category }}</span></td>
                    <td>{{ $hazard->hazard_detail ?: '-' }}</td>
                    <td class="description">{{ $hazard->description }}</td>
                    <td>{{ number_format($hazard->latitude, 6) }}, {{ number_format($hazard->longitude, 6) }}</td>
                    <td>{{ $hazard->device_info }}</td>
                    <td>{{ optional($hazard->timestamp)->format('d M Y, h:i A') }}</td>
                    @unless ($compact ?? false)
                        <td>
                            <div class="actions">
                                <a class="button secondary" href="{{ route('hazards.edit', $hazard) }}">Edit</a>
                                <form class="inline-form" method="POST" action="{{ route('hazards.destroy', $hazard) }}" onsubmit="return confirm('Delete this hazard report?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="button danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    @endunless
                </tr>
            @empty
                <tr>
                    <td colspan="{{ ($compact ?? false) ? 8 : 9 }}" class="muted">No hazard reports found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

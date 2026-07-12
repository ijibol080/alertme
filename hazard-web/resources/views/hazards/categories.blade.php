@extends('layouts.app', ['title' => 'Categories List'])

@section('content')
    <div class="topbar">
        <div>
            <h1>Categories List</h1>
            <p class="subtitle">Maintain hazard category options used by report forms and mobile submissions.</p>
        </div>
        <a class="button secondary" href="{{ route('hazards.index') }}">Back to Reports</a>
    </div>

    <div class="grid content-grid">
        <section class="panel">
            <div class="split-header">
                <h2>Current Categories</h2>
                <span class="muted">{{ $categories->count() }} categories</span>
            </div>

            <div class="category-list" style="margin-top: 0;">
                @forelse ($categories as $category)
                    <div class="category-item">
                        <div>
                            <strong>{{ $category->name }}</strong>
                            <div class="muted">{{ $categoryCounts[$category->name] ?? 0 }} reports using this category</div>
                        </div>
                        <form method="POST" action="{{ route('hazards.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button class="button danger" type="submit">Remove</button>
                        </form>
                    </div>
                @empty
                    <p class="muted">No categories yet.</p>
                @endforelse
            </div>
        </section>

        <aside class="panel">
            <h2>Add Category</h2>
            <p class="subtitle" style="margin-bottom: 16px;">Create new hazard types for future reports.</p>

            <form method="POST" action="{{ route('hazards.categories.store') }}">
                @csrf
                <div class="form-row">
                    <label for="name">Category Name</label>
                    <input id="name" name="name" placeholder="Example: Electrical Hazards" required maxlength="100">
                </div>
                <button class="button" type="submit" style="margin-top: 12px; width: 100%;">Add Category</button>
            </form>
        </aside>
    </div>
@endsection

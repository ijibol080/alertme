<?php

namespace App\Http\Controllers;

use App\Models\Hazard;
use App\Models\HazardCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HazardController extends Controller
{
    public function dashboard(): View
    {
        $totalHazards = Hazard::count();
        $todayHazards = Hazard::whereDate('timestamp', today())->count();
        $reporterCount = Hazard::whereNotNull('user_name')->distinct('user_name')->count('user_name');
        $latestHazards = Hazard::latest('timestamp')->take(5)->get();
        $categoryCounts = Hazard::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();
        $trend = Hazard::query()
            ->selectRaw('DATE(timestamp) as report_date, COUNT(*) as total')
            ->where('timestamp', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('report_date')
            ->orderBy('report_date')
            ->get();

        return view('hazards.dashboard', [
            'totalHazards' => $totalHazards,
            'todayHazards' => $todayHazards,
            'reporterCount' => $reporterCount,
            'latestHazards' => $latestHazards,
            'categoryCounts' => $categoryCounts,
            'trend' => $trend,
        ]);
    }

    public function index(): View
    {
        $hazards = Hazard::latest('timestamp')->paginate(10);

        return view('hazards.index', [
            'hazards' => $hazards,
        ]);
    }

    public function categories(): View
    {
        $categories = HazardCategory::orderBy('name')->get();
        $categoryCounts = Hazard::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return view('hazards.categories', [
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
        ]);
    }

    public function create(): View
    {
        $categories = HazardCategory::orderBy('name')->get();

        return view('hazards.create', [
            'hazard' => new Hazard([
                'category' => $categories->first()?->name,
                'hazard_detail' => null,
                'device_info' => 'Web Browser',
                'timestamp' => now(),
            ]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Hazard::create($this->validatedHazard($request));

        return redirect()
            ->route('hazards.index')
            ->with('status', 'Hazard report added successfully.');
    }

    public function edit(Hazard $hazard): View
    {
        return view('hazards.edit', [
            'hazard' => $hazard,
            'categories' => HazardCategory::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Hazard $hazard): RedirectResponse
    {
        $hazard->update($this->validatedHazard($request));

        return redirect()
            ->route('hazards.index')
            ->with('status', 'Hazard report updated successfully.');
    }

    public function destroy(Hazard $hazard): RedirectResponse
    {
        $hazard->delete();

        return redirect()
            ->route('hazards.index')
            ->with('status', 'Hazard report deleted successfully.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:hazard_categories,name'],
        ]);

        HazardCategory::create($data);

        return redirect()
            ->route('hazards.categories')
            ->with('status', 'Hazard category added successfully.');
    }

    public function destroyCategory(HazardCategory $category): RedirectResponse
    {
        if (Hazard::where('category', $category->name)->exists()) {
            return redirect()
                ->route('hazards.categories')
                ->withErrors('This category is being used by hazard reports and cannot be deleted yet.');
        }

        $category->delete();

        return redirect()
            ->route('hazards.categories')
            ->with('status', 'Hazard category deleted successfully.');
    }

    private function validatedHazard(Request $request): array
    {
        $data = $request->validate([
            'user_name' => ['nullable', 'string', 'max:100'],
            'category' => ['required', Rule::exists('hazard_categories', 'name')],
            'hazard_detail' => [
                'nullable',
                'string',
                'max:100',
                Rule::in(config('hazards.details')[$request->input('category')] ?? []),
            ],
            'description' => ['required', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'device_info' => ['nullable', 'string', 'max:255'],
            'timestamp' => ['nullable', 'date'],
        ]);

        $data['user_name'] = $data['user_name'] ?: 'Anonymous Reporter';
        $data['device_info'] = $data['device_info'] ?: 'Web Browser';
        $data['timestamp'] = $data['timestamp'] ?? now();

        return $data;
    }
}

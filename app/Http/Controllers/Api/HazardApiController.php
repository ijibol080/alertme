<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hazard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;
use Throwable;

class HazardApiController extends Controller
{
    public function index(): JsonResponse
    {
        $hazards = Hazard::latest('timestamp')->get()->map(fn (Hazard $hazard): array => [
            'id' => $hazard->id,
            'user_name' => $hazard->user_name,
            'category' => $hazard->category,
            'hazard_detail' => $hazard->hazard_detail,
            'marker_icon' => $this->markerIcon($hazard->hazard_detail, $hazard->category),
            'marker_url' => $this->markerUrl($hazard->hazard_detail, $hazard->category),
            'description' => $hazard->description,
            'latitude' => $hazard->latitude,
            'longitude' => $hazard->longitude,
            'device_info' => $hazard->device_info,
            'timestamp' => optional($hazard->timestamp)->format('Y-m-d H:i:s'),
            'formatted_time' => optional($hazard->timestamp)->format('d M Y, h:i A'),
        ]);

        return response()->json($hazards);
    }

    public function details(): JsonResponse
    {
        return response()->json(config('hazards.details'));
    }

    public function locationName(Request $request): JsonResponse
    {
        $data = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $locationName = $this->lookupLocationName((float) $data['latitude'], (float) $data['longitude']);

        if ($locationName === null) {
            return response()->json([
                'message' => 'Location name could not be identified.',
                'location_name' => null,
            ], 404);
        }

        return response()->json([
            'location_name' => $locationName,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! $request->filled('user_name') && $request->filled('name')) {
            $request->merge([
                'user_name' => $request->input('name'),
            ]);
        }

        $request->merge([
            'category' => $this->normalizeCategory($request->input('category')),
            'hazard_detail' => $this->normalizeHazardDetail($request->input('hazard_detail')),
        ]);

        $hazardDetails = config('hazards.details');

        $data = $request->validate([
            'user_name' => ['nullable', 'string', 'max:100'],
            'category' => ['required', Rule::exists('hazard_categories', 'name')],
            'hazard_detail' => [
                'nullable',
                'string',
                'max:100',
                Rule::in($hazardDetails[$request->input('category')] ?? []),
            ],
            'description' => ['required', 'string', 'max:5000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'device_info' => ['nullable', 'string', 'max:255'],
        ]);

        $data['user_name'] = $data['user_name'] ?: 'Anonymous Reporter';
        $data['device_info'] = $data['device_info'] ?? 'Mobile App';
        $data['timestamp'] = now();

        $hazard = Hazard::create($data);

        return response()->json([
            'message' => 'Success',
            'hazard' => [
                'id' => $hazard->id,
                'user_name' => $hazard->user_name,
                'category' => $hazard->category,
                'hazard_detail' => $hazard->hazard_detail,
                'marker_icon' => $this->markerIcon($hazard->hazard_detail, $hazard->category),
                'marker_url' => $this->markerUrl($hazard->hazard_detail, $hazard->category),
                'description' => $hazard->description,
                'latitude' => $hazard->latitude,
                'longitude' => $hazard->longitude,
                'device_info' => $hazard->device_info,
                'timestamp' => optional($hazard->timestamp)->format('Y-m-d H:i:s'),
            ],
        ], 201);
    }

    private function markerIcon(?string $hazardDetail, ?string $category): string
    {
        $markers = config('hazards.markers');

        if ($hazardDetail && isset($markers[$hazardDetail])) {
            return $markers[$hazardDetail];
        }

        return match ($category) {
            'Road Hazards' => 'road',
            'Environmental Hazards' => 'environment',
            'Building Hazards' => 'building',
            default => 'hazard',
        };
    }

    private function markerUrl(?string $hazardDetail, ?string $category): string
    {
        $markerIcon = $this->markerIcon($hazardDetail, $category);
        $markerFile = config('hazards.marker_files')[$markerIcon]
            ?? config('hazards.marker_files.hazard');

        return url($markerFile);
    }

    private function normalizeCategory(mixed $category): mixed
    {
        if (! is_string($category)) {
            return $category;
        }

        $normalized = trim($category);

        return [
            'Road Hazard' => 'Road Hazards',
            'Environmental Hazard' => 'Environmental Hazards',
            'Enviromental Hazard' => 'Environmental Hazards',
            'Enviromental Hazards' => 'Environmental Hazards',
            'Building Hazard' => 'Building Hazards',
        ][$normalized] ?? $normalized;
    }

    private function normalizeHazardDetail(mixed $hazardDetail): mixed
    {
        if (! is_string($hazardDetail)) {
            return $hazardDetail;
        }

        $normalized = trim($hazardDetail);

        return [
            'Road Accident' => 'Accident',
        ][$normalized] ?? $normalized;
    }

    private function lookupLocationName(float $latitude, float $longitude): ?string
    {
        try {
            $response = Http::timeout(4)
                ->withHeaders([
                    'Accept-Language' => 'en',
                    'User-Agent' => config('services.nominatim.user_agent'),
                ])
                ->get(rtrim((string) config('services.nominatim.url'), '/').'/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

            if (! $response->successful()) {
                return null;
            }

            $payload = $response->json();

            return $this->shortLocationName($payload)
                ?? ($payload['display_name'] ?? null);
        } catch (Throwable) {
            return null;
        }
    }

    private function shortLocationName(array $payload): ?string
    {
        $address = $payload['address'] ?? [];

        foreach (['amenity', 'building', 'shop', 'tourism', 'office', 'road', 'neighbourhood', 'suburb', 'village', 'town', 'city'] as $key) {
            if (! empty($address[$key])) {
                return $address[$key];
            }
        }

        return $payload['name'] ?? null;
    }
}

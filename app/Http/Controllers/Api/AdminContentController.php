<?php

namespace App\Http\Controllers\Api;

use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\Reservation;
use App\Models\TourPackage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\Rule;

class AdminContentController extends BaseController
{
    public function destinations(): JsonResponse
    {
        return response()->json(Destination::orderBy('name')->paginate(100));
    }

    public function storeDestination(Request $request): JsonResponse
    {
        $destination = Destination::create($this->validateDestination($request));

        return response()->json($destination, 201);
    }

    public function updateDestination(Request $request, Destination $destination): JsonResponse
    {
        $destination->update($this->validateDestination($request, $destination));

        return response()->json($destination->refresh());
    }

    public function destroyDestination(Destination $destination): JsonResponse
    {
        if ($destination->tourPackages()->exists()) {
            return response()->json([
                'message' => 'Remove or reassign this destination’s tour packages before deleting it.',
            ], 409);
        }

        $destination->delete();

        return response()->json(['message' => 'Destination deleted.']);
    }

    public function tours(): JsonResponse
    {
        return response()->json(
            TourPackage::with('destination:id,name,slug')->orderBy('title')->paginate(100)
        );
    }

    public function storeTour(Request $request): JsonResponse
    {
        $tour = TourPackage::create($this->validateTour($request));

        return response()->json($tour->load('destination:id,name,slug'), 201);
    }

    public function updateTour(Request $request, TourPackage $tourPackage): JsonResponse
    {
        $tourPackage->update($this->validateTour($request, $tourPackage));

        return response()->json($tourPackage->refresh()->load('destination:id,name,slug'));
    }

    public function destroyTour(TourPackage $tourPackage): JsonResponse
    {
        if ($tourPackage->reservations()->exists()) {
            return response()->json([
                'message' => 'This tour has reservations and cannot be deleted.',
            ], 409);
        }

        $tourPackage->delete();

        return response()->json(['message' => 'Tour package deleted.']);
    }

    public function reservations(): JsonResponse
    {
        return response()->json(
            Reservation::with('tourPackage:id,title,slug')->latest()->paginate(100)
        );
    }

    public function updateReservationStatus(Request $request, Reservation $reservation): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'cancelled'])],
        ]);

        $reservation->update($validated);

        return response()->json($reservation->refresh()->load('tourPackage:id,title,slug'));
    }

    public function inquiries(): JsonResponse
    {
        return response()->json(ContactInquiry::latest()->paginate(100));
    }

    public function destroyInquiry(ContactInquiry $contactInquiry): JsonResponse
    {
        $contactInquiry->delete();

        return response()->json(['message' => 'Contact inquiry deleted.']);
    }

    private function validateDestination(Request $request, ?Destination $destination = null): array
    {
        $required = $destination ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'name' => [...$required, 'string', 'max:255'],
            'slug' => [...$required, 'string', 'max:255', Rule::unique('destinations', 'slug')->ignore($destination?->id)],
            'country' => [...$required, 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'excerpt' => [...$required, 'string', 'max:300'],
            'description' => [...$required, 'string'],
            'image_url' => [...$required, 'url', 'max:2048'],
            'tag' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ]);
    }

    private function validateTour(Request $request, ?TourPackage $tourPackage = null): array
    {
        $required = $tourPackage ? ['sometimes', 'required'] : ['required'];

        return $request->validate([
            'destination_id' => [...$required, 'integer', 'exists:destinations,id'],
            'title' => [...$required, 'string', 'max:255'],
            'slug' => [...$required, 'string', 'max:255', Rule::unique('tour_packages', 'slug')->ignore($tourPackage?->id)],
            'excerpt' => [...$required, 'string', 'max:300'],
            'description' => [...$required, 'string'],
            'image_url' => [...$required, 'url', 'max:2048'],
            'duration_days' => [...$required, 'integer', 'min:1', 'max:65535'],
            'price' => [...$required, 'numeric', 'min:0', 'max:99999999.99'],
            'tag' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ]);
    }
}

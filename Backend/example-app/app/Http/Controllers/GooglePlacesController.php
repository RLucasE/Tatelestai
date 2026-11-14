<?php

namespace App\Http\Controllers;

use App\Services\GooglePlacesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GooglePlacesController extends Controller
{
    protected GooglePlacesService $googlePlacesService;

    public function __construct(GooglePlacesService $googlePlacesService)
    {
        $this->googlePlacesService = $googlePlacesService;
    }

    /**
     * Search places by text query
     */
    public function searchPlaces(Request $request): JsonResponse
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        $results = $this->googlePlacesService->searchPlaces(
            $request->input('query'),
            $request->input('lat'),
            $request->input('lng')
        );

        $status = $results['status'] ?? 'error';
        if (! in_array($status, ['OK', 'ZERO_RESULTS'], true)) {
            return $this->unavailableResponse($status, $results['message'] ?? null, 'results');
        }

        return response()->json($results);
    }

    /**
     * Get place details by place ID
     */
    public function getPlaceDetails(string $placeId): JsonResponse
    {
        $details = $this->googlePlacesService->getPlaceDetails($placeId);

        if ($details['status'] === 'error' || $details['status'] !== 'OK') {
            return response()->json([
                'message' => 'No se pudo obtener información del lugar',
                'error' => $details['status'] ?? 'UNKNOWN_ERROR',
            ], 404);
        }

        return response()->json($details);
    }

    /**
     * Autocomplete search
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $request->validate([
            'input' => 'required|string|min:2',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
        ]);

        $results = $this->googlePlacesService->autocomplete(
            $request->input('input'),
            $request->input('lat'),
            $request->input('lng')
        );

        $status = $results['status'] ?? 'error';
        if (! in_array($status, ['OK', 'ZERO_RESULTS'], true)) {
            return $this->unavailableResponse($status, $results['message'] ?? null, 'predictions');
        }

        return response()->json($results);
    }

    private function unavailableResponse(string $status, ?string $customMessage, string $collectionKey): JsonResponse
    {
        $httpStatus = $status === 'INVALID_REQUEST' ? 422 : 503;

        $message = $customMessage ?: match ($status) {
            'API_KEY_MISSING', 'REQUEST_DENIED' => 'La búsqueda en Google Places no está disponible en este momento. Podés ubicar tu local manualmente en el mapa.',
            'OVER_QUERY_LIMIT' => 'El servicio de Google Places alcanzó el límite temporal de consultas. Probá nuevamente o usá la ubicación manual en el mapa.',
            'INVALID_REQUEST' => 'La consulta de búsqueda no es válida.',
            default => 'No pudimos consultar Google Places en este momento. Podés ubicar tu local manualmente en el mapa.',
        };

        return response()->json([
            'status' => $status,
            'error_code' => 'GOOGLE_PLACES_UNAVAILABLE',
            'message' => $message,
            $collectionKey => [],
        ], $httpStatus);
    }
}

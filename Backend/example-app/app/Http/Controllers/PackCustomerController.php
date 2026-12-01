<?php

namespace App\Http\Controllers;

use App\Actions\Offers\SearchOffersAction;
use App\Enums\OfferState;
use App\Http\Resources\PackOfferResource;
use App\Models\Offer;
use App\Search\DTOs\SearchQueryDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PackCustomerController extends Controller
{
    private const DEFAULT_LATITUDE = -24.7885;

    private const DEFAULT_LONGITUDE = -65.4105;

    public function __construct(
        private readonly SearchOffersAction $searchOffersAction,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $page = (int) $request->get('page', 1);
        $perPage = $request->filled('per_page')
            ? max(1, min((int) $request->get('per_page'), 100))
            : 20;

        $allowedSorts = ['distance', 'discount', 'expiration', 'price_asc'];
        $sortBy = in_array($request->get('sort_by'), $allowedSorts, true)
            ? $request->get('sort_by')
            : 'distance';

        $hasSearch = $request->filled('search');
        $hasGeo = $request->filled('lat') && $request->filled('lng');
        $hasEstablishment = $request->filled('food_establishment_id');

        if (($hasSearch || $hasGeo) && ! $hasEstablishment) {
            $searchQueryDTO = new SearchQueryDTO(
                query: $hasSearch ? trim($request->get('search')) : '',
                page: $page,
                perPage: $perPage,
                latitude: $hasGeo ? (float) $request->get('lat') : null,
                longitude: $hasGeo ? (float) $request->get('lng') : null,
                radiusKm: $request->filled('radius') ? (float) $request->get('radius') : 5.0,
                sortBy: $sortBy,
            );

            $packs = $this->searchOffersAction->execute($searchQueryDTO);

            if ($sortBy === 'discount') {
                $packs = $packs->sortByDesc(function (Offer $offer) {
                    return $offer->minimum_value > 0
                        ? ($offer->minimum_value - $offer->price) / $offer->minimum_value
                        : 0;
                })->values();
            }

            return response()->json([
                'data' => PackOfferResource::collection($packs)->resolve(),
                'current_page' => $page,
                'per_page' => $perPage,
                'has_more' => $packs->count() === $perPage,
            ]);
        }

        $query = Offer::query()
            ->where('offers.state', OfferState::ACTIVE->value)
            ->where('offers.expiration_datetime', '>=', now())
            ->where(function ($q) {
                $q->whereNull('offers.visible_from')
                    ->orWhere('offers.visible_from', '<=', now());
            })
            ->with([
                'foodEstablishment:id,name,address,phone,establishment_type_id,latitude,longitude,rating_average,reviews_count,recent_rating_average,recent_reviews_count',
                'foodEstablishment.establishmentType:id,name',
            ]);

        if ($hasEstablishment) {
            $query->where('offers.food_establishment_id', (int) $request->get('food_establishment_id'));
        }

        match ($sortBy) {
            'price_asc' => $query->orderBy('offers.price', 'asc'),
            'expiration' => $query->orderBy('offers.expiration_datetime', 'asc'),
            'discount' => $query->orderByRaw(
                'CASE WHEN offers.minimum_value > 0 THEN (offers.minimum_value - offers.price) * 1.0 / offers.minimum_value ELSE 0 END DESC'
            ),
            default => $this->applyDistanceSort(
                $query,
                $hasGeo ? (float) $request->get('lat') : self::DEFAULT_LATITUDE,
                $hasGeo ? (float) $request->get('lng') : self::DEFAULT_LONGITUDE
            ),
        };

        $query->orderBy('offers.id', 'desc');

        $packs = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => PackOfferResource::collection($packs->getCollection())->resolve(),
            'current_page' => $packs->currentPage(),
            'per_page' => $packs->perPage(),
            'has_more' => $packs->hasMorePages(),
        ]);
    }

    private function applyDistanceSort($query, float $refLat, float $refLng): void
    {
        $cosLat = cos(deg2rad($refLat));
        $cosLatSq = $cosLat * $cosLat;

        $query->leftJoin('food_establishments', 'food_establishments.id', '=', 'offers.food_establishment_id')
            ->select('offers.*')
            ->orderByRaw('CASE WHEN food_establishments.latitude IS NULL OR food_establishments.longitude IS NULL THEN 1 ELSE 0 END ASC')
            ->orderByRaw(
                '((food_establishments.latitude - ?) * (food_establishments.latitude - ?) + ? * (food_establishments.longitude - ?) * (food_establishments.longitude - ?)) ASC',
                [$refLat, $refLat, $cosLatSq, $refLng, $refLng]
            );
    }

    public function show(int $id): JsonResponse
    {
        $pack = Offer::with([
            'foodEstablishment:id,name,address,phone,establishment_type_id,latitude,longitude,rating_average,reviews_count,recent_rating_average,recent_reviews_count',
            'foodEstablishment.establishmentType:id,name',
        ])
            ->where('state', OfferState::ACTIVE->value)
            ->where('expiration_datetime', '>=', now())
            ->where(function ($q) {
                $q->whereNull('visible_from')
                    ->orWhere('visible_from', '<=', now());
            })
            ->find($id);

        if (! $pack) {
            return response()->json([
                'message' => 'Pack no encontrado',
            ], 404);
        }

        return response()->json([
            'message' => 'Pack obtenido exitosamente',
            'data' => new PackOfferResource($pack),
        ], 200);
    }
}

<?php

namespace App\Search\Adapters;

use App\Contracts\Search\SearchServiceInterface;
use App\Models\Offer;
use App\Search\DTOs\SearchQueryDTO;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

class TypesenseSearchAdapter implements SearchServiceInterface
{
    public function searchOffers(SearchQueryDTO $query): Collection
    {
        try {
            return $this->performSearch($query);
        } catch (Throwable $e) {
            Log::error('Error executing search with Typesense', [
                'query' => $query->query,
                'state' => $query->state,
                'page' => $query->page,
                'error' => $e->getMessage(),
            ]);

            return collect();
        }
    }

    /**
     * Perform the Scout query and eager load relationships.
     * Exposed as public/protected so it can be mocked or tested independently.
     */
    public function performSearch(SearchQueryDTO $query): Collection
    {
        $now = now()->timestamp;
        $filterConditions = [
            "state:={$query->state}",
            "expiration_datetime:>={$now}",
            "visible_from:<={$now}",
        ];

        $options = [];

        if ($query->hasGeoFilter() && $query->radiusKm !== null) {
            $filterConditions[] = "_geoloc:({$query->latitude}, {$query->longitude}, {$query->radiusKm} km)";
        }

        $sortByOption = match ($query->sortBy) {
            'price_asc' => 'price:asc',
            'expiration' => 'expiration_datetime:asc',
            'distance' => $query->hasGeoFilter()
                ? "_geoloc({$query->latitude}, {$query->longitude}):asc"
                : null,
            default => $query->hasGeoFilter()
                ? "_geoloc({$query->latitude}, {$query->longitude}):asc"
                : null,
        };

        if ($sortByOption !== null) {
            $options['sort_by'] = $sortByOption;
        }

        $options['filter_by'] = implode(' && ', $filterConditions);

        $searchQuery = trim($query->query);
        $scoutQuery = $searchQuery === '' ? '*' : $searchQuery;

        $paginator = Offer::search($scoutQuery)
            ->options($options)
            ->paginate($query->perPage, 'page', $query->page);

        $paginator->load([
            'foodEstablishment' => fn ($q) => $q->select(
                'id',
                'name',
                'address',
                'latitude',
                'longitude',
                'rating_average',
                'reviews_count',
                'recent_rating_average',
                'recent_reviews_count'
            ),
        ]);

        return $paginator->getCollection();
    }

    public function indexOffer(int $offerId): void
    {
        Offer::with('foodEstablishment')
            ->findOrFail($offerId)
            ->searchable();
    }

    public function indexOffers(array $offerIds): void
    {
        if (empty($offerIds)) {
            return;
        }

        Offer::with('foodEstablishment')
            ->whereIn('id', $offerIds)
            ->get()
            ->searchable();
    }

    public function removeOfferFromIndex(int $offerId): void
    {
        Offer::findOrFail($offerId)->unsearchable();
    }

    public function flushIndex(): void
    {
        try {
            app(\Laravel\Scout\EngineManager::class)->engine()->deleteIndex((new Offer)->searchableAs());
        } catch (Throwable) {
            Offer::removeAllFromSearch();
        }
    }

    public function reindexAll(): void
    {
        Offer::makeAllSearchable();
    }
}

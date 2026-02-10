<?php

namespace App\Http\Controllers;

use App\Http\Requests\Store\CanDeliverRequest;
use App\Http\Requests\Store\NearbyRequest;
use App\Http\Requests\Store\ShowRequest;
use App\Http\Requests\Store\StoreRequest;
use App\Http\Resources\StoreResource;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class StoreController extends Controller
{
    public const PER_PAGE = 10;

    public const DEFAULT_NEARBY_RADIUS_KM = 50;

    public function canDeliver(CanDeliverRequest $request)
    {
        $location = $request->getLocation();

        $stores = Store::byDistance($location)
            ->whereRaw('ST_Distance_Sphere(location, ?) <= delivery_distance * 1000', [$location])
            ->paginate(self::PER_PAGE);

        return StoreResource::collection($stores);
    }

    public function nearby(NearbyRequest $request)
    {
        $location = $request->getLocation();
        $radiusMetres = $request->validated('radius', self::DEFAULT_NEARBY_RADIUS_KM) * 1000;

        $stores = Store::byDistance($location)
            ->whereRaw('ST_Distance_Sphere(location, ?) <= ?', [$location, $radiusMetres])
            ->paginate(self::PER_PAGE);

        return StoreResource::collection($stores);
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $store = $request->store();

        return StoreResource::make($store)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Store $store, ShowRequest $request): StoreResource
    {
        if ($request->containsPoint()) {
            $store->calculateDistanceTo(
                $request->validated('latitude'),
                $request->validated('longitude'),
            );
        }

        return StoreResource::make($store);
    }
}

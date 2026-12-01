<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GraphHopperProxyController extends Controller
{
    private const FORWARDED_PARAMETERS = [
        'instructions',
        'type',
        'locale',
        'calc_points',
        'points_encoded',
        'elevation',
        'profile',
        'weighting',
        'algorithm',
        'details',
        'snap_preventions',
        'ch.disable',
    ];

    public function __invoke(Request $request)
    {
        $apiKey = config('services.graphhopper.api_key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            return response()->json([
                'message' => 'Le service de calcul d’itinéraire n’est pas configuré.',
            ], 503);
        }

        [$points, $options] = $this->parseQueryString(
            (string) $request->server('QUERY_STRING', '')
        );

        if (count($points) !== 2 || ! $this->hasValidCoordinates($points)) {
            return response()->json([
                'message' => 'Deux points de départ et d’arrivée valides sont nécessaires.',
            ], 422);
        }

        $query = array_map(
            static fn (string $point): string => 'point='.rawurlencode($point),
            $points
        );

        foreach ($options as $name => $value) {
            $query[] = rawurlencode($name).'='.rawurlencode($value);
        }

        $query[] = 'key='.rawurlencode($apiKey);

        try {
            $upstreamResponse = Http::acceptJson()
                ->timeout(20)
                ->get('https://graphhopper.com/api/1/route?'.implode('&', $query));
        } catch (ConnectionException) {
            Log::warning('The GraphHopper routing request could not connect.');

            return response()->json([
                'message' => 'Le service de calcul d’itinéraire est momentanément indisponible.',
            ], 502);
        }

        return response($upstreamResponse->body(), $upstreamResponse->status())
            ->header('Content-Type', $upstreamResponse->header('Content-Type', 'application/json'))
            ->header('Cache-Control', 'no-store');
    }

    private function parseQueryString(string $queryString): array
    {
        $points = [];
        $options = [];

        foreach (explode('&', $queryString) as $parameter) {
            if ($parameter === '') {
                continue;
            }

            [$rawName, $rawValue] = array_pad(explode('=', $parameter, 2), 2, '');
            $name = urldecode($rawName);
            $value = urldecode($rawValue);

            if ($name === 'point') {
                $points[] = $value;
            } elseif (in_array($name, self::FORWARDED_PARAMETERS, true)) {
                $options[$name] = $value;
            }
        }

        return [$points, $options];
    }

    private function hasValidCoordinates(array $points): bool
    {
        foreach ($points as $point) {
            if (strlen($point) > 80) {
                return false;
            }

            $coordinates = explode(',', $point);

            if (count($coordinates) !== 2 || ! is_numeric($coordinates[0]) || ! is_numeric($coordinates[1])) {
                return false;
            }

            $latitude = (float) $coordinates[0];
            $longitude = (float) $coordinates[1];

            if (! is_finite($latitude) || ! is_finite($longitude)
                || $latitude < -90 || $latitude > 90
                || $longitude < -180 || $longitude > 180) {
                return false;
            }
        }

        return true;
    }
}

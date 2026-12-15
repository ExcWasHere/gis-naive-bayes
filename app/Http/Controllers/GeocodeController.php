<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        if (mb_strlen($query) < 3) {
            return response()->json(['message' => 'Ketik nama kota minimal 3 karakter.'], 422);
        }

        $bounds = config('kalimantan.bounds');
        $cacheKey = 'geocode:kalimantan:' . md5(mb_strtolower($query));

        $result = Cache::get($cacheKey);

        if (! is_array($result)) {
            $viewbox = implode(',', [
                $bounds['min_lng'],
                $bounds['max_lat'],
                $bounds['max_lng'],
                $bounds['min_lat'],
            ]);

            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'gis-naive-bayes/1.0 (https://gis.devs.software)',
                    'Accept-Language' => 'id',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'json',
                    'limit' => 5,
                    'countrycodes' => 'id',
                    'viewbox' => $viewbox,
                    'bounded' => 1,
                    'featureType' => 'city',
                    'q' => $query,
                ]);

            if (! $response->successful()) {
                return response()->json(['message' => 'Layanan pencarian koordinat sedang tidak tersedia.'], 502);
            }

            $result = collect($response->json())
                ->filter(fn ($item) => in_array($item['addresstype'] ?? null, ['city', 'town'], true))
                ->map(fn ($item) => [
                    'name' => $item['display_name'] ?? $item['name'] ?? $query,
                    'latitude' => (float) $item['lat'],
                    'longitude' => (float) $item['lon'],
                ])
                ->first(fn ($item) => $item['latitude'] >= $bounds['min_lat']
                    && $item['latitude'] <= $bounds['max_lat']
                    && $item['longitude'] >= $bounds['min_lng']
                    && $item['longitude'] <= $bounds['max_lng']);

            if ($result) {
                Cache::put($cacheKey, $result, now()->addDays(30));
            }
        }

        if (! $result) {
            return response()->json(['message' => 'Kota tidak ditemukan di Kalimantan.'], 404);
        }

        return response()->json($result);
    }
}

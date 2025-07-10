<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LocationController extends Controller
{
    public function countries()
    {
        $response = Http::get('https://countriesnow.space/api/v0.1/countries/positions');

        if ($response->successful()) {
            return response()->json($response->json()['data']);
        }

        return response()->json(['success' => false, 'message' => 'Failed to fetch countries'], 500);
    }

    public function states(Request $request)
    {
        $country = $request->input('country');

        $response = Http::post('https://countriesnow.space/api/v0.1/countries/states', [
            'country' => $country,
        ]);

        if ($response->successful()) {
            return response()->json($response->json()['data']['states'] ?? []);
        }

        return response()->json(['success' => false, 'message' => 'Failed to fetch states'], 500);
    }

    public function cities(Request $request)
    {
        $country = $request->input('country');

        $response = Http::post('https://countriesnow.space/api/v0.1/countries/cities', [
            'country' => $country,
        ]);

        if ($response->successful()) {
            return response()->json($response->json()['data'] ?? []);
        }

        return response()->json(['success' => false, 'message' => 'Failed to fetch cities'], 500);
    }
}

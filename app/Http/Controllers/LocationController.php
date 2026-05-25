<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Show the lokasi page with map.
     */
    public function index()
    {
        return view('lokasi');
    }

    /**
     * Return JSON of locations. For now this returns sample data.
     * In production you can replace this with DB queries.
     */
    public function data(Request $request)
    {
        // sample marker data (id, name, lat, lng, info)
        $markers = [
            ['id' => 1, 'name' => "McDonald's Jakarta", 'lat' => -6.2088, 'lng' => 106.8456, 'info' => "Jakarta Branch", 'updated_at' => now()->toDateTimeString()],
            ['id' => 2, 'name' => "McDonald's Bandung", 'lat' => -6.9147, 'lng' => 107.6098, 'info' => "Bandung Branch", 'updated_at' => now()->toDateTimeString()],
            ['id' => 3, 'name' => "McDonald's Medan", 'lat' => 3.5952, 'lng' => 98.6722, 'info' => "Medan Branch", 'updated_at' => now()->toDateTimeString()],
            ['id' => 4, 'name' => "McDonald's Surabaya", 'lat' => -7.2575, 'lng' => 112.7521, 'info' => "Surabaya Branch", 'updated_at' => now()->toDateTimeString()],
        ];

        // Optionally simulate movement by slightly changing lat/lng
        if ($request->query('simulate_move')) {
            foreach ($markers as &$m) {
                $m['lat'] += (rand(-5,5) / 10000);
                $m['lng'] += (rand(-5,5) / 10000);
                $m['updated_at'] = now()->toDateTimeString();
            }
        }

        return response()->json(['status' => 'ok', 'data' => $markers]);
    }
}

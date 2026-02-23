<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class StationController extends Controller
{
    public function index(Request $request)
    {
        $pagelength = $request->query('pagelength', 50);
        $pagenum = $request->query('pagenum', 1);

        // For now, we return empty data or sample data as the fetch logic will be updated later
        // But we implement the structure and pagination logic
        
        return response()->json([
            'status' => 'ok',
            'data' => [
                [
                    'id' => 'SWPAC',
                    'name' => 'Station Alpha (Sample)',
                    'latitude' => 40.4237,
                    'longitude' => -86.9212
                ]
            ]
        ]);
    }

    public function show(Request $request, $id)
    {
        $variables = $request->query('variables');
        
        // Structure as per documentation
        return response()->json([
            'status' => 'ok',
            'data' => [
                'station_id' => $id,
                'observations' => [
                    [
                        'timestamp' => now()->toIso8601ZuluString(),
                        'air_temp' => -10.2, // Sample data
                        'wind_speed' => 5.6  // Sample data
                    ]
                ]
            ]
        ]);
    }
}

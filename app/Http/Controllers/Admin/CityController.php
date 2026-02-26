<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\city;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function getcities(Request $request)
    {
        $cities = city::where('state_id', $request->state_id)
                                  ->pluck('name', 'id');
        return response()->json($cities);
    }
}

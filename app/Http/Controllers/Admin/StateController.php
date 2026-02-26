<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;  // Ensure this is the correct model namespace
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function getStates(Request $request)
    {
        // Ensure to check that country_id exists
        $states = State::where('country_id', $request->country_id)
                       ->pluck('name', 'id'); // Pluck is better for id => name mapping

        return response()->json($states);
    }
}

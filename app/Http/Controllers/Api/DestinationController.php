<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function recommend(Request $request)
    {
        return Destination::where('category', $request->category)
            ->where('budget_level', $request->budget)
            ->orderBy('rating', 'desc')
            ->get();
    }
}


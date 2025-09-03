<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function getPositions() {
        $positions = Position::all('id', 'title');
        return response()->json([
            'status' => 'success',
            'data' => $positions
        ]);
    }
}

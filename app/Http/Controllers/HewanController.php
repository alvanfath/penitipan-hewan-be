<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    public function index()
    {
        try {
            $value = Hewan::get();
            return response()->json(
                [
                    "status" => 200,
                    "message" => "sukses",
                    "data" => $value->toArray()
                ],
            );
        } catch (\Throwable $th) {
            return response()->json([
                "status" => 400,
                "message" => $th->getMessage(),
                "data" => null,
            ], 400);
        }
    }
}

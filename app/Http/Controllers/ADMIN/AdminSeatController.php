<?php

namespace App\Http\Controllers\ADMIN;

use App\Http\Controllers\Controller;
use App\Models\Seats;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminSeatController extends Controller
{
    public function store(Request $request){
        try{
            $airline_id = $request->input('airline_id');
            $position = $request->input('position');
            $array = json_decode($request->input('array_seat_classes'), true);
            foreach($array as $item){
                for($i = $item['row_start']; $i <= $item['row_end']; $i++){
                    for($j = 1 ; $j <= $position; $j++ ){
                        $seat = Seats::create([
                            'airline_id' => $airline_id,
                            'seat_class_id' => $item['seat_class_id'],
                            'row_number' => $i,
                            'seat_position' => chr(64 + $j),
                            'seat_number' => $i . chr(64 + $j),
                        ]);
                    }
                }
            }
             return response()->json([
                'message' => 'Thêm thành công.'
            ], 200);
        }catch(Exception $e){
            Log::error( $e);
            return response()->json([
                'message' => 'Thêm thất bại.'
            ], 500);
        }

    }
}

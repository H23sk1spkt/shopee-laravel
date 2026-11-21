<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\RateRequest as ApiRateRequest;
use App\Http\Requests\frontend\RateRequest;
use App\Models\Rate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RateController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    /**
     * Show the form for creating a new resource.
     */
    public function add(ApiRateRequest $request)
    {
        $data=$request->all();
        $data['id_user']=Auth::id();
        $check=Rate::where('id_blog',$data['id_blog'])->where('id_user',$data['id_user'])->exists();
        if($check){
            return response()->json([
                'response'=> 'error',
                'message' => "KH đã đánh giá trước đây"
            ],400);
        }
        else {
            $rate=Rate::create($data);
            if($rate){
                return response()->json([
                    'success'=>'success',
                'message'=> "Đánh giá thành công",
                'rates'=> [
                    'rate'=> $rate
                ]
            ]);
            }
            else {
                return response()->json([
                'response'=> 'error',
                'errors'=> [
                    'errors'=> 'Đánh giá thất bại'
                ]
            ],400);
            }
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

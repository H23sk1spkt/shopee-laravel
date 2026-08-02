<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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
    public function add(RateRequest $request)
    {
        $data = $request->all();
        $check= Rate::where('id_blog',$data['id_blog'])->where('id_user',Auth::id())->exists();
        if($check){
            return response()->json([
                'status'=> false,
                'message' => 'Bạn đã đánh giá trước đó'
            ]);
        }
        Rate::create([
            'rate'=> $data['rate'],
            'id_blog'=> $data['id_blog'],
            'id_user'=> Auth::id(),
        ]);
        return response()->json([
            'status'=> true,
            'message' => 'Đánh giá thành công'
        ]);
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

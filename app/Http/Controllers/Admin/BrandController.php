<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\BrandRequest;
use App\Models\Brands;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $data = DB::table('brands')->get();
        return view('admin.brand.brand', compact('data'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function add(BrandRequest $request)
    {
        Brands::create($request->all());
        return redirect('/brand');
    }
    public function remove($id)
    {
        Brands::destroy($id);
        return redirect('/brand');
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

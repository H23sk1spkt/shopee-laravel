<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\CountryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $data = DB::table('countries')->get();
        return view('admin.country.country', compact('data'));
    }
    public function list_country_register()
    {
        $data = DB::table('countries')->get();
        return view('frontend.member.register', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add(CountryRequest $request)
    {
        DB::table('countries')->insert([
            'title' => $request->title,
        ]);
        return redirect('/country');
    }
    public function remove($id)
    {
        DB::table('countries')->where('id', $id)->delete();
        return redirect('/country');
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

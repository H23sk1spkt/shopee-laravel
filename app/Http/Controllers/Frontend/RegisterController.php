<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    /**
     * Show the form for creating a new resource.
     */
    public function register(RegisterRequest $request){
        $data = $request->all();
        $file = $request->file("avatar");
        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }
        if ($data['password'] && $data['password'] === $data['password-c']) {
            $data['password'] = bcrypt($data['password']);
        }
        else {
            return back()->withErrors('Mật khẩu xác nhận không khớp');
        }
        unset($data['_token']);
        unset($data['password-c']);
        $data['level']=0;
        if (DB::table('users')->insert($data)) {
            if (!empty($file)) {
                $file->move('uploads/user/avatar', $file->getClientOriginalName());
            }
            return redirect('/login');
        } else {
            return redirect()->back()->withErrors('Upload profile error');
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

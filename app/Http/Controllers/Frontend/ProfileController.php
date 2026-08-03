<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\ProfileRequest;
use App\Models\Countries;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::findOrFail(Auth::id());
        $countries = Countries::all();
        return view('frontend.member.account', compact('user', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function update(ProfileRequest $request)
    {
        $user = User::findOrFail(Auth::id());
        $data = $request->all();
        $file = $request->file('avatar');
        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }
        if ($data['password'] && $data['password'] === $data['password-c']) {
            $data['password'] = bcrypt($data['password']);
        }
        if ($user->update($data)) {
            if (!empty($file)) {
                $file->move('uploads/user/avatar', $file->getClientOriginalName());
            }
            return redirect()->back()->with('Success', 'Update thông tin thành công');
        } else {
            return redirect()->back()->withErrors('Thông tin cập nhập ko hợp lệ');
        }
    }
    public function create() {}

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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

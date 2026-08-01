<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\ProfileRequest;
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
        $user = Auth::user();
        $user['country_name'] = Db::table('users')->join('countries', 'users.id_country', "=", "countries.id")->where("users.id", $user->id)->value('countries.title');
        $countries = DB::table('countries')->get();
        return view('admin.user.profile', compact('user', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function update(ProfileRequest $request)
    {
        $user = User::findOrFail(Auth::id());
        $data = $request->all();
        $file = $request->file("avatar");
        $err = false;
        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }
        if ($data['password'] && $data['password'] === $data['password-c']) {
            $data['password'] = bcrypt($data['password']);
        } else {
            $data['password'] = $user->password;
        }
        if ($user->update($data)) {
            if (!empty($file)) {
                $file->move('uploads/user/avatar', $file->getClientOriginalName());
            }
            return redirect()->back()->with('Success', _("Update profile success"));
        } else {
            return redirect()->back()->withErrors('Upload profile error');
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

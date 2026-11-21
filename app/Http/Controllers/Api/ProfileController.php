<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\ProfileRequest as ApiProfileRequest;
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
        $id = Auth::id();
        $user = User::find($id);
        $countries = Countries::all();
        if ($user) {
            return response()->json([
                'success' => 'success',
                'user' => [
                    'user' => $user,
                    'countries' => $countries
                ]
            ]);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Invalid user'
                ]
            ]);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function update(ApiProfileRequest $request)
    {
        $data = $request->all();
        $user = User::findOrFail(Auth::id());
        $oldPath = public_path('uploads/user/avatar/' . $user->avatar);
        $file = $request->file('avatar');
        // Không lưu field này vào database
        // Password rỗng thì không update password
        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }
        if (!empty($file)) {
            $data['avatar'] = $file->getClientOriginalName();
        }
        $userUpdate = $user->update($data);
        if ($userUpdate) {
            if (!empty($file)) {
                unlink($oldPath);
                $file->move('uploads/user/avatar', $file->getClientOriginalName());
            } 
            $user->countries=Countries::all();
            return response()->json([
                    'success' => 'success',
                    'message' => 'Cập nhập tài khoản thành công',
                    'Auth' => $user
                ]);
        }
        else {
                return response()->json([
                    'response' => 'error',
                    'errors' => [
                        'errors' => 'Cập nhập tài khoản thất bại'
                    ]
                ]);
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

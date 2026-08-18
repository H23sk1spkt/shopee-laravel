<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\UserRequest;
use App\Models\Countries;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $users=User::all();
        foreach($users as $user){
        $user['country_name']=Countries::where('id',$user->id_country)->value('title');
        }
        return view('admin.user.user',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function index_update($id){
        $user=User::find($id);
        $countries=Countries::all();
        return view('admin.user.userUpdate',compact('user','countries'));
    }
    public function update(UserRequest $request,$id){
        $user=User::find($id);
        $data=$request->all();
        $file=$request->file('avatar');
        $oldAvatar=$user->avatar;
        if(!empty($file)){
            $data['avatar']= $file->getClientOriginalName();
        }
        if($user->update($data)){
            if(!empty($file)){
                $file->move('uploads/user/avatar', $data['avatar']);
            }
            if(!empty($oldAvatar)){
                $oldPath='uploads/user/avatar/' . $oldAvatar;
                if(file_exists($oldPath)){
                    unlink($oldPath);
                }
            }
            return redirect('/admin/user');
        }
        else {
            return redirect()->back()->withErrors("Lỗi upload");
        }
        

    }
    public function remove($id)
    {
        User::destroy($id);
        return redirect('/admin/user');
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

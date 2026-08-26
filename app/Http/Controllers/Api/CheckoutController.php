<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\RegisterRequest as ApiRegisterRequest;
use App\Http\Requests\frontend\RegisterRequest;
use App\Http\Requests\UserRequest;
use App\Mail\CheckoutMail;
use App\Models\Countries;
use App\Models\Histories;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries=Countries::all();
        return response()->json([
            'success' => 'success',
            'countries' => $countries
        ]);
    }
    public function SendEmail(){
        $cart=session()->get('cart',[]);
        if(empty($cart)){
            return response()->json([
            'response' => 'error',
            'errors' => 'Giỏ hàng đang trống'
        ]);
        }
        $S=0;
        foreach($cart as $product){
            $S+=((int) preg_replace('/[^0-9]/','',$product['price'])) * $product['qty'];
        }
        $user=Auth::user();
        try {
            Mail::to($user->email)->send(
                new CheckoutMail($cart,$S),
            );
            Histories::create([
            'email' => $user->email,
            'phone'=> $user->phone,
            'name'=> $user->name,
            'id_user'=>$user->id,
            'price'=> $S,
        ]);
            return response()->json([
            'success' => 'success',
            'message' => 'Gửi hoá đơn thành công'
        ]);
        } catch (\Exception $e) {
            return response()->json([
            'response' => 'error',
            'errors' => 'Giỏ hàng đang trống'],500);
        }
    }
    public function register_checkout(ApiRegisterRequest $request){
        $data=$request->all();
        $file=$request->file('avatar');
        $data['avatar']=$file->getClientOriginalName();
        $data['password']=bcrypt($data['password']);
        if(User::create($data)){
            $file->move('uploads/user/avatar', $data['avatar']);
            $login=[
                'email'=>$data['email'],
                'password'=> $request->password,
                'level'=> 0,
                'remember'=> true
            ];
            if(Auth::attempt($login)){
                return response()->json([
                    'success' => 'success',
                    'message'=> 'Hoàn tất đăng nhập'
                ]);
            }
        }
        else {
            return response()->json([
            'response' => 'error',
            'errors' => 'Đăng kí thất bại'],500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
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

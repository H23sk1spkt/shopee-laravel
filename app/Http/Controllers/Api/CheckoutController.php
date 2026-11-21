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
        $countries = Countries::all();
        return response()->json([
            'success' => 'success',
            'countries' => $countries
        ]);
    }
    public function SendEmail(Request $request)
    {
        $cart = $request->cart;
        if (empty($cart)) {
            return response()->json([
                'response' => 'error',
                'errors' => 'Giỏ hàng đang trống'
            ]);
        }
        $S = 0;
        foreach ($cart as $product) {
            $S += ((int) preg_replace('/[^0-9]/', '', $product['price'])) * (int) $product['qty'];
        }
        $user = Auth::user();
        try {
            Mail::to($user->email)->send(
                new CheckoutMail($cart, $S),
            );
            Histories::create([
                'email' => $user->email,
                'phone' => $user->phone,
                'name' => $user->name,
                'id_user' => $user->id,
                'price' => $S,
            ]);
            return response()->json([
                'success' => 'success',
                'message' => 'Gửi hoá đơn thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'response' => 'error',
                'errors' => 'Giỏ hàng đang trống'
            ], 500);
        }
    }
    public function register_checkout(ApiRegisterRequest $request)
    {
        $data = $request->all();
        $file = $request->file('avatar');
        $data['avatar'] = $file->getClientOriginalName();
        $data['password'] = bcrypt($data['password']);
        if (User::create($data)) {
            $file->move('uploads/user/avatar', $data['avatar']);
            $login = [
                'email' => $data['email'],
                'password' => $request->password,
                'level' => 0,
                'remember' => true
            ];
            if (Auth::attempt($login)) {
                //Phải thêm cái này mới ko lỗi cú pháp
                /** @var User $user */
                $user = Auth::user();
                // ACCESS TOKEN
                // tạo access-15p
                $accessToken = $user->createToken(
                    'access_token',
                    ['access'],
                    now()->addSeconds(10)
                );
                //Refresh token -30 ngày
                $refreshToken = $user->createToken(
                    'refresh_token',
                    ['refresh'],
                    now()->addDays(30)
                );
                $user->countries = Countries::all();
                return response()->json([
                    'success' => 'success',
                    'access_token' => $accessToken->plainTextToken,
                    'refresh_token' => $refreshToken->plainTextToken,
                    'expires_in' => 900,
                    'Auth' => $user,
                ], 200);
            }
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => 'Đăng kí thất bại'
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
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

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\BlogRequest;
use App\Http\Requests\api\LoginRequest;
use App\Http\Requests\api\RegisterRequest;
use App\Mail\ForgetPassword;
use App\Models\Blogs;
use App\Models\Comments;
use App\Models\Countries;
use App\Models\Rate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
// Đây là model có sẵn trong laravel
use Laravel\Sanctum\PersonalAccessToken;

use function Laravel\Prompts\table;

class MemberController extends Controller
{
    public $successStatus = 200;
    /**
     * Display a listing of the resource.
     */
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['level'] = 0;
        $file = $request->file('avatar');
        $data['avatar'] = $file->getClientOriginalName();
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        if ($user) {
            $file->move('uploads/user/avatar', $file->getClientOriginalName());
            return response()->json([
                'response' => 'success',
                'user' => [
                    'result' => $user
                ]
            ], $this->successStatus);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Đăng kí thất bại',
                ]
            ], $this->successStatus);
        }
    }
    public function login(LoginRequest $request)
    {
        $remember = $request->boolean('remember');
        $login  = [
            'email' => $request->email,
            'password' => $request->password,
            'level' => 0
        ];
        if (Auth::attempt($login, $remember)) {
            /** @var User $user */
            $user = Auth::user();
            // ACCESS TOKEN
            // tạo access-15p
            $accessToken = $user->createToken(
                'access_token',
                ['access'],
                now()->addMinutes(15)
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
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Invalid email or password'
                ]
            ], 401);
        }
    }
    public function refresh_Token(Request $request)
    {
        $refreshToken = $request->bearerToken();
        if (!$refreshToken) {
            return response()->json([
                'message' => 'Refresh token is required'
            ], 401);
        }
        $token = PersonalAccessToken::findToken($refreshToken);
        // kiểm tra token có trong dtb ko
        if (!$token) {
            return response()->json([
                'message' => 'Invalid refresh token'
            ], 401);
        }
        // Phòng trường hợp hacker gửi access token
        if ($token->name !== 'refresh_token') {
            return response()->json([
                'message' => 'Invalid refresh token'
            ], 401);
        }
        if ($token->expires_at && $token->expires_at->isPast()) {
            return response()->json([
                'message' => 'Refresh token expired'
            ], 401);
        }
        // Để lấy user ra từ token
        $user = $token->tokenable;
        // Rotation : xoay vòng (Quan trọng)
        // xoá refresh token cũ
        $token->delete();
        //Tạo access Token mơi
        $accessToken = $user->createToken(
            'access_token',
            ['access'],
            now()->addMinutes(15)
        );
        // Tạo refresh token mới
        $newRefreshToken = $user->createToken(
            'refresh_token',
            ['refresh'],
            now()->addDays(30)
        );
        return response()->json([
            'success' => 'success',
            'access_token' => $accessToken->plainTextToken,
            'refresh_token' => $newRefreshToken->plainTextToken,
            'expired_in' => 900,
        ]);
    }
    // lougout này khác với frontend
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Đăng xuất thành công'
        ]);
    }
    public function VerifyEmail(Request $request)
    {
        if (User::where('email', $request->email)->exists()) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => now(),
            ]);
            $data = [
                'subject' => 'Xác nhận email thành công',
                'body' => 'Vui lòng nhấn vào link bên dươi để đổi pass',
                'link' => env('FRONTEND_URL') . '/changePassword?token=' . urldecode($token),
            ];
            Mail::to($request->email)->send(
                new ForgetPassword($data),
            );
            return response()->json([
                'success' => 'success',
                'message' => 'Gửi mail thành công'
            ], $this->successStatus);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Email do not exists'
                ]
            ]);
        }
    }
    public function VerifyToken($token)
    {
        if (DB::table("password_reset_tokens")->where('token', $token)->exists()) {
            return response()->json([
                'success' => 'success'
            ]);
        } else {
            abort(404);
        }
    }
    public function changePassword(Request $request)
    {
        $data = $request->all();
        $email = DB::table('password_reset_tokens')->where('token', $request->token)->value('email');
        $user = User::where('email', $email)->first();
        if ($user) {
            if ($data['password'] && $data['password'] === $data['password_confirmation']) {
                $data['password'] = bcrypt($data['password']);
            } else {
                return response()->json([
                    'response' => 'errors',
                    'message' => 'Password not match with Confirm password'
                ]);
            }
            $user->update([
                'password' => $data['password'],
            ]);
            DB::table('password_reset_tokens')->where('token', $request->token)->delete();
            return response()->json([
                'success' => 'success',
                'message' => 'Đổi mật khẩu thành công'
            ], $this->successStatus);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Token hết hạn hoặc ko hợp lệ'
                ]
            ]);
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

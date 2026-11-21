<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Countries;
use App\Models\User;
use Illuminate\Http\Request;
use Google\Client as GoogleClient;

class GoogleController extends Controller
{
    public function createTokens($user)
    {
        $accessToken = $user->createToken(
            'access_token',
            ['access'],
            now()->addMinutes(15)
        );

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
    public function loginGoogle(Request $request)
    {
        $request->validate([
            'credential' => ['required', 'string'],
        ]);
        // tạo $client như là 1 công cụ dùng để xác minh
        $client = new GoogleClient([
            'client_id' => config('services.google.client_id'),
        ]);
        $payload = $client->verifyIdToken(
            $request->input('credential')
        );
        // nếu payload ko có giữ liệu
        if (!$payload) {
            return response()->json([
                'message' => 'Google token ko hợp lệ'
            ], 401);
        }
        //($payload['email_verified'] ?? false) !== true chỉ cho phép nhận duy nhất giá trị true thôi
        if (empty($payload['sub']) || empty($payload['email']) || ($payload['email_verified'] ?? false) !== true) {
            return response()->json([
                'message' => 'Email Google chưa được xác minh hoặc token không hợp lệ.'
            ], 401);
        }
        // TH1 : TÌM tk đã lk với google
        $user1 = User::where('id_google', $payload['sub'])->first();

        if ($user1) {
            return $this->createTokens($user1);
        }
        // TH2 : CO tài khoản nhưng lần đầu đnhap bẳnh google
        $user2 = User::where('email', $payload['email'])->first();
        if ($user2) {
            $user2->id_google = $payload['sub'];
            $user2->save();
            return $this->createTokens($user2);
        }
        return response()->json([
            'message' => 'Bạn chưa có tài khoản trên website , vui lòng đăng kí'
        ]);
    }
}

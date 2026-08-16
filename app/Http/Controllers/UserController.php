<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\UserRequest;
use App\Mail\ForgetPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function login(UserRequest $request)
    {
        $remember = $request->has('remember');
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' => 1
        ];
        if (Auth::attempt($login, $remember)) {
            return redirect('/dashboard');
        }
        $login['level'] = 0;
        if (Auth::attempt($login, $remember)) {
            return redirect('/index');
        }
        return redirect()->back()->withErrors("Thong tin ko hop le");
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    public function forgot()
    {
        return view('forgotpassword');
    }
    public function VerifyEmail(Request $request)
    {
        $email=$request->email;
        if (User::where('email', $email)->exists()) {
            $token = Str::random(64);
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                [
                    'token' => $token,
                    'created_at' => now(),
                ]
            );
            $data = [
                'subject' => "Xác nhận email thành công ",
                'body' => "Vui lòng nhập vào link bên dưới để đổi pass",
                'link' => route('password.change.view', [
                    'token' => $token
                ]),
            ];
            Mail::to($email)->send(
                new ForgetPassword($data),
            );
            return redirect()->route('password.request')->with('Sucess',"Đã gửi link đổi mk về email");
        }
        return redirect()->back()->withErrors("Email ko tồn tại trong dữ liệu");
    }
    public function showChangePassword($token){
        return view('changePassword',compact('token'));
    }
    public function ChangePassword(ChangePasswordRequest $request,$token)
    {
        $data = $request->all();
        $email=DB::table('password_reset_tokens')->where('token',$token)->value('email');
        if($email){
            if ($data['password'] && $data['password'] === $data['password-c']) {
                $data['password'] = bcrypt($data['password']);
            } else {
                return redirect()->back()->withErrors("Mật khẩu xác nhận ko khớp");
            }
            User::where('email',$email)->update([
                'password'=> $data['password'],
            ]);
            DB::table('password_reset_tokens')->where('email',$email)->delete();
        }
        else {
            return redirect()->back()->withErrors("Token ko hợp lệ"); 
        }
        return redirect('/login');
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

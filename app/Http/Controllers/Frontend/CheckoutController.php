<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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
        return view("frontend.member.checkout", compact('countries'));
    }
    public function SendEmail(){
        $cart=session()->get('cart',[]);
        if(empty($cart)){
            return redirect()->back()->withErrors("Gio hàng đang trống , ko thể mua");
        }
        $S=0;
        foreach($cart as $product){
		    $S+=((int) preg_replace('/[^0-9]/','',$product['price'])) * (int) $product['qty'];
	    }
        $user=Auth::user();
        Histories::create([
            'email'=> $user->email,
            'phone'=>$user->phone,
            'name'=> $user->name,
            'id_user'=> $user->id,
            'price'=> $S
        ]);
        Mail::to($user->email)->send(
            new CheckoutMail($cart,$S)
        );
        return back()->with('Success', "Gửi email thành công");
    }
    public function register_checkout(RegisterRequest $request){
        $data=$request->all();
        $file=$request->file('avatar');
        if(!empty($file)){
            $data['avatar']=$file->getClientOriginalName();
        }
        if($data['password'] && $data['password']===$data['password-c']){
            $data['password']=bcrypt($data['password']);
        }
        else {
            return redirect()->back()->withErrors("Mk xác nhận ko khớp");
        }
        unset($data['password-c']);
        $data['level']=0;
        if(User::create($data)){
            if(!empty($file)){
                $file->move('upload/user/avatar', $file->getClientOriginalName());
            }
            $login=[
            'email'=> $request->email,
            'password'=> $request->password,
            'level'=> 0
            ];
            if(Auth::attempt($login)){
                return redirect('/checkout');
            }
        }
        else {
            return redirect()->back()->withErrors("Đăng kí thất bại vui lòng kiểm tra lại thông tin");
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

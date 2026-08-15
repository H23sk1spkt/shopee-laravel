<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\frontend\ProductRequest;
use App\Models\Brands;
use App\Models\Categories;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index_add()
    {
        $categories = Categories::all();
        $brands = Brands::all();
        $status=Products::select('status')->distinct()->get();
        return view('frontend.product.add-product', compact('categories', 'brands','status'));
    }
    public function index_list()
    {
        $products = Products::orderBy("created_at", "desc")->take(6)->get();
        foreach ($products as $product) {
            $product->avatar = json_decode($product->avatar, true);
        }
        return view('frontend.index', compact('products'));
    }
    public function index_detail($id)
    {
        $product = Products::find($id);
        $product->avatar = json_decode($product->avatar, true);
        $brandName = Brands::where('id', $product->id_brand)->value('title');
        $product['brand_name'] = $brandName;
        return view('frontend.product.product-detail', compact('product'));
    }
    public function index_edit($id)
    {
        $categories = Categories::all();
        $brands = Brands::all();
        $product = Products::find($id);
        $product['avatar'] = json_decode($product['avatar'], true);
        return view('frontend.product.edit-product', compact('product', 'categories', 'brands'));
    }
    public function upLoadMultiAvatar($files, $user_Id, $arrImg = [])
    {
        $folder = public_path('uploads/user/product/' . $user_Id);
        File::ensureDirectoryExists($folder);
        foreach ($files as $file) {
            $image = Image::read($file);
            // lấy tên gốc của file ra
            $baseName = $file->getClientOriginalName();
            if (File::exists($folder . "/" . $baseName)) {
                throw new \Exception("Anh này đã được thêm trước đó ");
            } else {
                $name_1 = $file->getClientOriginalName();
                $name_2 = "hinh2_85_84_" . $file->getClientOriginalName();
                $name_3 = "hinh3_329_380_" . $file->getClientOriginalName();
                // thêm ảnh vào thư mục
                $path = public_path('uploads/user/product/' . $user_Id . "/" . $name_1);
                $path2 = public_path('uploads/user/product/' . $user_Id . "/"  . $name_2);
                $path3 = public_path('uploads/user/product/' . $user_Id . "/"  . $name_3);
                // lưu lại dưới các kích cỡ khác nhau
                $image->save($path);
                $image->resize(85, 84)->save($path2);
                $image->resize(329, 380)->save($path3);
                $arrImg[] = $name_1;
            }
        }
        return $arrImg;
    }
    public function update(ProductRequest $request, $id)
    {
        $product = Products::find($id);
        $avatar = json_decode($product['avatar'], true);
        $data = $request->all();
        if ($request->hinhxoa) {
            foreach ($request->hinhxoa as $value) {
                $path = public_path('uploads/user/product/' . Auth::id() . "/" . $avatar[$value]);
                $path2 = public_path('uploads/user/product/' . Auth::id() . "/hinh2_85_84_" . $avatar[$value]);
                $path3 = public_path('uploads/user/product/' . Auth::id() . "/hinh3_329_380_" . $avatar[$value]);
                foreach ([$path, $path2, $path3] as $file) {
                    if (file_exists($file)) {
                        unlink($file);
                    }
                }
                unset($avatar[$value]);
            }
        }
        $avatar = array_values($avatar);
        $data['avatar'] = json_encode($avatar);
        if ($request->hasFile('avatar')) {
            if (count($avatar) + count($request->file('avatar')) <= 3) {
                try {
                    $data['avatar'] = json_encode($this->upLoadMultiAvatar($request->file('avatar'), Auth::id(), $avatar));
                } catch (\Exception $e) {
                    return redirect()->back()->withErrors($e->getMessage());
                }
            } else {
                return redirect()->back()->withErrors('Upload ảnh ko hợp lệ');
            }
        }
        if ($product->update($data)) {
            return redirect('/product');
        }
        return redirect()->back()->withErrors("Cập nhập thất bại");
    }
    public function index()
    {
        // đây là 1 collection gồm nhiều model
        $products = Products::select('id', 'name', 'avatar', 'price')->get();
        foreach ($products as $product) {
            $img = json_decode($product->avatar, true)[0];
            // đây là 1 model (OBJECT) NÊN PHAIR DÙNG ->
            $product->avatar = $img;
        }
        return view('frontend.product.my-product', compact('products'));
    }
    public function add(ProductRequest $request)
    {
        // cai này trả về MẢNG nên có thể dùng [] đc
        $product = $request->all();
        $product['id_user'] = Auth::id();
        if ($request->hasFile('avatar')) {
            try {
                $product["avatar"] = json_encode($this->upLoadMultiAvatar($request->file('avatar'), Auth::id()));
            } catch (\Exception $e) {
                return redirect()->back()->withErrors($e->getMessage());
            }
        }
        if (Products::create($product)) {
            return redirect('/product');
        }
        return redirect()->back()->withErrors("Thêm sản phẩm thất bại");
    }
    public function delete($id)
    {
        $product = Products::find($id);
        $product['avatar'] = json_decode($product['avatar'], true);
        foreach ($product['avatar'] as $file) {
            $path = public_path('uploads/user/product/' . Auth::id() . "/" . $file);
            $path2 = public_path('uploads/user/product/' . Auth::id() . "/hinh2_85_84_" . $file);
            $path3 = public_path('uploads/user/product/' . Auth::id() . "/hinh_329_380_" . $file);
            foreach ([$path, $path2, $path3] as $file) {
                if (file_exists($file)) {
                    unlink($file);
                }
            }
        }
        $product->delete();
        return redirect("/product");
    }
    public function addCart(Request $request)
    {
        $id = $request->id;
        $product = Products::find($id)->toArray();
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $product['qty'] = 1;
            $product['avatar'] = json_decode($product['avatar'], true);
            $cart[$id] = $product;
        }
        $S = 0;
        foreach ($cart as $value) {
            $S += $value['qty'];
        }
        session()->put('cart', $cart);
        return response()->json([
            'cart' => $cart,
            'totalQty' => $S
        ]);
    }
    public function cart()
    {
        return view('frontend.cart.cart');
    }
    public function calCart(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->id;
        if ($request->isDelete === 'true') {
            unset($cart[$id]);
        } else {
            // DÙNG cách này để bấm liên tục ko bị sai số
            $cart[$id]['qty'] = $request->qty;
        }
        session()->put('cart', $cart);
    }
    public function searchProduct(Request $request)
    {
        $key = $request->keyword;
        $products = Products::where('name', 'like', '%' . $key . '%')->get();
        foreach ($products as $product) {
            $product->avatar = json_decode($product->avatar, true);
        }
        return view('frontend.member.search', compact('products'));
    }
    public function index_searchAdvance()
    {
        $products = collect();
        $status = Products::select('status')->distinct()->get();
        $categories = Categories::all();
        $brands = Brands::all();
        return view("frontend.member.searchAdvance", compact('status', 'categories', 'brands', 'products'));
    }
    public function searchAdvance(Request $request)
    {
        // query là câu lệnh dùng để chạy trong sql 
        $query = Products::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->price) {
            [$min, $max] = explode('-', $request->price);
            $query->whereRaw("CAST(REPLACE(price,'$','') AS DECIMAL(10,2)) BETWEEN ? AND ?",[$min,$max]);
        }
        if ($request->id_category) {
            $query->where('id_category',$request->id_category);
        }
        if ($request->id_brand) {
            $query->where('id_brand',$request->id_brand);
        }
        if ($request->status !== null && $request->status !== "") {
            $query->where('status',$request->status);
        }
        // append dùng để giữ lại các điều kiều khi chuyển trang , khi qua trang 2 thì điều kiện vẫn vậy, không thay đổi gì hết 
        $products=$query->paginate(3)->appends($request->query());
        foreach($products as $product){
            $product->avatar=json_decode($product->avatar,true);
        }
        // render chạy file blade và biến nó thành chuỗi data trả về chuỗi html
        return view('frontend.onepage.product-list',compact('products'))->render();


    }
    public function searchPrice(Request $request){
        $min=$request->min;
        $max=$request->max;
        $products=Products::whereRaw("CAST(REPLACE(price,'$','') AS DECIMAL(10,2)) BETWEEN ? AND ?",[$min,$max])->paginate(6);
        foreach($products as $product){
            $product->avatar=json_decode($product->avatar,true);
        }
        return view('frontend.onepage.product-list',compact('products'));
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

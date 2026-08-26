<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\ProductRequest as ApiProductRequest;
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
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public $successStatus = 200;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // đây là 1 collection gồm nhiều model
        $products = Products::select('id', 'name', 'avatar', 'price')->get();
        foreach ($products as $product) {
            $img = json_decode($product->avatar, true)[0];
            // đây là 1 model (OBJECT) NÊN PHAIR DÙNG ->
            $product->avatar = $img;
        }
        if ($products) {
            return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $products
                ]
            ], $this->successStatus);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => "Invalid products"
                ]
            ]);
        }
    }
    public function index_add()
    {
        try {
            $categories = Categories::all();
            $brands = Brands::all();
            $status = Products::select('status')->distinct()->get();
            return response()->json([
                'success' => 'success',
                'categories' => $categories,
                'brands' => $brands,
                'status' => $status,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'response' => 'error',
                'message' => 'Ko thể lấy dữ liệu'
            ]);
        }
    }
    public function index_list()
    {
        $products = Products::orderBy('created_at', 'desc')->take(6)->get();
        foreach ($products as $product) {
            $product->avatar = json_decode($product->avatar, true)[0];
        }
        if ($products) {
            return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $products
                ]
            ]);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => "Không timd thấy sản phẩm"
                ]
            ]);
        }
    }
    public function index_detail($id)
    {
        $product = Products::find($id);
        $product->avatar = json_decode($product->avatar, true);
        $brand = Brands::where('id', $product->id)->value('title');
        $product['brand_name'] = $brand;
        if ($product) {
            return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $product
                ]
            ]);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => "Không timd thấy sản phẩm"
                ]
            ]);
        }
    }
    public function upLoadMultiAvatar($files, $user_id, $arrImg = [])
    {
        $folder = public_path('uploads/user/product/' . $user_id);
        File::ensureDirectoryExists($folder);
        foreach ($files as $file) {
            // đọc file để có thể giúp mình đọc resize
            $image = Image::read($file);
            $time = now()->format('YmdHisv');
            $name1 = $time . '_' . Str::random(5) . '_' . $file->getClientOriginalName();
            $name2 = 'hinh2_85_84_' . $name1;
            $name3 = 'hinh3_329_380_' . $name1;
            // lưu ảnh vào thư mục
            $path1 = public_path($folder . '/' . $name1);
            $path2 = public_path($folder . '/' . $name2);
            $path3 = public_path($folder . '/' . $name3);
            // sau khi thêm vào thư mục rồi chỉnh kích cỡ (size) của nó
            $image->save($path1); // này là giữ ảnh gốc
            $image->resize(85, 84)->save($path2); // lưu ảnh với kcihs cỡ 85 và 84
            $image->resize(329, 380)->save($path3);
            $arrImg[] = $name1;
        }
        return $arrImg;
    }
    public function update(ApiProductRequest $request, $id)
    {
        $product = Products::find($id);
        $avatar = json_decode($product->avatar, true);
        $data = $request->all();
        if ($request->hinhxoa) {
            foreach ($request->hinhxoa as $value) {
                $path1 = public_path('upload/user/product/' . $product->id_user . '/' . $avatar[$value]);
                $path2 = public_path('upload/user/product/' . $product->id_user . '/hinh2_85_84_' . $avatar[$value]);
                $path3 = public_path('upload/user/product/' . $product->id_user . '/hinh3_329_380_' . $avatar[$value]);
                foreach ([$path1, $path2, $path3] as $file) {
                    if (file_exists($file)) {
                        unlink($file);
                    }
                }
                unset($avatar[$value]);
            }
        }
        // hàm này để sắp xếp lại thứ tự
        $avatar = array_values($avatar);
        $data['avatar'] = json_encode($avatar);
        if ($request->hasFile('avatar')) {
            if (count($avatar) + count($request->file('avatar')) <= 3) {
                $data['avatar'] = json_encode($this->upLoadMultiAvatar($request->file('avatar'), $product->id_user, $avatar));
            } else {
                return response()->json([
                    'response' => 'error',
                    'errors' => [
                        'errors' => 'The product can have a max of 3 images '
                    ]
                ]);
            }
        }
        if ($product->update($data)) {
            return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $product
                ]
            ]);
        } else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Can not update '
                ]
            ]);
        }
    }
    public function add(ApiProductRequest $request){
        $product=$request->all();
        if($request->hasFile('avatar')){
            $product['avatar']=json_encode($this->upLoadMultiAvatar($request->file('avatar'),$product['id_user']));
        }
        if(Products::create($product)){
            return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $product
                ]
            ]);
        }
        else {
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Can not add '
                ]
            ]);
        }
    }
    public function delete($id){
        $product=Products::find($id);
        if(!$product){
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Invalid product'
                ]
            ]);
        }
        foreach($product->avatar as $file){
            $path1=public_path('uploads/user/product/' . $product->id_user . '/' . $file);
            $path2=public_path('uploads/user/product/' . $product->id_user . '/hinh2_85_84_' . $file);
            $path3=public_path('uploads/user/product/' . $product->id_user . '/hinh3_329_380_' . $file);
            foreach([$path1,$path2,$path3] as $xx){
                if(file_exists($xx)){
                    unlink($xx);
                }
            }
        }
        Products::destroy($id);
        return response()->json([
                'success' => 'success',
                'message' => 'Successful deleted'
            ]);
    }
    public function addCart(Request $request){
        $cart=session()->get('cart',[]);
        $id=$request->id;
        $product=Products::find($id)->toArray();
        if(!$product){
            return response()->json([
                'response' => 'error',
                'errors' => [
                    'errors' => 'Invalid product'
                ]
            ]);
        }
        if(isset($cart[$id])){
            $cart[$id]['qty']++;
        }
        else {
            $product['qty']=1;
            $cart[$id]=$product;
        }
        session()->put('cart',$cart);
        $S=0;
        foreach($cart as $value){
            $S+=$value['qty'];
        }
        return response()->json([
                'success' => 'success',
                'cart' => $cart,
                'totalQty'=> $S,
            ]);
    }
    public function  calCart(Request $request){
        $cart=session()->get('cart',[]);
        if($request->isDelete){
            unset($cart[$request->id]);
        }
        else {
            $cart[$request->id]['qty']=$request->qty;
        }
        session()->put('cart',$cart);
        $S=0;
        foreach($cart as $value){
            $S+=$value['qty'];
        }
        return response()->json([
                'success' => 'success',
                'cart' => $cart,
                'totalQty'=> $S,
            ]);
    }
    public function searchProduct(Request $request){
        $key=$request->key;
        $products=Products::where('name','like','%' . $key . '%');
        foreach($products as $product){
            $product['avatar']=json_decode($product['avatar'],true);
        }
        return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $products
                ]
            ], $this->successStatus);

    }
    public function index_searchAdvance(){
        $product=collect();
        $brands=Brands::all();
        $categories=Categories::all();
        $status=Products::select('status')->distinct()->get();
        return response()->json([
            'success' => 'success',
            'brands'=> [
                'brands'=> $brands
            ],
            'categories'=> [
                'categories'=> $categories
            ],
            'status'=> [
                'status'=> $status
            ],
        ]);
    }
    public function searchAdvance(Request $request){
        $query=Products::query();
        if($request->name){
            $query->where('name','like','%'. $request->name . '%');
        }
        if($request->id_brand){
            $query->where('id_brand',$request->id_brand);
        }
        if($request->id_category){
            $query->where('id_category',$request->id_category);
        }
        if($request->status!== null && $request->status!== '' ){
            $query->where('status',$request->status);
        }
        // để khi chuyển trang thì nó vẫn giữ nguyên đường dẫn , và ko bị mât khi chuyển trang
        $products=$query->paginate(3)->appends($request->query());
        foreach($products as $product){
            $product['avatar']=json_decode($product['avatar'],true);
        }
        return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $products
                ]
            ], $this->successStatus); 
    }
    public function searchPrice(Request $request){
        $min=$request->min;
        $max=$request->max;
        $products=Products::whereRaw("CAST(REPLACE(price,$,'') AS DECIMAL(10,2)) BETWEEN ? AND ? ",[$min,$max])->paginate(6)->withQueryString();
        foreach($products as $product){
            $product['avatar']=json_decode($product['avatar'],true);
        }
        return response()->json([
                'success' => 'success',
                'products' => [
                    'products' => $products
                ]
            ], $this->successStatus);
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

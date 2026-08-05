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
        return view('frontend.product.add-product', compact('categories', 'brands'));
    }
    public function index_list()
    {
        $products=Products::orderBy("created_at","desc")->take(6)->get();
        foreach ($products as $product) {
            $product->avatar = json_decode($product->avatar, true);
        }
        return view('frontend.index', compact('products'));
    }
    public function index_edit($id)
    {
        $categories = Categories::all();
        $brands = Brands::all();
        $product=Products::find($id);
        $product['avatar']=json_decode($product['avatar'],true);
        return view('frontend.product.edit-product', compact('product','categories', 'brands'));
    }
    public function update(ProductRequest $request,$id){
        $product=Products::find($id);
        $avatar=json_decode($product['avatar'],true);
        $data=$request->all();
        if($request->hinhxoa){
            foreach($request->hinhxoa as $value){
                foreach($avatar[$value] as $file){
                   $path = public_path('uploads/user/product/'.$file);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
                unset($avatar[$value]);
            }
        }
        $avatar=array_values($avatar);
        $data['avatar']=json_encode($avatar);
        if($request->hasFile('avatar')) {
            if(count($avatar) + count($request->file('avatar'))<=3){
            $i=count($avatar);
            foreach ($request->file('avatar') as $xx) {
                // đọc file
                $image = Image::read($xx);
                // lấy tên gốc của file ra
                $name_1 = $xx->getClientOriginalName();
                $name_2 = "hinh2_85_84_" . $xx->getClientOriginalName();
                $name_3 = "hinh3_329_380_" . $xx->getClientOriginalName();
                // thêm ảnh vào thư mục
                $path = public_path('uploads/user/product/' . $name_1);
                $path2 = public_path('uploads/user/product/' . $name_2);
                $path3 = public_path('uploads/user/product/' . $name_3);
                // lưu lại dưới các kích cỡ khác nhau
                $image->save($path);
                $image->resize(85, 84)->save($path2);
                $image->resize(329, 380)->save($path3);
                $avatar[$i][] = $name_1;
                $avatar[$i][] = $name_2;
                $avatar[$i][] = $name_3;
                $i++;
            }
            $data['avatar'] = json_encode($avatar);
            }
        else {
            return redirect()->back()->withErrors('Upload ảnh ko hợp lệ');
        }
        }
        if($product->update($data)){
            return redirect('/product');
        }
        return redirect()->back()->withErrors("Cập nhập thất bại");
    }
    public function index()
    {
        // đây là 1 collection gồm nhiều model
        $products=Products::select('id','name','avatar','price')->get();
        foreach($products as $product){
            $img=json_decode($product->avatar,true)[0][0];
            // đây là 1 model (OBJECT) NÊN PHAIR DÙNG ->
            $product->avatar=$img;
        }
        return view('frontend.product.my-product', compact('products'));
    }
    public function add(ProductRequest $request)
    {
        // cai này trả về MẢNG nên có thể dùng [] đc
        $product = $request->all();
        $product['id_user'] = Auth::id();
        $arrImages = [];
        $i=0;
        if ($request->hasFile('avatar')) {
            foreach ($request->file('avatar') as $xx) {
                // đọc file
                $image = Image::read($xx);
                // lấy tên gốc của file ra
                $name_1 = $xx->getClientOriginalName();
                $name_2 = "hinh2_85_84_" . $xx->getClientOriginalName();
                $name_3 = "hinh3_329_380_" . $xx->getClientOriginalName();
                // thêm ảnh vào thư mục
                $path = public_path('uploads/user/product/' . $name_1);
                $path2 = public_path('uploads/user/product/' . $name_2);
                $path3 = public_path('uploads/user/product/' . $name_3);
                // lưu lại dưới các kích cỡ khác nhau
                $image->save($path);
                $image->resize(85, 84)->save($path2);
                $image->resize(329, 380)->save($path3);
                $arrImages[$i][] = $name_1;
                $arrImages[$i][] = $name_2;
                $arrImages[$i][] = $name_3;
                $i++;
            }
            $product["avatar"] = json_encode($arrImages);
        }
        if (Products::create($product)) {
            return redirect('/product');
        }
        return redirect()->back()->withErrors("Thêm sản phẩm thất bại");
    }
    public function delete($id)
    {
        $product=Products::find($id);
        $product['avatar']=json_decode($product['avatar'],true);
        foreach($product['avatar'] as $group){
            foreach($group as $file){
                   $path = public_path('uploads/user/product/'.$file);
                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
        }
        $product->delete();
        return redirect("/product");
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

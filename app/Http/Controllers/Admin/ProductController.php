<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\UserRequest;
use App\Http\Requests\frontend\ProductRequest;
use App\Models\Brands;
use App\Models\Categories;
use App\Models\Countries;
use App\Models\Products;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $products = Products::all();
        foreach ($products as $product) {
            $product->avatar = json_decode($product->avatar, true);
        }
        return view('admin.product.product', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function index_update($id)
    {
        $product=Products::find($id);
        $categories=Categories::all();
        $brands=Brands::all();
        $product->avatar = json_decode($product->avatar, true);
        return view('admin.product.productEdit',compact('product','categories','brands'));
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
        $avatar = json_decode($product['avatar'], true) ?? [];
        $data = $request->all();
        if ($request->hinhxoa) {
            foreach ($request->hinhxoa as $value) {
                $path = public_path('uploads/user/product/' . $product['id_user'] . "/" . $avatar[$value]);
                $path2 = public_path('uploads/user/product/' . $product['id_user'] . "/hinh2_85_84_" . $avatar[$value]);
                $path3 = public_path('uploads/user/product/' . $product['id_user'] . "/hinh3_329_380_" . $avatar[$value]);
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
                    $data['avatar'] = json_encode($this->upLoadMultiAvatar($request->file('avatar'), $product['id_user'], $avatar));
                } catch (\Exception $e) {
                    return redirect()->back()->withErrors($e->getMessage());
                }
            } else {
                return redirect()->back()->withErrors('Upload ảnh ko hợp lệ');
            }
        }
        if ($product->update($data)) {
            return redirect('/admin/product');
        }
        return redirect()->back()->withErrors("Cập nhập thất bại");
    }
    public function remove($id)
    {
        Products::destroy($id);
        return redirect('/admin/product');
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

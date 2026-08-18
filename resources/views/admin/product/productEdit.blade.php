@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-5 align-self-center">
                <h4 class="page-title">Edit Product</h4>
            </div>
            <div class="col-7 align-self-center">
                <div class="d-flex align-items-center justify-content-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">User</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <!-- Row -->
        <div class="row">
            <!-- Column -->
            <!-- Column -->
             <!-- THông báo thành công -->
              @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Có lỗi:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="col-lg-8 col-xlg-9 col-md-7">
                <div class="card">
                    <div class="card-body">
                        <form action="{{route('admin.product.edit',$product->id)}}" enctype="multipart/form-data" method="post" class="form-horizontal form-material">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label class="col-md-12">Name</label>
                                <div class="col-md-12">
                                    <input type="text" name='name' value="{{old('name',$product->name)}}"  class="form-control form-control-line">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-12">Price</label>
                                <div class="col-md-12">
                                    <input type="text" name="price" value="{{old('price',$product->price)}}"   class="form-control form-control-line" >
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-12">Category</label>
                                <select name="id_category" id="id_category">
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}"{{$category->id === $product->id_category ? 'selected': ''}}>{{$category->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="col-md-12">Brand</label>
                                <select name="id_brand" id="id_brand">
                                    @foreach($brands as $brand)
                                        <option value="{{$brand->id}}"{{$brand->id === $product->id_brand ? 'selected': ''}}>{{$brand->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="col-md-12">Company</label>
                                <div class="col-md-12">
                                    <input type="text" name="company" value="{{old('company',$product->company)}}"   class="form-control form-control-line" >
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-12">Image</label>

                                <div class="col-md-12">
                                    <div class="row">
                                       @foreach($product->avatar as $key => $xx)
                                        <div class="col-md-2 text-center" style="margin-bottom: 15px;">

                                            <img
                                                src="{{ asset('uploads/user/product/' . $product->id_user . '/hinh2_85_84_' . $xx) }}"
                                                style="width:100px;height:100px;object-fit:cover;"
                                            >

                                            <label style="display:block;margin-top:5px;">
                                                <input
                                                    type="checkbox"
                                                    name="hinhxoa[]"
                                                    value="{{ $key }}"
                                                >
                                                Xóa ảnh
                                            </label>

                                        </div>
                                    @endforeach
                                    </div>

                                    <input
                                        type="file"
                                        name="avatar[]"
                                        multiple
                                        class="form-control form-control-line"
                                    >
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-12">Detail</label>
                                <div class="col-md-12">
                                    <input type="text" name="detail" value="{{old('detail',$product->detail)}}"  class="form-control form-control-line" >
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <button class="btn btn-success">Update User</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @if(session('Success'))
                <div class="alert alert-success">
                    {{session('Success')}}
                </div>
            @endif
            <!-- Column -->
        </div>
        <!-- Row -->
        <!-- ============================================================== -->
        <!-- End PAge Content -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Right sidebar -->
        <!-- ============================================================== -->
        <!-- .right-sidebar -->
        <!-- ============================================================== -->
        <!-- End Right sidebar -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- footer -->
    <!-- ============================================================== -->
    <footer class="footer text-center">
        All Rights Reserved by Nice admin. Designed and Developed by
        <a href="https://wrappixel.com">WrapPixel</a>.
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
</div>
@endsection
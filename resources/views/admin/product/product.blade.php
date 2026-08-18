@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')

<div class="page-wrapper">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header bg-white">
                        <h3 class="mb-0">
                            Products Management
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped table-hover table-bordered align-middle">

                                <thead class="table-dark">

                                    <tr>
                                        <th width="80">ID</th>
                                        <th>id_user</th>
                                        <th>name</th>
                                        <th>price</th>
                                        <th>id_category</th>
                                        <th>id_brand</th>
                                        <th>company</th>
                                        <th>Image</th>
                                        <th>Detail</th>
                                        <th width="150" class="text-center">
                                            Action
                                        </th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach($products as $product)
                                    <tr>
                                        <td>{{$product->id}}</td>
                                        <td>{{$product->id_user}}</td>
                                        <td>{{$product->name}}</td>
                                        <td>{{$product->price}}</td>
                                        <td>{{$product->id_category}}</td>
                                        <td>{{$product->id_brand}}</td>
                                        <td>{{$product->company}}</td>
                                        
                                        <td>
                                            @foreach($product['avatar'] as $xx)
                                            <img style="width:100px;height:100px;" src="{{asset('uploads/user/product/' .$product->id_user . '/hinh2_85_84_' .$xx)}}" alt="">
                                            @endforeach
                                        </td>
                                       
                                        <td>{{$product->detail}}</td>
                                        <td class="text-center">
                                            <a href="{{route('admin.product.edit.view',$product->id)}}">Edit</a>
                                            <a href="{{route('admin.user.delete',$product->id)}}">Delete</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
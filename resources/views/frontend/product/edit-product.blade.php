@extends('frontend.layouts.common')
@section('content')
<div class="col-sm-9">
	<div class="blog-post-area">
		<h2 class="title text-center">Create Product</h2>
		<div class="signup-form"><!--sign up form-->
			<h2>New Product!</h2>
			<form action="{{route('product.edit',$product->id)}}" method="post" enctype="multipart/form-data">
				@csrf
                @method('PUT')
                @if($errors->any())
				<ul>
					@foreach($errors->all() as $error)
						<li style="color:red">{{$error}}</li>
					@endforeach
				</ul>
			    @endif
				<input type="text" name="name" value="{{old('name',$product->name)}}" placeholder="Name" />
				<input type="text" name="price" value="{{old('price',$product->price)}}" placeholder="Price" />
				<select class="form-control form-control-line" name="id_category" id="id_category">
					@foreach($categories as $category)
					<option value="{{$category->id}}" {{$category->id === $product->id_category ? "selected" : ""}} >{{$category->title}}</option>
					@endforeach
				</select>
				<select class="form-control form-control-line" name="id_brand" id="id_brand">
					@foreach($brands as $brand)
					<option value="{{$brand->id}}" {{$brand->id === $product->id_brand ? "selected" : ""}}>{{$brand->title}}</option>
					@endforeach
				</select>
				<select class="form-control form-control-line" id="status-sale">
					<option value="0">New</option>
					<option value="1" {{$product->sale>0 ? "selected" : ""}} >Sale</option>
				</select>
				<input style="width:33.33%;" value="{{old('sale',$product->sale)}}" name="sale" id="sale" type="number" placeholder="Sale"  />
				<input type="text" value="{{old('company',$product->company)}}" name="company" placeholder="Company" />
				<input type="file" name="avatar[]" multiple accept="image/*"/>
                <div style="display: flex; gap: 100px;">
                    @foreach($product->avatar as $index =>$value)
                    <div style="text-align: center; margin:auto">
                        <img src="{{asset('uploads/user/product/'. Auth::id().'/hinh2_85_84_'.$value)}}" alt="">
                        <input type="checkbox" name="hinhxoa[]" value="{{$index}}">
                    </div>
                    @endforeach
                </div>
				<textarea name="detail" placeholder="Detail">{{old('detail',$product->detail)}}</textarea>
				<button type="submit" class="btn btn-default">Update Product</button>
			</form>
		</div>
	</div>
</div>
<script>
	const status = document.getElementById('status-sale');
	const sale = document.getElementById('sale');
	status.addEventListener('change', function() {
		if (this.value == '1') {
			sale.disabled = false
		} else {
			sale.disabled = true
			sale.value = "0";
		}
	})
</script>
@endsection
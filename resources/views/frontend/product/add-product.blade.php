@extends('frontend.layouts.common')
@section('content')
<div class="col-sm-9">
	<div class="blog-post-area">
		<h2 class="title text-center">Create Product</h2>
		<div class="signup-form"><!--sign up form-->
			<h2>New Product!</h2>
			@if($errors->any())
				<ul>
					@foreach($errors->all() as $error)
						<li style="color:red">{{$error}}</li>
					@endforeach
				</ul>
			@endif
			<form action="{{route('product.add')}}" method="post" enctype="multipart/form-data">
				@csrf
				<input type="text" name="name" placeholder="Name" />
				@error('name')
				<span style="color:red;"></span>
				@enderror
				<input type="text" name="price" placeholder="Price" />
				@error('price')
				<span style="color:red;"></span>
				@enderror
				<select class="form-control form-control-line" name="id_category" id="id_category">
					@foreach($categories as $category)
					<option value="{{$category->id}}">{{$category->title}}</option>
					@endforeach
				</select>
				<select class="form-control form-control-line" name="id_brand" id="id_brand">
					@foreach($brands as $brand)
					<option value="{{$brand->id}}">{{$brand->title}}</option>
					@endforeach
				</select>
				<select class="form-control form-control-line" id="status" name="status">
					@foreach($status as $item)
					<option value="{{$item->status}}">{{$item->status===0 ? "New" : "Sale"}}</option>
					@endforeach
				</select>
				<input style="width:33.33%;" value='0' name="sale" id="sale" type="number" placeholder="Sale" disabled />
				<input type="text" name="company" placeholder="Company" />
				@error('company')
				<span style="color:red;"></span>
				@enderror
				<input type="file" name="avatar[]" multiple accept="image/*"/>
				@error('')
				<span style="color:red;"></span>
				@enderror
				<textarea name="detail" placeholder="Detail"></textarea>
				@error('name')
				<span style="color:red;"></span>
				@enderror
				<button type="submit" class="btn btn-default">Add Product</button>
			</form>
		</div>
	</div>
</div>
<script>
	const status = document.getElementById('status');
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
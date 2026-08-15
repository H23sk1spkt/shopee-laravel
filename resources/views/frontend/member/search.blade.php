@extends('frontend.layouts.app')

@section('content')
<div class="features_items"><!--features_items-->
	<h2 class="title text-center">Features Items</h2>
	@foreach($products as $product)
	<div class="col-sm-4">
		<div class="product-image-wrapper">
			<div class="single-products">
				<div class="productinfo text-center">
					<img src="{{asset('uploads/user/product/'.$product->id_user.'/'.$product->avatar[0])}}" alt="" />
					<h2>{{$product->price}}</h2>
					<p>{{$product->name}}</p>
					<a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
				</div>
				<div class="product-overlay">
					<div class="overlay-content">
						<h2>{{$product->price}}</h2>
						<p>{{$product->name}}</p>
						<a id="{{$product->id}}" class="btn btn-default add-to-cart add-to-cart-main "><i class="fa fa-shopping-cart"></i>Add to cart</a>
					</div>
				</div>
			</div>
			<div class="choose">
				<ul class="nav nav-pills nav-justified">
					<li><a href="#"><i class="fa fa-plus-square"></i>Add to wishlist</a></li>
					<li><a href="{{route('product.detail', $product->id)}}"><i class="fa fa-plus-square"></i>Detail</a></li>
				</ul>
			</div>
		</div>
	</div>
	@endforeach
</div><!--features_items-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
	$(".add-to-cart-main").click(function() {
		var id=$(this).attr("id");
		$.ajax({
			type: "POST",
			url: "{{route('index.addCart')}}",
			data: {
				_token: "{{csrf_token()}}",
				id: id
			},
			success: function(data){
				$('.cart-count').text(data.totalQty);
			}

		})
	})
</script>
@endsection
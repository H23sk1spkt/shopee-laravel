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
<div class="col-sm-12 text-center">
	@for($i=1;$i<=$products->lastPage();$i++)
		<a class="pagination-link"
            style="
                display: inline-block;
                padding: 8px 12px;
                margin: 2px;
                border: 1px solid #ddd;
				@if($products->currentPage()==$i) background-color:orange;color:white; @endif
            "
			href="{{$products->url($i)}}"
			>
			{{$i}}
		</a>
	@endfor
</div>
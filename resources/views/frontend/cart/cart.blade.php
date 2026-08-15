@extends('frontend.layouts.common')

@section('title', 'Cart')

@section('content')
@php
	$cart=session()->get('cart',[]);
	$S=0;
	foreach($cart as $product){
		$S+=((int) preg_replace('/[^0-9]/','',$product['price'])) * $product['qty'];
	}
@endphp
<section id="cart_items">
	<div class="container">
		<div class="breadcrumbs">
			<ol class="breadcrumb">
				<li><a href="#">Home</a></li>
				<li class="active">Shopping Cart</li>
			</ol>
		</div>
		<div class="table-responsive cart_info">
			<table class="table table-condensed">
				<thead>
					<tr class="cart_menu">
						<td class="image">Item</td>
						<td class="description"></td>
						<td class="price">Price</td>
						<td class="quantity">Quantity</td>
						<td class="total">Total</td>
						<td></td>
					</tr>
				</thead>
				<tbody>
					@foreach($cart as $product)
					<tr id="{{$product['id']}}">
						<td class="cart_product">
							<a><img src="{{asset('uploads/user/product/'. $product['id_user'] . '/hinh2_85_84_' .$product['avatar'][0])}}" alt=""></a>
						</td>
						<td class="cart_description">
							<h4><a href="">{{$product['name']}}</a></h4>
							<p>Web ID: 1089772</p>
						</td>
						<td class="cart_price">
							<p>{{$product['price']}}</p>
						</td>
						<td class="cart_quantity">
							<div class="cart_quantity_button">
								<a class="cart_quantity_up"> + </a>
								<input class="cart_quantity_input" type="text" name="quantity" value="{{$product['qty']}}" autocomplete="off" size="2">
								<a class="cart_quantity_down"> - </a>
							</div>
						</td>
						<td class="cart_total">
							<p class="cart_total_price">${{((int) preg_replace('/[^0-9]/','',$product['price'])) * $product['qty']}}</p>
						</td>
						<td class="cart_delete">
							<a class="cart_quantity_delete"><i class="fa fa-times"></i></a>
						</td>
					</tr>
				@endforeach
					<tr>
						<td></td>
						<td></td>
						<td></td>
						<td></td>

						<td >
							<p class="cart_total_Big">
								${{$S}}
							</p>
						</td>

						<td></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</section> <!--/#cart_items-->

<section id="do_action">
	<div class="container">
		<div class="heading">
			<h3>What would you like to do next?</h3>
			<p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
		</div>
		<div class="row">
			<div class="col-sm-6">
				<div class="chose_area">
					<ul class="user_option">
						<li>
							<input type="checkbox">
							<label>Use Coupon Code</label>
						</li>
						<li>
							<input type="checkbox">
							<label>Use Gift Voucher</label>
						</li>
						<li>
							<input type="checkbox">
							<label>Estimate Shipping & Taxes</label>
						</li>
					</ul>
					<ul class="user_info">
						<li class="single_field">
							<label>Country:</label>
							<select>
								<option>United States</option>
								<option>Bangladesh</option>
								<option>UK</option>
								<option>India</option>
								<option>Pakistan</option>
								<option>Ucrane</option>
								<option>Canada</option>
								<option>Dubai</option>
							</select>

						</li>
						<li class="single_field">
							<label>Region / State:</label>
							<select>
								<option>Select</option>
								<option>Dhaka</option>
								<option>London</option>
								<option>Dillih</option>
								<option>Lahore</option>
								<option>Alaska</option>
								<option>Canada</option>
								<option>Dubai</option>
							</select>

						</li>
						<li class="single_field zip-field">
							<label>Zip Code:</label>
							<input type="text">
						</li>
					</ul>
					<a class="btn btn-default update" href="">Get Quotes</a>
					<a class="btn btn-default check_out" href="">Continue</a>
				</div>
			</div>
			<div class="col-sm-6">
				<div class="total_area">
					<ul>
						<li>Cart Sub Total <span class="cart_total_Big">${{$S}}</span></li>
						<li>Shipping Cost <span>Free</span></li>
						<li>Total <span class="cart_total_Big">${{$S}}</span></li>
					</ul>
					<a class="btn btn-default update" href="">Update</a>
					<a class="btn btn-default check_out" href="{{route('checkout')}}">Check Out</a>
				</div>
			</div>
		</div>
	</div>
</section><!--/#do_action-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
	function calCart(id,count,isDelete){
		var value=parseInt($('tr#'+id).find('.cart_total_price').text().replace('$',''));
		var total=parseInt($('.cart_total_Big').text().replace('$',''));
		var qty=parseInt($('tr#'+id).find(".cart_quantity_input").val());
		var price=parseInt($('tr#'+id).find('.cart_price p').text().replace('$',''))
		if(isDelete){
			$('.cart_total_Big').text('$'+(total-value));
			$('tr#'+id).remove();
		}
		else {
			if(count===-1 && qty===1){
				return alert("Số lượng sản phẩm ko được <=0")
			}
			var qtyNew=qty+count;
			$('tr#'+id).find(".cart_quantity_input").val(qtyNew);
			$('tr#'+id).find('.cart_total_price').text('$'+(value+(price*count)))
			$('.cart_total_Big').text('$'+(total+(price*count)));
		}
		var qtyNew=qty+count;
		$.ajax({
			type: 'POST',
			url: "{{route('cart.cal')}}",
			data: {
				_token: "{{csrf_token()}}",
				id: id,
				qty: qtyNew,
				isDelete : isDelete
			},
			success:function(data){
				console.log(data);
			},
			error: function(xhr) {
				console.log(xhr.responseText);
			}
		})
	}
	$(".cart_quantity_up").click(function() {
		var id=$(this).closest("tr").attr('id');
		calCart(id,1,false);
	})
	$(".cart_quantity_down").click(function() {
		var id=$(this).closest("tr").attr('id');
		calCart(id,-1,false);
	})
	$(".cart_quantity_delete").click(function() {
		var id=$(this).closest("tr").attr('id');
		calCart(id,0,true);
	})
</script>
@endsection
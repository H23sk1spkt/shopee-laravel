@extends('frontend.layouts.checkout_index')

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
				  <li class="active">Check out</li>
				</ol>
			</div><!--/breadcrums-->

			<div class="step-one">
				<h2 class="heading">Step1</h2>
			</div>
			<div class="checkout-options">
				<h3>New User</h3>
				<p>Checkout options</p>
				<ul class="nav">
					<li>
						<label><input type="checkbox"> Register Account</label>
					</li>
					<li>
						<label><input type="checkbox"> Guest Checkout</label>
					</li>
					<li>
						<a href=""><i class="fa fa-times"></i>Cancel</a>
					</li>
				</ul>
			</div><!--/checkout-options-->

			<div class="register-req">
				<p>Please use Register And Checkout to easily get access to your order history, or use Checkout as Guest</p>
			</div><!--/register-req-->
            @if(!Auth::check())
			<div class="shopper-informations">
				<div class="row">
					<div class="col-sm-8">
						<div class="shopper-info">
							<p>Shopper Information</p>
							<form method="POST" action="{{ route('checkout.register') }}" enctype="multipart/form-data">
                                @csrf
                                {{-- Full Name --}}
                                <div class="row mb-3">
                                    <label for="name" class="col-md-4 col-form-label text-md-end">Full Name</label>

                                    <div class="col-md-6">
                                        <input id="name" type="text"
                                            class="form-control @error('name') is-invalid @enderror"
                                            name="name"
                                            value="{{ old('name') }}"
                                            required autofocus>

                                        @error('name')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Email --}}
                                <div class="row mb-3">
                                    <label for="email" class="col-md-4 col-form-label text-md-end">Email</label>

                                    <div class="col-md-6">
                                        <input id="email" type="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            name="email"
                                            value="{{ old('email') }}"
                                            required>

                                        @error('email')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Password --}}
                                <div class="row mb-3">
                                    <label for="password" class="col-md-4 col-form-label text-md-end">Password</label>

                                    <div class="col-md-6">
                                        <input id="password" type="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            name="password"
                                            required>

                                        @error('password')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Confirm Password --}}
                                <div class="row mb-3">
                                    <label for="password-confirm" class="col-md-4 col-form-label text-md-end">
                                        Confirm Password
                                    </label>

                                    <div class="col-md-6">
                                        <input id="password-confirm"
                                            type="password"
                                            class="form-control"
                                            name="password-c"
                                            required>
                                    </div>
                                </div>

                                {{-- Phone --}}
                                <div class="row mb-3">
                                    <label for="phone" class="col-md-4 col-form-label text-md-end">Phone</label>

                                    <div class="col-md-6">
                                        <input id="phone"
                                            type="text"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            name="phone"
                                            value="{{ old('phone') }}">

                                        @error('phone')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Avatar --}}
                                <div class="row mb-3">
                                    <label for="avatar" class="col-md-4 col-form-label text-md-end">Avatar</label>

                                    <div class="col-md-6">
                                        <input id="avatar"
                                            type="file"
                                            class="form-control @error('avatar') is-invalid @enderror"
                                            name="avatar">

                                        @error('avatar')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Country --}}
                                <div class="row mb-3">
                                    <label for="country" class="col-md-4 col-form-label text-md-end">Country</label>
                                    <div class="col-md-6">
                                        <select name="id_country"
                                            id="id_country"
                                            class="form-control @error('country') is-invalid @enderror">
                                            @foreach($countries as $country)
                                            <option value="{{$country->id}}">{{$country->title}}</option>
                                            @endforeach
                                        </select>
                                        @error('country')
                                        <span class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Register Button --}}
                                <div class="row mb-0">
                                    <div class="col-md-6 offset-md-4">
                                        <button type="submit" class="btn btn-primary">
                                            Register
                                        </button>
                                    </div>
                                </div>

                            </form>
						</div>
					</div>					
				</div>
			</div>
            @endif
			<div class="review-payment">
				<h2>Review & Payment</h2>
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
            @auth
            <div style="text-align: right; margin-top: 15px;"> 
                <form action="{{route('checkout.mail')}}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="padding: 10px 25px; font-size: 16px;"> 
                        Mua hàng 
                    </button> 
                </form>
            </div>
            @endauth
			<div class="payment-options">
					<span>
						<label><input type="checkbox"> Direct Bank Transfer</label>
					</span>
					<span>
						<label><input type="checkbox"> Check Payment</label>
					</span>
					<span>
						<label><input type="checkbox"> Paypal</label>
					</span>
			</div>
		</div>
	</section> <!--/#cart_items-->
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
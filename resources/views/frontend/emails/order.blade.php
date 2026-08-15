<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Thông tin đơn hàng</h2>
    <section id="cart_items">
	<div class="container">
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
</section>
<h3>Tổng hóa đơn : {{$S}}</h3> <!--/#cart_items-->
</body>
</html>
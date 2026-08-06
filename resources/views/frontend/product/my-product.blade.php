@extends('frontend.layouts.common')
@section('content')
<div class="col-sm-9">
					<div class="table-responsive cart_info">
						<table class="table table-condensed">
							<thead>
								<tr class="cart_menu">
									<td >ID</td>
									<td class="description">name</td>
									<td class="image">image</td>
									<td class="price">price</td>
									<td class="total">action</td>
								</tr>
							</thead>
							<tbody>
                                @foreach($products as $product)
								<tr>
                                    <td class="cart_id">
                                        <h4><a >{{$product->id}}</a></h4>
                                        
                                    </td>
                                    <td class="cart_description">
                                        <h4><a >{{$product->name}}</a></h4>
                                        
                                    </td>
									<td class="cart_product">
										<a ><img style="width:100px;height:100px;" src="{{asset('uploads/user/product/'. Auth::id().'/'.$product->avatar)}}" alt=""></a>
									</td>
									<td class="cart_price">
										<p>{{$product->price}}</p>
									</td>
									
									<td class="cart_total">
										<a href="{{route('product.edit.view',$product->id)}}">edit</a>
										<a href="{{route('product.delete',$product->id)}}">delete</a>
									</td>
									
								</tr>
                                @endforeach
							</tbody>
						</table>
					</div>
				</div>
@endsection
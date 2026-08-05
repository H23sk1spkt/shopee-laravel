@extends('frontend.layouts.common')

@section('content')
	<div class="col-sm-9">
		<div class="blog-post-area">
			<h2 class="title text-center">Update user</h2>
				<div class="signup-form"><!--sign up form-->
			<h2>New User Signup!</h2>
			<form action="{{route('profile.member.update')}}" enctype="multipart/form-data" method="post">
				@csrf
				@method('PUT')
				<input type="text" value="{{old('name',$user->name)}}"  name="name" placeholder="Name"/>
				<input type="email" value="{{old('email',$user->email)}}" name="email" placeholder="Email Address"/>
				<input type="password" value="{{old('password',$user->password)}}" name="password" placeholder="Password"/>
				<input type="password" name="password-c" placeholder="Password-Confirm"/>
				<input type="text" value="{{old('phone',$user->phone)}}" name="phone" placeholder="Phone"/>
				<input type="file" name="avatar" />
				<select name="id_country" id="id_country">
					@foreach($countries as $country)
					<option value="{{$country->id}}" {{$country->id === $user->id_country ? 'selected': ""}}>{{$country->title}}</option>
					@endforeach
				</select>
				<button type="submit" class="btn btn-default">Update</button>
			</form>
		</div>
	</div>
@endsection
@extends('frontend.layouts.app')

@section('content')
<div class="blog-post-area">
    <h2 class="title text-center">{{$blog->title}}</h2>
    <div class="single-blog-post">
        <h3>{{$blog->description}}</h3>
        <div class="post-meta">
            <ul>
                <li><i class="fa fa-user"></i> Mac Doe</li>
                <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
            </ul>
            <!-- <span>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star"></i>
									<i class="fa fa-star-half-o"></i>
								</span> -->
        </div>
        <a href="">
            <img src="{{asset('uploads/user/avatar/'.$blog->image)}}" alt="">
        </a>
        <div class="blog-content">{!! $blog->content !!}</div>
        <div class="pager-area">
            <ul class="pager pull-right">
                @if($prev)
                <a href="{{route('blog.member.detail' , $prev->id)}}" class="btn btn-default">Prev</a>
                @endif
                @if($next)
                <a href="{{route('blog.member.detail' , $next->id)}}" class="btn btn-default">Next</a>
                @endif
            </ul>
		</div>
    </div>
</div><!--/blog-post-area-->
@endsection
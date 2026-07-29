@extends('frontend.layouts.app')

@section('content')
@foreach($blogs as $blog)
<div class="single-blog-post">
    <h3>{{$blog->title}}</h3>
    <div class="post-meta">
        <ul>
            <li><i class="fa fa-user"></i> Mac Doe</li>
            <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
            <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
        </ul>
        <span>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star"></i>
            <i class="fa fa-star-half-o"></i>
        </span>
    </div>
    <a href="">
        <img style="width:800px;height:300px" src="{{asset('uploads/user/avatar/'.$blog->image)}}" alt="">
    </a>
    <p>{{$blog->description}}</p>
    <a class="btn btn-primary" href="{{route('blog.member.detail',$blog->id)}}">Read More</a>
</div>
@endforeach
<div class="text-center">
    @for($i=1;$i<=$blogs->lastPage();$i++)
    <a href="{{$blogs->url($i)}}" class="btn {{$blogs->currentPage() == $i ? 'btn-primary' : 'btn-default'}}">
        {{$i}}
    </a>
    @endfor
    @if($blogs->hasMorePages())
        <a href="{{$blogs->nextPageUrl()}}" class="btn btn-default">
            >>
        </a>
    @endif

</div>
@endsection
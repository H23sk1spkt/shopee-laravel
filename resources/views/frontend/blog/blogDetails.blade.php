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
        <style>
            .blog-content img {
                width: 100% !important;
                height: auto !important;
                max-width: 100% !important;
            }
        </style>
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
<link rel="stylesheet" href="{{ asset('frontend/rate/css/rate.css') }}">
<script src="{{ asset('frontend/rate/js/jquery-1.9.1.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        //vote
        $('.ratings_stars').hover(
            // Handles the mouseover
            function() {
                $(this).prevAll().andSelf().addClass('ratings_hover');
                // $(this).nextAll().removeClass('ratings_vote'); 
            },
            function() {
                $(this).prevAll().andSelf().removeClass('ratings_hover');
                // set_votes($(this).parent());
            }
        );

        $('.ratings_stars').click(function() {
            var checkLogin = "{{Auth::check()}}";
            if (checkLogin) {
                var Values = $(this).find("input").val();
                console.log(checkLogin);
                alert(Values);
                // nếu ng dùng đã có chọn sao nhưng muốn đổi thì
                if ($(this).hasClass('ratings_over')) {
                    //  xóa tất cả nhưng sao vàng trước 
                    $('.ratings_stars').removeClass('ratings_over');
                    //sau đó thêm class vàng cho đúng với số sao người dùng đã chọn
                    $(this).prevAll().andSelf().addClass('ratings_over');
                } else {
                    // nếu ng dùng chưa chọn sao nào trước dó thì thêm class vào để hiển thị số sao người dùng đã chọn
                    $(this).prevAll().andSelf().addClass('ratings_over');
                }
                $.ajax({
                    type : 'POST',
                    url: "{{ route('blog.member.detail.rate') }}",
                    data : {
                        _token: "{{ csrf_token() }}",
                        rate: Values,
                        id_blog: '{{$blog->id}}',
                    },
                    success:function(data){
                        if(data.status){
                            alert(data.message);
                        }
                    }
                })
            }
            else {
                alert("Vui lòng login để rate")
            }
        });
    });
</script>
<div class="rate">
    <div class="vote"  @if($check)
        style="pointer-events:none;"
    @endif>
        @for($i = 1; $i <= 5; $i++)
            <div class="ratings_stars {{ $avgRate >= $i ? 'ratings_over' : '' }}">
                <input value="{{ $i }}" type="hidden">
            </div>
        @endfor
        <span class="rate-np">{{$countRate}}</span>
    </div>
</div>
@endsection
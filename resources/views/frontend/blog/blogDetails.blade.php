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

<div class="rate">
    <div class="vote">
        @for($i = 1; $i <= 5; $i++)
            <div class="ratings_stars {{ $avgRate >= $i ? 'ratings_over' : '' }}">
            <input value="{{ $i }}" type="hidden">
    </div>
    @endfor
    <span class="rate-np">{{$countRate}}</span>
</div>
</div>
<div class="comment-list">
    @foreach($comments as $comment)
    @if($comment->level===0)
    <li class="media second-media">
        <a class="pull-left">
            <img style="width:100px; height:100px" class="media-object" src="{{asset('uploads/user/avatar/'.$comment->avatar)}}" alt="">
        </a>
        <div class="media-body">
            <ul class="sinlge-post-meta">
                <li><i class="fa fa-user"></i>{{$comment->name}}</li>
                <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
            </ul>
            <p>{{$comment->cmt}}</p>
            <a class="btn btn-primary reply-btn"><i class="fa fa-reply"></i>Replay</a>
            <!-- Form rely -->
            <div class="reply-form" style="display:none">
                <form>
                    <div class="text-area">
                        <div class="blank-arrow">
                            <label>{{Auth::user()->name}}</label>
                        </div>
                        <textarea name="message" rows="11"></textarea>
                        <button class="btn btn-primary submit" type="submit" data-id="{{$comment->id}}">post comment</button>
                    </div>
                </form>
            </div>
            <!-- reply -->
            <div class="reply-list" id="reply-{{$comment->id}}">
            @foreach($comments as $reply)
            @if($reply->level==$comment->id)
                <div class="media second-media comment-child">
                    <a class="pull-left">
                        <img style="width:100px; height:100px" class="media-object" src="{{asset('uploads/user/avatar/'.$reply->avatar)}}" alt="">
                    </a>
                    <div class="media-body">
                        <ul class="sinlge-post-meta">
                            <li><i class="fa fa-user"></i>{{$reply->name}}</li>
                            <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                            <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
                        </ul>
                        <p>{{$reply->cmt}}</p>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
    </div>
    </li>
@endif
@endforeach
</div>
<div class="replay-box">
    <div class="row">
        <div class="col-sm-12">
            <h2>Leave a replay</h2>
            <form>
                <div class="text-area">
                    <div class="blank-arrow">
                        <label>{{Auth::user()->name}}</label>
                    </div>
                    <span>*</span>
                    <textarea name="message" rows="11"></textarea>
                    <button class="btn btn-primary submit" type="submit">post comment</button>
                </div>
            </form>
        </div>
    </div>
</div><!--/Repaly Box-->

</form>
<script src="{{ asset('frontend/rate/js/jquery-1.9.1.min.js') }}"></script>
<script>
    $(document).on('click', '.reply-btn', function() {
        $(".reply-form").slideUp();
        $(this).next('.reply-form').slideToggle();
    })
</script>
<script>
    $(document).ready(function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Hover sao
        $('.ratings_stars').hover(
            function() {
                $(this).prevAll().addBack().addClass('ratings_hover');
            },
            function() {
                $(this).prevAll().addBack().removeClass('ratings_hover');
            }
        );

        // Đánh giá
        $('.ratings_stars').click(function() {

            var checkLogin = "{{Auth::check()}}"

            if (checkLogin) {

                var values = $(this).find("input").val();

                $('.ratings_stars').removeClass('ratings_over');
                $(this).prevAll().addBack().addClass('ratings_over');

                $.ajax({
                    type: "POST",
                    url: "{{ route('blog.member.detail.rate') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        rate: values,
                        id_blog: "{{ $blog->id }}"
                    },
                    success: function(data) {
                        alert(data.message);
                    }
                });

            } else {
                alert("Vui lòng đăng nhập để đánh giá!");
            }

        });

        // Bình luận
        $('.submit').click(function(e) {

            e.preventDefault();

            var checkLogin = "{{Auth::check()}}";

            if (checkLogin) {

                var cmt = $(this).closest('form').find('textarea').val();
                var level = $(this).data('id');
                $.ajax({
                    type: "POST",
                    url: "{{ route('blog.member.detail.cmt') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        cmt: cmt,
                        id_blog: "{{ $blog->id }}",
                        level: level > 0 ? level : 0
                    },
                    success: function(data) {
                        alert(data.message);
                        $(".reply-form").slideUp();
                        if (data.result.level != 0) {
                            var html=`
                                <div class="media second-media comment-child">
                                    <a class="pull-left">
                                        <img style="width:100px; height:100px" class="media-object" src="/shopee/public/uploads/user/avatar/${data.result.avatar}" alt="">
                                    </a>
                                    <div class="media-body">
                                        <ul class="sinlge-post-meta">
                                            <li><i class="fa fa-user"></i>${data.result.name}</li>
                                            <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                                            <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
                                        </ul>
                                        <p>${data.result.cmt}</p>
                                    </div>
                                </div>
                            `
                            $('#reply-' + data.result.level).append(html);
                        } else {
                            var html =
                            `<li class="media second-media">
                                    <a class="pull-left">
                                        <img style="width:100px; height:100px" class="media-object" src="/shopee/public/uploads/user/avatar/${data.result.avatar}" alt="">
                                    </a>
                                    <div class="media-body">
                                        <ul class="sinlge-post-meta">
                                            <li><i class="fa fa-user"></i>${data.result.name}</li>
                                            <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                                            <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
                                        </ul>
                                        <p>${data.result.cmt}</p>
                                       <a class="btn btn-primary reply-btn"><i class="fa fa-reply"></i>Replay</a>
                                    </div>
                                    <!-- Form rely -->
                                    <div class="reply-form" style="display:none">
                                        <form>
                                            <div class="text-area">
                                                <div class="blank-arrow">
                                                    <label>${data.result.name}</label>
                                                </div>
                                                <textarea name="message" rows="11"></textarea>
                                                <button class="btn btn-primary submit" type="submit" data-id="${data.result.id}">post comment</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="reply-list" id="reply-${data.result.id}">
                            </li>`
                            $('.comment-list').append(html);
                        }
                        
                        
                        $('textarea').val("");

                    }
                });

            } else {
                alert("Vui lòng đăng nhập để bình luận!");
            }

        });

    });
</script>
@endsection
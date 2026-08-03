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
<!-- Phần BLOG -->
<!-- <li class="media">
        <a class="pull-left" href="#">
            <img class="media-object" src="images/blog/man-four.jpg" alt="">
        </a>
        <div class="media-body">
            <ul class="sinlge-post-meta">
                <li><i class="fa fa-user"></i>Janis Gallagher</li>
                <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
            </ul>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.  Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            <a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
        </div>
    </li>
    <li class="media second-media">
        <a class="pull-left" href="#">
            <img class="media-object" src="images/blog/man-three.jpg" alt="">
        </a>
        <div class="media-body">
            <ul class="sinlge-post-meta">
                <li><i class="fa fa-user"></i>Janis Gallagher</li>
                <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
            </ul>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.  Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
            <a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
        </div>
</li> -->
<div class="response-area">
    <h2>{{$comments->count()}} Comments</h2>
    <ul class="media-list">
        @foreach($comments as $comment)
        @if($comment->level===0)
        <li class="media cmt-{{$comment->id}}">
            <a class="pull-left">
                <img style="width:120px; height:120px" class="media-object" src="{{asset('uploads/user/avatar/'.$comment->avatar)}}" alt="">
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
            </div>
        </li>
        @else
        <!-- reply -->
        <li class="media second-media cmt-{{$comment->level}}">
            <a class="pull-left" href="#">
                <img style="width:100px;height:100px" class="media-object" src="{{asset('uploads/user/avatar/'.$comment->avatar)}}" alt="">
            </a>
            <div class="media-body">
                <ul class="sinlge-post-meta">
                    <li><i class="fa fa-user"></i>{{$comment->name}}</li>
                    <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                    <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
                </ul>
                <p>{{$comment->cmt}}</p>
                <a class="btn btn-primary" href=""><i class="fa fa-reply"></i>Replay</a>
            </div>
        </li>
        @endif
        @endforeach
    </ul>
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
                            var html = `
                                <li class="media second-media cmt-${data.result.level}">
                                    <a class="pull-left">
                                        <img  style="width:100px;height:100px" class="media-object" src="/shopee/public/uploads/user/avatar/${data.result.avatar}" alt="">
                                    </a>
                                    <div class="media-body">
                                        <ul class="sinlge-post-meta">
                                            <li><i class="fa fa-user"></i>${data.result.name}</li>
                                            <li><i class="fa fa-clock-o"></i> 1:33 pm</li>
                                            <li><i class="fa fa-calendar"></i> DEC 5, 2013</li>
                                        </ul>
                                        <p>${data.result.cmt}</p>
                                    </div>
                                </li>
                            `
                            var newReply = $(html);
                            var group = $("." + "cmt-" + data.result.level);
                            newReply.insertAfter(group.last());
                        } else {
                            var html =
                                `<li class="media cmt-${data.result.id}">
                                    <a class="pull-left">
                                        <img style="width:120px; height:120px" class="media-object" src="/shopee/public/uploads/user/avatar/${data.result.avatar}" alt="">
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
                            </li>`
                            $('.media-list').append(html);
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
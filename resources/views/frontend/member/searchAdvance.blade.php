@extends('frontend.layouts.app')

@section('content')
<div class="features_items"><!--features_items-->
    <h2 class="title text-center">Features Items</h2>
    {{-- SEARCH FILTER --}}
    <form id="search-form">

        <div class="row">
            <div class="col-sm-12">

                <div style="
                    display: grid;
                    grid-template-columns: repeat(5, 1fr);
                    width: 100%;
                    margin-bottom: 10px;
                ">

                    {{-- Name --}}
                    <input
                        type="text"
                        name="name"
                        value="{{ request('name') }}"
                        placeholder="Name">

                    {{-- Price --}}
                    <select
                        name="price"
                        id="price">
                        <option value="">Choose price</option>
                        <option value="0-10">$0-$10</option>
                        <option value="10-20">$10-$20</option>
                        <option value="20-30">$20-$30</option>
                        <option value="30-40">$30-$40</option>
                        <option value="40-100">$40-$100</option>
                    </select>

                    {{-- Category --}}
                    <select
                        name="id_category"
                        id="id_category">
                        <option value="">Category</option>

                        @foreach($categories as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->title }}
                        </option>
                        @endforeach
                    </select>

                    {{-- Brand --}}
                    <select
                        name="id_brand"
                        id="id_brand">
                        <option value="">Brand</option>

                        @foreach($brands as $item)
                        <option value="{{ $item->id}}">
                            {{ $item->title }}
                        </option>
                        @endforeach
                    </select>

                    {{-- Status --}}
                    <select
                        name="status"
                        id="status">
                        <option value="">Status</option>

                        @foreach($status as $item)
                        <option value="{{ $item->status }}">
                            {{ $item->status == 0 ? 'New' : 'Sale' }}
                        </option>
                        @endforeach
                    </select>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary"
                    id="search">
                    Search
                </button>

            </div>
        </div>
    </form>
    <div class="row" id="product-list"></div>
</div><!--features_items-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).on('click', '.add-to-cart-main', function() {
        var id = $(this).attr("id");
        $.ajax({
            type: "POST",
            url: "{{route('index.addCart')}}",
            data: {
                _token: "{{csrf_token()}}",
                id: id
            },
            success: function(data) {
                $('.cart-count').text(data.totalQty);
            }

        })
    })
</script>
<script>
    $("#search-form").submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: "GET",
            url: "{{route('product.searchAdvance')}}",
            // lấy toàn bộ jquery trong form thành dạng name=iphone&price=10-20&status=0 trên thanh tìm kiếm
            data: $(this).serialize(),
            beforeSend: function() {
                $("#search").prop('disabled', true);
                $("#search").text("Searching...");
            },
            success: function(data) {
                $("#product-list").html(data)
            },
            complete: function() {
                $("#search").prop('disabled', false);
                $("#search").text("Search");
            }
        })
    })
</script>
<!-- cái này dùng để khi bấm trang 2 thì nó ko reload lại trang  -->
<script>
    $(document).on('click', ".pagination-link", function(e) {
        e.preventDefault();
        var url = $(this).attr("href");
        $.ajax({
            type: "GET",
            url: url,
            success: function(data) {
                $("#product-list").html(data)
            }
        })
    })
</script>
@endsection
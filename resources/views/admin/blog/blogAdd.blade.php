@extends('admin.layouts.app')

@section('title', 'Country')

@section('content')
<div class="page-wrapper">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header bg-white">
                        <h3 class="mb-0">
                            Blog Management
                        </h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('blog.add') }}" enctype="multipart/form-data"  method="POST">
                            @csrf
                            <div class="mb-3">
                                <label>Tên tiêu đề</label>
                                <input type="text" name="title" class="form-control">
                                @error('title')
                                <span style="color:red">{{$message}}</span>
                                @enderror
                                <label>Hình ảnh</label>
                                <input type="file" name="image" class="form-control">
                                @error('image')
                                <span style="color:red">{{$message}}</span>
                                @enderror
                                <label>Mô tả</label>
                                <input type="text" name="description" class="form-control">
                                @error('description')
                                <span style="color:red">{{$message}}</span>
                                @enderror
                                <label>Nội dung</label>
                                <textarea name="content" id="content"></textarea>
                                @error('content')
                                <span style="color:red">{{$message}}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-success">Lưu</button>
                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>
<script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
<script src="{{ asset('ckfinder/ckfinder.js') }}"></script>

<script>
    CKEDITOR.replace('content', {
        filebrowserBrowseUrl: '{{ asset("ckfinder/ckfinder.html") }}',
        filebrowserUploadUrl: '{{ asset("ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files") }}',
        filebrowserImageUploadUrl: '{{ asset("ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images") }}'
    });
</script>
@endsection
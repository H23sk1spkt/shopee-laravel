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
                            Category Management
                        </h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('category.add') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label>Tên danh mục</label>
                                <input type="text" name="title" class="form-control">
                                @error('title')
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

@endsection
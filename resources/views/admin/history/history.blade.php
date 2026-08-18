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
                            History Management
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped table-hover table-bordered align-middle">

                                <thead class="table-dark">

                                    <tr>
                                        <th width="80">ID</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Name</th>
                                        <th>id_user</th>
                                        <th>Bill</th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach($histories as $history)
                                    <tr>
                                        <td>{{$history->id}}</td>
                                        <td>{{$history->email}}</td>
                                        <td>{{$history->phone}}</td>
                                        <td>{{$history->name}}</td>
                                        <td>{{$history->id_user}}</td>
                                        <td>{{$history->price}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end mt-4">

                            <button class="btn btn-primary px-4">
                                <a href="{{route('brand.add.view')}}">+ Add Brand</a>
                            </button>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
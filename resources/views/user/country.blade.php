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
                            Country Management
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped table-hover table-bordered align-middle">

                                <thead class="table-dark">

                                    <tr>
                                        <th width="80">ID</th>
                                        <th>Country Name</th>
                                        <th width="150" class="text-center">
                                            Action
                                        </th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach($data as $country)
                                    <tr>
                                        <td>{{$country->id}}</td>
                                        <td>{{$country->title}}</td>

                                        <td class="text-center">
                                            <a href="{{url('/country/'.$country->id)}}">Delete</a>
                                            

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end mt-4">

                            <button class="btn btn-primary px-4">
                                <a href="{{route('country.add.view')}}">+ Add Country</a>
                            </button>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
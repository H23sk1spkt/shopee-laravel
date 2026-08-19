@extends('admin.layouts.app')

@section('title', 'User')

@section('content')

<div class="page-wrapper">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header bg-white">
                        <h3 class="mb-0">
                            User Management
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-striped table-hover table-bordered align-middle">

                                <thead class="table-dark">

                                    <tr>
                                        <th width="80">ID</th>
                                        <th>Name</th>
                                        <th>email</th>
                                        <th>phone</th>
                                        <th>Avatar</th>
                                        <th>Country</th>
                                        <th>level</th>
                                        <th width="150" class="text-center">
                                            Action
                                        </th>
                                    </tr>

                                </thead>

                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>{{$user->id}}</td>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}}</td>
                                        <td>{{$user->phone}}</td>
                                        <td>
                                            <img style="width:100px;height:100px;" src="{{asset('uploads/user/avatar/'.$user->avatar)}}" alt="">
                                        </td>
                                        <td>{{$user->country_name}}</td>
                                        <td>{{$user->level}}</td>
                                        <td class="text-center">
                                            <a href="{{route('admin.user.edit.view',$user->id)}}">Edit</a>
                                            @if((int) $user->level !==1 )
                                            <a href="{{route('admin.user.delete',$user->id)}}">Delete</a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
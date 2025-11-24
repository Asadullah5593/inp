@extends('common::layouts.master')

@section('aboutus')
    active
@endsection

@section('content')

<div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
            <!-- page info start-->

            <div class="admin-section">
                <div class="row clearfix m-t-30">
                    <div class="col-12">
                        <div class="navigation-list bg-white p-20">
                            <div class="add-new-header clearfix m-b-20">
                                <div class="row">
                                    <div class="col-12">
                                        @if(session('error'))
                                            <div id="error_m" class="alert alert-danger">
                                                {{session('error')}}
                                            </div>
                                        @endif
                                        @if(session('success'))
                                            <div id="success_m" class="alert alert-success">
                                                {{session('success')}}
                                            </div>
                                        @endif
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="block-header col-6">
                                        <h2>{{ __('aboutus') }}</h2>
                                    </div>

                                    <div class="col-6 text-right">
                                        <a href="{{ route('create-aboutus') }}" class="btn btn-primary btn-sm"><i class="m-r-10 mdi mdi-plus"></i>{{__('add_aboutus')}}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive all-pages">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                    <tr role="row">
                                        <th>#</th>
                                        <th>Language</th>
                                        <th>Content</th>
                                        <th>{{ __('options') }}</th>

                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($aboutUs as $rows)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$rows->language}}</td>
                                            <td>{{$rows->para1}}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a href="{{ route('aboutus-edit',['id'=>Crypt::encrypt($rows->id)]) }}"><i class="fa fa-edit option-icon"></i></a>
                                                </div>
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

            <!-- page info end-->
        </div>
    </div>

@endsection

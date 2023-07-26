@extends('common::layouts.master')

@section('termsconditions_message')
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
                                        <h2>{{ __('termsconditions') }}</h2>
                                    </div>
                                    <div class="col-6 text-right">
                                        <a href="{{ route('create-terms_conditions') }}" class="btn btn-primary btn-sm"><i
                                                class="m-r-10 mdi mdi-plus"></i>{{__('add_termsconditions')}}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive all-pages">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                    <tr role="row">
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Content</th>
                                        {{-- @if(Sentinel::getUser()->hasAccess(['termsconditions_write']) || Sentinel::getUser()->hasAccess(['termsconditions_delete']))
                                        --}}
                                            <th>{{ __('options') }}</th>
                                        {{-- @endif
                                        --}}

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($terms_conditions as $rows)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$rows->title}}</td>
                                            <td>{!!$rows->content!!}</td>
                                           
                                            <td>
                                                <div class="dropdown">

                                                    <a href="{{ route('terms_conditions-edit',['id'=>Crypt::encrypt($rows->id)]) }}"><i class="fa fa-edit option-icon"></i></a>
                                                    <a href="javascript:void(0)"
                                                        onclick="delete_item('terms_conditions','{{ $rows->id }}')"><i
                                                            class="fa fa-trash option-icon"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- page info end-->
        </div>
    </div>

@endsection

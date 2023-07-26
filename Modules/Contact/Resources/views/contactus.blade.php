@extends('common::layouts.master')

@section('contact_message')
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
                                        <h2>Contact Us</h2>
                                    </div>
                                    <div class="col-6 text-right">
                                        <a href="{{ route('create-contactus') }}" class="btn btn-primary btn-sm"><i
                                                class="m-r-10 mdi mdi-plus"></i>{{__('add_contactus')}}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive all-pages">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                    <tr role="row">
                                        <th>#</th>
                                        <th>Incharge Name</th>
                                        <th>Title</th>
                                        <th>Phone No</th>
                                        <th>Whatsapp</th>
                                        {{-- @if(Sentinel::getUser()->hasAccess(['contactus_write']) || Sentinel::getUser()->hasAccess(['contactus_delete']))
                                        --}}
                                            <th>{{ __('options') }}</th>
                                        {{-- @endif
                                        --}}

                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($contactus as $rows)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$rows->incharge}}</td>
                                            <td>{{$rows->title}}</td>
                                            <td>{{$rows->contact}}</td>
                                            <td>{{$rows->whatsapp}}</td>
                                           
                                            <td>
                                                <div class="dropdown">

                                                    <a href="{{ route('contactus-edit',['id'=>Crypt::encrypt($rows->id)]) }}"><i class="fa fa-edit option-icon"></i></a>
                                                    
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <div class="block-header">
                                    <h2>{{ __('showing')}} {{ $contactus->firstItem()}} {{ __('to') }} {{ $contactus->lastItem()}}
                                                of {{ $contactus->total()}} {{ __('entries') }}</h2>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 text-right">
                                    <div class="table-info-pagination float-right">
                                        <nav aria-label="Page navigation example">
                                                {!! $contactus->render() !!}
                                        
                                            </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- page info end-->
        </div>
    </div>

@endsection

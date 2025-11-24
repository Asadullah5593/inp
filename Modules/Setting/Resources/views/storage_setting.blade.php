@extends('common::layouts.master')
@section('settings')
    aria-expanded="true"
@endsection
@section('s-show')
    show
@endsection
@section('settings_active')
    active
@endsection
@section('setting-storage')
    active
@endsection

@section('content')
    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
            <!-- page info start-->
            @if(session('error'))
                <div id="error_m" class="alert alert-danger">
                    {{session('error')}}
                </div>
            @endif
            @if(session('success'))
                <div id="success_m" class="alert alert-success">
                    {{ session('success') }}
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

            <input type="hidden" name="url" id="url" value="{{url('/')}}">

            <div class="row clearfix">
                <div class="col-12">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="add-new-page  bg-white p-0 m-b-20">

                                <nav>
                                    @include('setting::common.nav')
                                </nav>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="add-new-page  bg-white p-20 m-b-20">
                                <div class="tab-content" id="nav-tabContent">

                                    <!-- single tab content start -->
                                    <div class="tab-pane fade show active" id="storage_settings" role="tabpanel">
                                        {!!  Form::open(['route' => 'update-settings', 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'update-settings']) !!}
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="default_storage"
                                                       class="col-form-label">{{ __('default_storage') }}</label>
                                                <select name="default_storage" id="default_storage"
                                                        class="form-control">
                                                    <option @if( settingHelper('default_storage') =='local') selected
                                                            @endif value="local">local
                                                    </option>
                                                    <option @if( settingHelper('default_storage') =='s3') selected
                                                            @endif value="s3">AWS s3
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="inputFilds {{settingHelper('default_storage') == 'local'? 'display-nothing':''}}" id="s3Div">
                                             <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="aws_access_key_id" class="col-form-label">{{ __('aws_access_key_id') }}</label>
                                                    <input name="aws_access_key_id"value="{{ strtolower(\Config::get('app.demo_mode') == 'yes') ? '*************' : settingHelper('aws_access_key_id') }}" id="aws_access_key_id" class="form-control" type="text" placeholder="IKIAQYWNX08HZZEHABCD">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="aws_secret_access_key" class="col-form-label">{{ __('aws_secret_access_key') }}</label>
                                                    <input name="aws_secret_access_key"value="{{ strtolower(\Config::get('app.demo_mode') == 'yes') ? '***************' : settingHelper('aws_secret_access_key') }}" id="aws_secret_access_key" class="form-control" type="text" placeholder="aBcDbBa64yvovEhS4AbCdZCriyQQ6nRf3BmhAbCC">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="aws_default_region" class="col-form-label">{{ __('aws_default_region') }}</label>
                                                    <input name="aws_default_region"value="{{ strtolower(\Config::get('app.demo_mode') == 'yes') ? '***************' : settingHelper('aws_default_region') }}" id="aws_default_region" class="form-control" type="text" placeholder="ap-south-1">
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="aws_bucket" class="col-form-label">{{ __('aws_bucket') }}</label>
                                                    <input name="aws_bucket" value="{{ strtolower(\Config::get('app.demo_mode') == 'yes') ? '***************' : settingHelper('aws_bucket') }}" id="aws_bucket" class="form-control" type="text" placeholder="demo123">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 m-t-20">
                                                <div class="form-group form-float form-group-sm text-right">
                                                    <button type="submit" name="status"
                                                            class="btn btn-primary pull-right"><i
                                                            class="m-r-10 mdi mdi-content-save-all"></i>{{ __('save_changes') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        {{ Form::close() }}
                                    </div>
                                    <!-- single tab content end -->
                                </div>
                            </div>

                        </div>
                    </div>
                    <!--  tab end -->
                </div>
            </div>
            <!-- right sidebar end -->
        </div>
    </div>

@endsection


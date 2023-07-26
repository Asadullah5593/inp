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
@section('update-database')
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

            {{--  {!!  Form::open(['route' => 'update-settings', 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'update-settings']) !!} --}}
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
                                    <div class="tab-pane fade show active" id="general_settings" role="tabpanel">
                                        <div class="block-header">
                                            <div>
                                                <span class="text-warning">{{ __('please_make_sure_you_have_set_writable_permision_following_folder') }}</span>
                                            </div>
                                            <strong><span>./env</span></strong>
                                        </div>
                                        {!!  Form::open(['route' => 'update-database', 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'update-settings']) !!}

                                        <div class="row">
                                            @if(settingHelper('version') == "" || settingHelper('version') < 142)
                                                <div class="col-12 m-t-20 text-center">
                                                    <div class="alert alert-danger">
                                                        <h4 class="bold">{{__('your_version')}}</h4>
                                                        <span class="font-medium bold">V{{ settingHelper('version') }}({{__('go_to_upgrade')}})</span>
                                                        <input type="hidden" name="version" value="142">
                                                    </div>
                                                </div>
                                            @else
                                                <div class="col-12 m-t-20 text-center">
                                                    <div class="alert alert-success">
                                                        <h4 class="bold">{{__('your_version')}}</h4>
                                                        <span class="font-medium bold">V{{ settingHelper('version') }}({{__('already_up_to_date')}})</span>

                                                    </div>
                                                </div>
                                            @endif

                                        </div>
                                        @if(settingHelper('version') == "" || settingHelper('version') < 142)
                                            <div class="row">
                                                <div class="col-12 m-t-20">
                                                    <div class="form-group form-float form-group-sm text-right">
                                                        <button type="submit" name="status"
                                                                class="btn btn-primary pull-right"><i
                                                                class="m-r-10 mdi mdi-content-save-all"></i>{{ __('database_sync') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        {{ Form::close() }}
                                    </div>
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



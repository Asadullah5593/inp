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
@section('setting-social-login')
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
                                        <!-- single tab content start -->
                                        <div class="tab-pane fade show active" id="recaptcha_settings" role="tabpanel">
                                            {!!  Form::open(['route' => 'update-settings', 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'update-settings']) !!}

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="facebook_client_id"
                                                        class="col-form-label">{{ __('facebook_client_id') }}</label>
                                                    <input id="facebook_client_id" class="form-control" name="facebook_client_id"
                                                value="{{ settingHelper('facebook_client_id') }}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="facebook_client_secretkey"
                                                        class="col-form-label">{{ __('facebook_client_secretkey') }}</label>
                                                    <input id="facebook_client_secretkey" class="form-control" name="facebook_client_secretkey"
                                                        data-role="tagsinput"
                                                        value="{{ settingHelper('facebook_client_secretkey') }}">
                                                </div>

                                                <div class="form-group">
                                                    <label for="facebook_default_graph_version"
                                                        class="col-form-label">{{ __('facebook_default_graph_version') }}</label>
                                                    <input id="facebook_default_graph_version" class="form-control" name="facebook_default_graph_version"
                                                        data-role="tagsinput"
                                                        value="{{ settingHelper('facebook_default_graph_version') }}">
                                                </div>
                                        </div>
                                        <hr>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="youtube_api_id"
                                                    class="col-form-label">{{ __('youtube_api_id') }}</label>
                                                <input id="youtube_api_id" class="form-control" name="youtube_api_id"
                                            value="{{ settingHelper('youtube_api_id') }}">
                                            </div>
                                        </div>
                                    
                                        <hr>

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="twitter_consumer_key"
                                                    class="col-form-label">{{ __('twitter_consumer_key') }}</label>
                                                <input id="twitter_consumer_key" class="form-control" name="twitter_consumer_key"
                                            value="{{ settingHelper('twitter_consumer_key') }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="twitter_consumer_secret"
                                                    class="col-form-label">{{ __('twitter_consumer_secret') }}</label>
                                                <input id="twitter_consumer_secret" class="form-control" name="twitter_consumer_secret"
                                            value="{{ settingHelper('twitter_consumer_secret') }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="twitter_access_token"
                                                    class="col-form-label">{{ __('twitter_access_token') }}</label>
                                                <input id="twitter_access_token" class="form-control" name="twitter_access_token"
                                            value="{{ settingHelper('twitter_access_token') }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="twitter_access_token_secret"
                                                    class="col-form-label">{{ __('twitter_access_token_secret') }}</label>
                                                <input id="twitter_access_token_secret" class="form-control" name="twitter_access_token_secret"
                                            value="{{ settingHelper('twitter_access_token_secret') }}">
                                            </div>

                                            <div class="form-group">
                                                <label for="twitter_api_version"
                                                    class="col-form-label">{{ __('twitter_api_version') }}</label>
                                                <input id="twitter_api_version" class="form-control" name="twitter_api_version"
                                                    data-role="tagsinput"
                                                    value="{{ settingHelper('twitter_api_version') }}">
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
                                        {{-- {{ Form::close() }} --}}
                                    </div>
                                    <!-- single tab content end -->
                                </div>
                            </div>

                        </div>
                    </div>
                    <!--  tab end -->
                </div>
            </div>
            <!-- Main Content Section End -->
        </div>
    </div>

@endsection

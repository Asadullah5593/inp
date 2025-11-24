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

                                            <div class="form-group text-left mb-0">
                                                <label>{{ __('facebook_url') }}</label>
                                                <input type="text" class="form-control" name="facebook_url" value="{{ settingHelper('facebook_url') }}"  placeholder="https://www.facebook.com">
                                            </div>
                                            <div class="form-group text-left mb-0">
                                                <label>{{ __('twitter_url') }}</label>
                                                <input type="text" class="form-control" name="twitter_url" value="{{ settingHelper('twitter_url') }}" placeholder="https://www.twitter.com">
                                            </div>
                                            <div class="form-group text-left mb-0">
                                                <label>{{ __('instagram_url') }}</label>
                                                <input type="text" class="form-control" name="instagram_url" value="{{ settingHelper('instagram_url') }}" placeholder="https://www.instagram.com">
                                            </div>
                                            
                                            <div class="form-group text-left mb-0">
                                                <label>{{ __('youtube_url') }}</label>
                                                <input type="text" class="form-control" name="youtube_url" value="{{ settingHelper('youtube_url') }}" placeholder="https://www.youtube.com">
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

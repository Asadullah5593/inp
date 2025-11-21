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
@section('setting-seo')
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
                                    <div class="tab-pane fade show active" id="seo_settings" role="tabpanel">
                                        {!!  Form::open(['route' => 'sitemap', 'method' => 'get', 'enctype' => 'multipart/form-data', 'id' => 'sitemap']) !!}
                                        <div class="row">

                                            <div class="col-12 m-t-20">
                                                <div class="form-group form-float form-group-sm ">
                                                    <a href="{{ url('sitemap.xml') }}" class="btn btn-primary pull-right" target="_blank"> <i
                                                            class="fa fa-link m-r-10" ></i>{{ __('go_to_sitemap') }}</a>
                                                    <button type="submit" name="status"
                                                            class="btn btn-primary pull-right"><i
                                                            class="m-r-10 mdi mdi-content-save-all"></i>{{ __('generate_sitemap') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        {{ Form::close() }}


                                        {!!  Form::open(['route' => 'update-settings', 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'update-settings']) !!}
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="settings_language">{{ __('language') }}</label>
                                                <select class="form-control" name="seo_language" id="seo_language">
                                                    @foreach ($activeLang as  $lang)
                                                        <option
                                                            @if(settingHelper('default_language')==$lang->code) Selected
                                                            @endif value="{{$lang->code}}">{{$lang->name}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="seo_title"
                                                       class="col-form-label">{{ __('seo_title') }}</label>
                                                <input id="seo_title" class="form-control" name="seo_title"
                                                       value="{{ settingHelper('seo_title') }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="seo_keywords"
                                                       class="col-form-label">{{ __('seo_keywords') }}</label>
                                                <input id="seo_keywords" class="form-control" name="seo_keywords"
                                                       data-role="tagsinput"
                                                       value="{{ settingHelper('seo_keywords') }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="seo_meta_description"
                                                       class="col-form-label">{{ __('seo_meta_description') }}</label>
                                                <textarea id="seo_meta_description" class="form-control"
                                                          name="seo_meta_description">{{ settingHelper('seo_meta_description') }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="author_name"
                                                       class="col-form-label">{{ __('author_name') }}</label>
                                                <input id="author_name" class="form-control" name="author_name"
                                                       value="{{ settingHelper('author_name') }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="og_title"
                                                       class="col-form-label">{{ __('og_title') }}</label>
                                                <input id="og_title" class="form-control" name="og_title"
                                                       value="{{ settingHelper('og_title') }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="og_description"
                                                       class="col-form-label">{{ __('og_description') }}</label>
                                                <input id="og_description" class="form-control" name="og_description"
                                                       value="{{ settingHelper('og_description') }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="og_image" class="upload-file-btn btn btn-primary"><i
                                                        class="fa fa-folder input-file"
                                                        aria-hidden="true"></i> {{ __('og_image')}}</label>
                                                <input id="og_image" name="og_image" onChange="swapImage(this)"
                                                       data-index="2" type="file" class="form-control d-none"
                                                       accept="image/*">
                                            </div>
                                            <div class="form-group text-center">
                                                @if(settingHelper('og_image') != Null)
                                                    <img src="{{ static_asset(settingHelper('og_image')) }}" width="200" data-index="2"
                                                          alt="og_image">
                                                @else
                                                    <img src="{{static_asset('default-image/default-100x100.png') }}" data-index="2" alt="user" class="img-responsive ">
                                                @endif
                                            </div>
                                            <div class="form-group">
                                                <label for="google_analytics_id"
                                                       class="col-form-label">{{ __('google_analytics_id') }}</label>
                                                <input id="google_analytics_id" class="form-control"
                                                       name="google_analytics_id"
                                                       value="{{ settingHelper('google_analytics_id') }}">
                                            </div>
                                            <div class="form-group">
                                                <label for="addthis_public_id"
                                                       class="col-form-label">{{ __('addthis_script') }}</label>
                                                <textarea name="addthis_public_id" id="addthis_public_id"
                                                          class="form-control">{{ strtolower(\Config::get('app.demo_mode') == 'yes') ? '********' : base64_decode(settingHelper('addthis_public_id')) }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="addthis_toolbox"
                                                       class="col-form-label">{{ __('addthis_toolbox') }}</label>
                                                <textarea name="addthis_toolbox" id="addthis_toolbox"
                                                          class="form-control">{{ strtolower(\Config::get('app.demo_mode') == 'yes') ? '****************' : base64_decode(settingHelper('addthis_toolbox')) }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="adthis_option"
                                                       class="col-form-label">{{ __('adthis_option') }}</label>
                                                <select name="adthis_option" id="adthis_option" class="form-control">
                                                    <option @if( settingHelper('adthis_option') =='1') selected
                                                            @endif value="1">{{ __('enable') }}</option>
                                                    <option @if( settingHelper('adthis_option') !='1') selected
                                                            @endif value="0">{{ __('disable') }}</option>
                                                </select>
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $.ajax({
        url: '{{ route('get.seo.meta.description') }}',
        type: 'GET',
        success: function(response) {
            $('#seo_meta_description').val(response.seo_meta_description);
        },
        error: function(xhr) {
            console.error(xhr);
            alert('Error fetching SEO meta description.');
        }
    });
});
</script>
@endsection


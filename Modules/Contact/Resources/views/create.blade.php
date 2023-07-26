
@extends('common::layouts.master')

@section('contactus')
    active
@endsection

@section('content')

<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content ">
        <!-- page info start-->
        {!!  Form::open(['route' => 'store-contactus','method' => 'post', 'enctype'=>'multipart/form-data']) !!}
        <div class="row clearfix">
            <div class="col-12">
                <div class="add-new-page  bg-white p-20 m-b-20">
                    <div class="add-new-header clearfix">
                        <div class="row">
                            <div class="col-6">
                                <div class="block-header">
                                    <h2>{{ __('add_contactus') }}</h2>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <a href="{{ route('contactus') }}" class="btn btn-primary btn-add-new btn-sm"><i
                                        class="fas fa-arrow-left"></i>
                                    {{ __('back_to_contactus') }}
                                </a>
                            </div>
                        </div>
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


                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="post_language">{{ __('select_language') }}*</label>
                            <select class="form-control dynamic-category" id="post_language" name="language"
                            data-dependent="category_id" required>
                                @foreach ($activeLang as  $lang)
                                    <option
                                        @if(App::getLocale()==$lang->code) Selected
                                        @endif value="{{ $lang->code }}">{{ $lang->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="title" class="col-form-label">{{ __('title') }}*</label>
                            <input id="title" name="title" type="text" class="form-control">
                        </div>
                    </div>
             
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="sub_title" class="col-form-label">{{ __('sub_title') }}*</label>
                            <input id="sub_title" name="sub_title" type="text" class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="phone_no" class="col-form-label">{{ __('phone_no') }}*</label>
                            <input id="phone_no" name="phone_no" type="text" class="form-control mask">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="whatsapp" class="col-form-label">{{ __('whatsapp') }}*</label>
                            <input id="whatsapp" name="whatsapp" type="text" class="form-control mask">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="incharge_name" class="col-form-label">{{ __('incharge_name') }}*</label>
                            <input id="incharge_name" name="incharge_name" type="text" class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="address" class="col-form-label">{{ __('address') }}*</label>
                            <textarea  name="address" class="form-control" name="address" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <div class="col-sm-12">
                        <div class="field" align="left">
                            <label for="images" class="upload-file-btn btn btn-primary"><i
                                    class="fa fa-folder input-file"
                                    aria-hidden="true"></i> {{__('select_image')}} 
                            </label><br>
                            <input type="file" id="images" class="d-none " name="image"
                            />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group form-float form-group-sm">
                                <button type="submit" class="btn btn-primary float-right m-t-20"><i
                                        class="mdi mdi-plus"></i>{{ __('add_contactus') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    <!-- page info end-->
    </div>
</div>

@endsection

@push('include_js')

    <script>
        $(document).ready(function () {
            $('#content_type').change(function () {
                let contentType = $(this).val();
                if (contentType == {{ \Modules\Widget\Enums\WidgetContentType::CUSTOM }}) {
                    $('#content_container').removeClass('d-none');
                } else {
                    $('#content_container').addClass('d-none');
                    tinymce.get('content').setContent('');
                }
            });
            $('#content_type').change(function () {
                let contentType = $(this).val();
                if (contentType == {{ \Modules\Widget\Enums\WidgetContentType::TAGS }}) {
                    $('#tags_container').removeClass('d-none');
                } else {
                    $('#tags_container').addClass('d-none');
                }
            });

            $('#location').change(function () {
                let location = $(this).val();
                if (location == {{ \Modules\Widget\Enums\WidgetLocation::RIGHT_SIDEBAR }}) {
                    
                    if($('#content_type').val() == {{ \Modules\Widget\Enums\WidgetContentType::VOTING_POLL }}){
                        $('#poll-area').removeClass('d-none');
                    }
                    $('#content_type').removeClass('d-none');
                    $('#content_type_header').addClass('d-none');
                    $('#content_type_footer').addClass('d-none');
                    $('#ad-area').addClass('d-none');
                    $('#poll-area').addClass('d-none');
                } else if (location == {{ \Modules\Widget\Enums\WidgetLocation::FOOTER }}) {
                    $('#content_type').addClass('d-none');
                    $('#content_type_header').addClass('d-none');
                    $('#content_type_footer').removeClass('d-none');
                    $('#ad-area').addClass('d-none');
                    $('#poll-area').addClass('d-none');
                } else {
                    $('#content_type').addClass('d-none');
                    $('#content_type_header').removeClass('d-none');
                    $('#content_type_footer').addClass('d-none');
                    $('#ad-area').removeClass('d-none');
                }
            });

            $('#content_type, #content_type_footer, #content_type_header').change(function () {
                let type = $(this).val();
                if (type == {{ \Modules\Widget\Enums\WidgetContentType::AD }}) {
                    $('#ad-area').removeClass('d-none');
                    if (window.canRunAds === undefined) {
                        $('#addBlocekerDetected').removeClass('d-none');
                    }
                    if (window.canRunAds !== undefined) {
                        $('#addBlocekerDetected').addClass('d-none');
                    }
                } else {
                    $('#ad-area').addClass('d-none');
                    $('#addBlocekerDetected').addClass('d-none');
                }

                if (type == {{ \Modules\Widget\Enums\WidgetContentType::VOTING_POLL }}) {
                    $('#poll-area').removeClass('d-none');
                } else {
                    $('#poll-area').addClass('d-none');
                }


            });

        });
    </script>
    <script src="{{static_asset('js/tagsinput.js')}}"></script>
@endpush

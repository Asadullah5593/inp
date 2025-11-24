@extends('common::layouts.master')
@section('post-aria-expanded')
    aria-expanded="true"
@endsection
@section('post-show')
    show
@endsection
@section('post')
    active
@endsection
@section('category-active')
    active
@endsection
@section('modal')
    @include('gallery::video-gallery')
@endsection

@section('content')

    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
            <!-- page info start-->
            <div class="row clearfix">
                <div class="col-12">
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
                        <!-- Main Content section start -->
                        <div class="col-12 col-lg-12">
                            {!!  Form::open(['route'=>'update-category','method' => 'post', 'enctype' => "multipart/form-data"]) !!}
                            <div class="add-new-page  bg-white p-20 m-b-20">
                                <div class="block-header">
                                    <h2>{{ __('update_category') }}</h2>
                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="language">{{ __('select_language') }}*</label>
                                        <select class="form-control" name="language" id="language">
                                            @foreach ($activeLang as  $lang)
                                                <option
                                                    @if($category->language==$lang->code) Selected
                                                    @endif value="{{$lang->code}}">{{$lang->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="category-name" class="col-form-label">{{ __('category_name') }}
                                            *</label>
                                        <input id="category-name" name="category_name"
                                               value="{{ $category->category_name }}" type="text" class="form-control">
                                        <input name="category_id" value="{{ $category->id }}" type="hidden">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="category-slug" class="col-form-label"><b>{{ __('slug') }}</b>
                                            ({{ __('slug_message') }})</label>
                                        <input id="category-slug" name="slug" value="{{ $category->slug }}" type="text"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="category-desc" class="col-form-label"><b>{{ __('description') }}</b>
                                            ({{ __('meta_tag') }})</label>
                                        <input id="category-desc" name="meta_description"
                                               value="{{ $category->meta_description }}" type="text"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="category-keywords"
                                               class="col-form-label"><b>{{ __('keywords') }}</b> ({{ __('meta_tag') }})</label>
                                        <input id="category-keywords" name="meta_keywords"
                                               value="{{ $category->meta_keywords }}" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label for="category-order" class="col-form-label">{{ __('order') }}</label>
                                        <input id="category-order" value="{{ $category->order }}" name="order"
                                               type="number" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="field" align="left">
                                        <label for="images" class="upload-file-btn btn btn-primary"><i
                                                class="fa fa-folder input-file"
                                                aria-hidden="true"></i> {{__('update_banner_image')}} *
                                        </label><br>

                                        <input type="file" id="images" class="d-none " name="banner_image"
                                               />
                                        <span class="each" id="file1">
                                            @if(isset($category->original_image) && $category->original_image != NULL )
                                                <img class="imageThumb" src="{{asset($category->original_image)}}" title="banner image">
                                            @endif
                                            <br>
                                        </span>
                                    </div>

                                </div>

                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <button type="button" id="btnVideoModal" class="btn btn-primary" data-toggle="modal" data-target=".video-modal-lg">{{ __('update_banner_video') }}</button>
                                        <input id="video_id" name="banner_video" type="hidden" class="form-control video_id">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    {{-- <label>{{ __('video_preview') }}</label> --}}
                                    <div class="form-group">
                                    @if(isFileExist($category->video, @$category->video->original))
                                  
                                            <iframe width="200" height="200" class="embed-responsive-item embedded-video" src="{{asset($category->video->original)}}" allowfullscreen ng-show="showvideo"></iframe>

                                    @else
                                        <img id="video_thumb"
                                         src="{{static_asset('default-image/default-video-100x100.png') }} "id="image_preview" width="200" height="200"
                                         alt="image" class="img-responsive img-thumbnail video_preview">
                                    @endif
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="block-header">
                                        <h2>{{__('display')}}</h2>
                                    </div>
                                    <div class="row p-l-15">
                                        <div class="col-12 col-md-4">
                                            <div class="form-title">
                                                <label for="is_video">{{__('status')}}</label>
                                            </div>
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <label class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" name="is_video" id="visibility_show" value="1" class="custom-control-input" data-parsley-multiple="visibility" {{ $category->is_video == 1? 'checked':"" }}>
                                                <span class="custom-control-label">{{__('video')}}</span>
                                            </label>
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <label class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" name="is_video" id="visibility_hide" value="0" class="custom-control-input" data-parsley-multiple="visibility" {{ $category->is_video == 0? 'checked':"" }}>
                                                <span class="custom-control-label">{{__('image')}}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="block-header">
                                        <h2>{{__('featured')}}</h2>
                                    </div>
                                    <div class="row p-l-15">
                                        <div class="col-12 col-md-4">
                                            <div class="form-title">
                                                <label for="is_featured">{{__('status')}}</label>
                                            </div>
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <label class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" name="is_featured" id="visibility_show" value="1" {{ $category->is_featured == 1? 'checked':"" }} class="custom-control-input" >
                                                <span class="custom-control-label">{{__('yes')}}</span>
                                            </label>
                                        </div>
                                        <div class="col-3 col-md-2">
                                            <label class="custom-control custom-radio custom-control-inline">
                                                <input type="radio" name="is_featured" id="visibility_hide" value="0" {{ $category->is_featured == 0? 'checked':"" }} class="custom-control-input" >
                                                <span class="custom-control-label">{{__('no')}}</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 m-t-20">
                                        <div class="form-group form-float form-group-sm text-right">
                                            <button type="submit" name="btnSubmit" class="btn btn-primary pull-right"><i
                                                    class="m-r-10 mdi mdi-content-save-all"></i>{{ __('update_category') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            {!! Form::close() !!}
                        </div>
                        <!-- Main Content section end -->
                    </div>
                </div>
            </div>
            <!-- page info end-->
        </div>
    </div>

@endsection

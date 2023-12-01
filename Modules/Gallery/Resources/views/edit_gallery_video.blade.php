@extends('common::layouts.master')
@section('gallery-aria-expanded')
    aria-expanded="true"
@endsection
@section('gallery-show')
    show
@endsection
@section('gallery')
    active
@endsection
@section('all-videos-active')
    active
@endsection
@section('edit_video')
    active
@endsection
@section('modal')
    @include('gallery::image-gallery')
    @include('gallery::video-gallery')
@endsection

@section('content')
    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
        <form class="author-form" name="author-form" method="post" action="{{ route('update-album-video') }}" enctype="multipart/form-data">
            @csrf    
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
                            <div class="col-12 col-lg-9">
                            
                                <div class="add-new-page  bg-white p-20 m-b-20">
                                    <div class="block-header">
                                        <h2>{{ __('Video Details') }}</h2>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="post_title" class="col-form-label">{{ __('title') }}*</label>
                                            <input id="post_title" onkeyup="metaTitleSet()" name="title"
                                                value="{{$galleryVideo->title}}" type="text" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="description" class="col-form-label">{{ __('description') }}*</label>
                                            <input id="description" name="description"
                                                value="{{$galleryVideo->description}}" type="text" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="post-slug" class="col-form-label"><b>{{ __('slug') }}</b>
                                                ({{ __('slug_message') }})</label>
                                            <input id="post-slug" name="slug" value="{{$galleryVideo->slug}}" type="text"
                                                class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="language">{{ __('select_language') }} *</label>
                                            <select class="form-control dynamic-album" id="language" name="language"
                                                    required data-dependent="album_id">
                                                @foreach ($activeLang as  $lang)
                                                    <option
                                                        @if($galleryVideo->language==$lang->code) Selected
                                                        @endif value="{{ $lang->code }}">{{ $lang->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    {{-- <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="album_id">{{ __('album') }} *</label>
                                            <select class="form-control dynamic-album-tab" id="album_id" name="album_id"
                                                    required data-dependent="album_tab">
                                                <option value="">{{ __('select_album') }}</option>
                                                @foreach ($albums as $album)
                                                    <option @if(@$galleryVideo->album_id == $album->id) Selected
                                                            @endif value="{{ $album->id }}">{{ $album->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div> --}}

                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="category_id">{{ __('category') }} *</label>
                                            <select class="form-control dynamic-album-tab" id="category_id" name="category_id" required data-dependent="category_tab">
                                                <option value="">{{ __('select_category') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="sub_category_id">{{ __('sub_category') }}</label>
                                            <select class="form-control dynamic-album-tab" id="sub_category_id" name="sub_category_id" required data-dependent="sub_category_tab">
                                                <option value="">{{ __('select_sub_category') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <input type="hidden" name="gallery_video" value="{{$galleryVideo->id}}">
                                            <label class="custom-control" for="btnSubmit"></label>
                                            <button type="submit" name="btnSubmit" class="btn btn-primary pull-right"><i
                                                    class="m-r-10 mdi mdi-plus"></i>{{ __('Save Video') }}</button>
                                            <label class="" for="btnSubmit"></label>
                                        </div>
                                    </div>
                                </div>
                              
                            </div>
                            <!-- Main Content section end -->

                            <!-- right sidebar start -->
                            <div class="col-12 col-lg-3">
                        
                                <div class="add-new-page  bg-white p-20 m-b-20">
                                    <!-- Upload video tab start -->
                                    <div class="add-video-tab">
                                        <nav>
                                            <div class="nav nav-tabs m-b-20" id="nav-tab" role="tablist">
                                                <a class="nav-item nav-link active" id="upload-video-file" data-toggle="tab"
                                                href="#upload-video" role="tab">{{ __('upload_video') }}</a>

                                                <a class="nav-item nav-link" id="video-link" data-toggle="tab"
                                                href="#video_by_link" role="tab">{{ __('remove_video') }}</a>
                                            </div>
                                        </nav>

                                        <div class="tab-content" id="nav-tabContent">
                                            <div class="tab-pane fade show active" id="upload-video" role="tabpanel">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <button type="button" id="btnVideoModal" class="btn btn-primary" data-toggle="modal" data-target=".video-modal-lg">{{ __('add_video') }}</button>
                                                            <input id="video_id" name="video_id" type="hidden" value= "{{$galleryVideo->video_id}}" class="form-control video_id">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12">
                                                        {{-- <label>{{ __('video_preview') }}</label> --}}
                                                        <div class="form-group">
                                                            <div class="form-group text-center">
                                                                <img src="{{static_asset('default-image/default-video-100x100.png') }} "
                                                                    id="video_thumb" width="200"
                                                                    height="200" alt="image"
                                                                    class="img-responsive img-thumbnail video_preview">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="video_by_link" role="tabpanel">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="video_url_type"
                                                                class="col-form-label">{{ __('video_url_type') }}</label>
                                                            
                                                                <select id="video_url_type" name="video_url_type" class="form-control">
                                                                    <option value="">{{ __('select_option') }}</option>
                                                                    <option @if($galleryVideo->video_url_type === "mp4_url") selected @endif value="mp4_url">MP4 url</option>
                                                                    <option @if($galleryVideo->video_url_type === "youtube_url") selected @endif value="youtube_url">Youtube url</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label for="video_url"
                                                                class="col-form-label">{{ __('video_url') }}</label>
                                                            <input id="video_url" value="{{$galleryVideo->video_url}}" name="video_url" type="text"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Upload video tab end -->
                                    <div class="form-group">
                                        <!-- Large modal -->
                                        <button type="button" class="btn btn-primary btn-image-modal" data-id="2"
                                                data-toggle="modal"
                                                data-target=".image-modal-lg">{{ __('add_video_thumbnail') }}</button>
                                        <input id="video_thumbnail_id" name="video_thumbnail_id" type="hidden"
                                            class="form-control image_id">
                                    </div>
                                    <div class="form-group">
                                        <div class="form-group text-center">

                                            @if(isFileExist(@$galleryVideo, $result = @$galleryVideo->videoThumbnail->thumbnail))
                                                <img
                                                    src=" {{basePath($galleryVideo)}}/{{ $result }} "
                                                    data-src="{{basePath($galleryVideo)}}/{{ $result }}" id="video_thumb_preview"
                                                    width="200"  height="200" alt="image" class="img-responsive img-thumbnail lazyloaded">

                                            @else
                                                <img src="{{static_asset('default-image/default-100x100.png') }} " width="200"
                                                        height="200" alt="image" id="video_thumb_preview"
                                                        class="img-responsive img-thumbnail">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            
                            </div>
                            <!-- right sidebar end -->
                    </div>
                </div>
            </div>
            <!-- page info end-->
        </div>
        </form>
    </div>
    @section('script')

        <script>
            $(document).ready(function () {

                $('.dynamic-album').change(function () {
                    if ($(this).val() != '') {
                        var select = $(this).attr("id");
                        var value = $(this).val();
                        var dependent = $(this).data('dependent');
                        var _token = "{{ csrf_token() }}";
                        $.ajax({
                            url: "{{ route('album-fetch') }}",
                            method: "POST",
                            data: {select: select, value: value, _token: _token},
                            success: function (result) {
                                $('#' + dependent).html(result);
                            }

                        })
                    }
                });

                $('.dynamic-album-tab').change(function () {
                    if ($(this).val() != '') {
                        var select = $(this).attr("id");
                        var value = $(this).val();
                        var dependent = $(this).data('dependent');
                        var _token = "{{ csrf_token() }}";
                        $.ajax({
                            url: "{{ route('album-tabs-fetch') }}",
                            method: "POST",
                            data: {select: select, value: value, _token: _token},
                            success: function (result) {
                                $('#' + dependent).html(result);
                            }

                        })
                    }
                });

                $('#language').change(function () {
                    $('#album_tab').val('');
                    $('#album_id').val('');
                });
            });
        </script>
          <script>
        addContent = function(value) {

            var content_number = $("#content_number").val();
            content_number++;

            $.ajax({
                url: "{{ route('add-content') }}",
                method: "GET",
                data: {value: value, content_count:content_number},
                success: function (result) {
                    $('.content-area').append(result);
                    $("#content_number").val(content_number);

                    // auto scrolling to newly added element
                    var newlyAdded = 'content_'+content_number;
                    $('body, html').animate({ scrollTop: $('.'+newlyAdded).offset().top }, 1000);
                }

            });
        }


        $(document).on("click", ".add-new-page .row_remove", function () {
            let element = $(this).parents('.add-new-page');
            //element.remove(1000);
            element.hide("slow", function(){ $(this).remove(); })
        });
    </script>
    <script>
        $(document).ready(function () {
            // On change of category dropdown
            $('#category_id').change(function () {
                var categoryId = $(this).val();
    
                // Make an AJAX request to fetch sub-categories
                $.ajax({
                    url: '{{ route('getSubCategories') }}', // Update this route to your actual route
                    type: 'POST',
                    data: {
                        'category_id': categoryId,
                        '_token': '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function (data) {
                        // Clear existing options in the sub-category dropdown
                        $('#sub_category_id').empty();
    
                        // Add new options based on the response
                        $.each(data, function (key, value) {
                            $('#sub_category_id').append('<option value="' + key + '">' + value + '</option>');
                        });
                    }
                });
            });
        });
    </script>
    @endsection
@endsection
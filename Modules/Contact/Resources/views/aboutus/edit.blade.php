
@extends('common::layouts.master')

@section('about_message')
    active
@endsection

@section('content')

<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content ">
        <!-- page info start-->
        {!!  Form::open(['route' => ['update-aboutus',$aboutUs->id],'method' => 'put', 'enctype'=>'multipart/form-data']) !!}
        <div class="row clearfix">
            <div class="col-12">
                <div class="add-new-page  bg-white p-20 m-b-20">
                    <div class="add-new-header clearfix">
                        <div class="row">
                            <div class="col-6">
                                <div class="block-header">
                                    <h2>{{ __('update_aboutus') }}</h2>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <a href="{{ route('aboutus') }}" class="btn btn-primary btn-add-new btn-sm"><i
                                        class="fas fa-arrow-left"></i>
                                    {{ __('back_to_aboutus') }}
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

                    {{--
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
                    --}}
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="terms_language">{{ __('select_language') }}*</label>
                            <select class="form-control dynamic-category" id="terms_language" name="language"
                                data-dependent="category_id">
                                @foreach ($activeLang as  $lang)
                                    <option
                                        @if(isset($aboutUs->language) && $aboutUs->language ==$lang->code) Selected
                                        @endif value="{{ $lang->code }}">{{ $lang->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="para1" class="col-form-label">Paragraph 1*</label>
                        <textarea name="para1" value="{{ old('para1') }}" class="form-control" cols="30" rows="3">@isset($aboutUs->para1) {{$aboutUs->para1}}  @endisset</textarea>
                    </div>
         
                    <div class="col-12">
                        <label for="para2" class="col-form-label">Paragraph 2*</label>
                        <textarea name="para2" value="{{ old('para2') }}" class="form-control" cols="30" rows="5">@isset($aboutUs->para2) {{$aboutUs->para2}}  @endisset</textarea>
                    </div>
         
                    <div class="col-12">
                        <label for="para3" class="col-form-label">Paragraph 3*</label>
                        <textarea name="para3" value="{{ old('para3') }}" class="form-control" cols="30" rows="3">@isset($aboutUs->para3) {{$aboutUs->para3}}  @endisset</textarea>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group form-float form-group-sm">
                                <input type="hidden" name="about_us" value="{{$aboutUs->id}}">

                                <button type="submit" class="btn btn-primary float-right m-t-20"><i
                                        class="mdi mdi-plus"></i>Update About Us</button>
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



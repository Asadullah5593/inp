
@extends('common::layouts.master')

@section('terms_conditions')
    active
@endsection

@section('content')

<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content ">
        <!-- page info start-->
        {!!  Form::open(['route' => ['update-terms_conditions',$terms_conditions->id],'method' => 'put', 'enctype'=>'multipart/form-data']) !!}
        <div class="row clearfix">
            <div class="col-12">
                <div class="add-new-page  bg-white p-20 m-b-20">
                    <div class="add-new-header clearfix">
                        <div class="row">
                            <div class="col-6">
                                <div class="block-header">
                                    <h2>{{ __('update_termsconditions') }}</h2>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <a href="{{ route('terms_conditions') }}" class="btn btn-primary btn-add-new btn-sm"><i
                                        class="fas fa-arrow-left"></i>
                                    {{ __('back_to_termsconditions') }}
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
                            <label for="title" class="col-form-label">{{ __('title') }}*</label>
                            <input id="title" name="title" value="{{$terms_conditions->title}}" type="text" class="form-control">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="terms_language">{{ __('select_language') }}*</label>
                            <select class="form-control dynamic-category" id="terms_language" name="language"
                                data-dependent="category_id">
                                @foreach ($activeLang as  $lang)
                                    <option
                                        @if($terms_conditions->language==$lang->code) Selected
                                        @endif value="{{ $lang->code }}">{{ $lang->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
             
                    <div class="col-12">
                        <label for="post_content" class="col-form-label">{{ __('content') }}*</label>
                        <textarea name="content" value="{{ old('content') }}" id="post_content" cols="30" rows="5">@isset($terms_conditions->content) {{$terms_conditions->content}}  @endisset</textarea>
                    </div>
                   
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group form-float form-group-sm">
                                <input type="hidden" name="terms_conditions" value="{{Crypt::encrypt($terms_conditions->id)}}">
                                <button type="submit" class="btn btn-primary float-right m-t-20"><i class="mdi mdi-plus"></i>{{ __('update_terms_conditions') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>

@endsection



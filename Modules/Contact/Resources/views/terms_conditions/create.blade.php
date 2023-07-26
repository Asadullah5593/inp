
@extends('common::layouts.master')

@section('terms_conditions')
    active
@endsection

@section('content')

<div class="dashboard-ecommerce">
    <div class="container-fluid dashboard-content ">
        <!-- page info start-->
        {!!  Form::open(['route' => 'store-terms_conditions','method' => 'post', 'enctype'=>'multipart/form-data']) !!}
        <div class="row clearfix">
            <div class="col-12">
                <div class="add-new-page  bg-white p-20 m-b-20">
                    <div class="add-new-header clearfix">
                        <div class="row">
                            <div class="col-6">
                                <div class="block-header">
                                    <h2>{{ __('add_termsconditions') }}</h2>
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
                            <input id="title" name="title" type="text" class="form-control">
                        </div>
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
                    
                    <div class="col-12">
                        <label for="post_content" class="col-form-label">{{ __('content') }}*</label>
                        <textarea name="content" value="{{ old('content') }}" id="post_content" cols="30" rows="5"></textarea>
                    </div>
         
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group form-float form-group-sm">
                                <button type="submit" class="btn btn-primary float-right m-t-20"><i
                                        class="mdi mdi-plus"></i>{{ __('add_termsconditions') }}</button>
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


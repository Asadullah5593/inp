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
@section('all-images-active')
    active
@endsection

@section('content')

    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
            <!-- page info start-->
            <div class="admin-section">
                <div class="row clearfix m-t-30">
                    <div class="col-12">
                        <div class="navigation-list bg-white p-20">
                            <div class="add-new-header clearfix m-b-20">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="block-header">
                                            <h2>{{ __('Podcasts') }}</h2>
                                        </div>
                                    </div>
                                    @if(Sentinel::getUser()->hasAccess(['album_write']))
                                        <div class="col-6 text-right">
                                            <a href="{{ route('add-podcast') }}"
                                               class="btn btn-primary btn-sm btn-add-new"><i class="mdi mdi-plus"></i>
                                                {{ __('Add Podcast') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="table-responsive all-pages">
                                <!-- Table Filter -->
                                {{-- <div class="row table-filter-container m-b-20">
                                    <div class="col-sm-12">
                                        {!!  Form::open(['route' => 'filter-image','method' => 'GET']) !!}
                                        <div class="item-table-filter">
                                            <p class="text-muted"><small>{{ __('language') }}</small></p>
                                            <select class="form-control dynamic-album" id="language" name="language" data-dependent="album_id">
                                                @foreach ($activeLang as  $lang)
                                                    <option
                                                        @if(App::getLocale()==$lang->code) Selected
                                                        @endif value="{{ $lang->code }}">{{ $lang->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="item-table-filter">
                                            <p class="text-muted"><small>{{ __('album') }}</small></p>
                                            <select class="form-control dynamic-album-tab text-capitalize" id="album_id" name="album_id"
                                                    data-dependent="album_tab" >
                                                <option value="">{{ __('all') }}</option>
                                                @foreach ($albums as $album)
                                                    <option value="{{ $album->id }}">{{ $album->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="item-table-filter">
                                            <p class="text-muted"><small>{{__('search')}}</small></p>
                                            <input name="search_key" class="form-control" placeholder="{{__('search')}}"
                                                   type="search"  value="">
                                        </div>

                                        <div class="item-table-filter md-top-10 item-table-style">
                                            <p>&nbsp;</p>
                                            <button type="submit" class="btn bg-primary">{{ __('filter') }}</button>
                                        </div>
                                        {!! Form::close() !!}
                                    </div>
                                </div> --}}
                                <!-- Table Filter -->
                                {{-- {{ dd($audios) }} --}}
                                <table class="table table-bordered table-striped" role="grid">
                                    <thead>
                                    <tr role="row">
                                        <th>#</th>
                                        <th>{{ __('audio') }}</th>
                                        <th>{{ __('language') }}</th>
                                        <th>{{ __('album') }}</th>
                                        <th>{{ __('tab') }}</th>
                                        <th>{{ __('added_date') }}</th>
                                        @if(Sentinel::getUser()->hasAccess(['album_write']) || Sentinel::getUser()->hasAccess(['album_delete']))
                                            <th>{{ __('options') }}</th>
                                        @endif
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($audios as $a)
                                            
                                        <tr role="row">
                                            <th>{{ $a->id }}</th>
                                            <th>{{ $a->audio_name }}</th>
                                            <th>{{ "en" }}</th>
                                            <th>{{ "INP-Wealthpk" }}</th>
                                            <th></th>
                                            <th>{{ $a->created_at }}</th>
                                            <th></th>
                                        </tr>
                                        @endforeach

                                        </tbody>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- page info end-->
        </div>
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

            function set_cover(row_id) {
                var table_row = '#row_' + row_id
                var token =  "{{ csrf_token() }}";
                url = "{{ route('set-cover') }}"

                swal({
                    title: "{{ __('are_you_sure?') }}",
                    text: "{{ __('it_will_be_set_as_album_cover') }}",
                    icon: "info",
                    buttons: true,
                    buttons: ["{{ __('cancel') }}", "{{ __('add') }}"],
                    dangerMode: false,
                    closeOnClickOutside: false
                })
                    .then(function(confirmed){
                        if (confirmed){
                            $.ajax({
                                url: url,
                                type: 'post',
                                data: 'image_id=' + row_id +'&_token='+token,
                                dataType: 'json'
                            })
                                .done(function(response){
                                    swal.stopLoading();
                                    if(response.status == "success"){
                                        console.log(response);
                                        swal("{{ __('added') }}!", response.message, response.status);
                                        window.location.reload();
                                    }else{
                                        swal("Error!", response.message, response.status);
                                    }
                                })
                                .fail(function(){
                                    swal('Oops...', '{{ __('something_went_wrong_with_ajax') }}', 'error');
                                })
                        }
                    })
            }
        </script>
    @endsection
@endsection

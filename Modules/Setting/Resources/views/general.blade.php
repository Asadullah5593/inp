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
@section('setting-general')
    active
@endsection
<style>
.box {
  background: linear-gradient(to right, #131313, #2c2c2c, #131313);
  padding-top: 10px;
  margin-bottom: 10px;
  height:20%;
}
.text-3d {
  font-family: "Libre Franklin", sans-serif;
  font-size: 92px;
  color: #ff6787;
  left: 50%;
  top: 50%;
	-moz-transform:translate(-50%, 50%);
	-ms-transform:translate(-50%, 50%);
	-webkit-transform:translate(-50%, 50%);
	-o-box-transform:translate(-50%, 50%);
  transform: translate(-50%, 50%);

  -moz-text-shadow: 0 1px 0 RGB(255, 103, 135), 0 2px 0 rgb(250, 93, 125), 0 3px 0 rgb(245, 83, 115), 0 4px 0 rgb(240, 73, 105), 0 5px 0 rgb(235, 63, 95), 0 6px 0 rgb(230, 53, 85), 0 7px 0 rgb(225, 43, 75), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
  -ms-text-shadow: 0 1px 0 RGB(255, 103, 135), 0 2px 0 rgb(250, 93, 125), 0 3px 0 rgb(245, 83, 115), 0 4px 0 rgb(240, 73, 105), 0 5px 0 rgb(235, 63, 95), 0 6px 0 rgb(230, 53, 85), 0 7px 0 rgb(225, 43, 75), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
	-webkit-text-shadow: 0 1px 0 RGB(255, 103, 135), 0 2px 0 rgb(250, 93, 125), 0 3px 0 rgb(245, 83, 115), 0 4px 0 rgb(240, 73, 105), 0 5px 0 rgb(235, 63, 95), 0 6px 0 rgb(230, 53, 85), 0 7px 0 rgb(225, 43, 75), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
 -o-text-shadow: 0 1px 0 RGB(255, 103, 135), 0 2px 0 rgb(250, 93, 125), 0 3px 0 rgb(245, 83, 115), 0 4px 0 rgb(240, 73, 105), 0 5px 0 rgb(235, 63, 95), 0 6px 0 rgb(230, 53, 85), 0 7px 0 rgb(225, 43, 75), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
text-shadow: 0 1px 0 RGB(255, 103, 135), 0 2px 0 rgb(250, 93, 125), 0 3px 0 rgb(245, 83, 115), 0 4px 0 rgb(240, 73, 105), 0 5px 0 rgb(235, 63, 95), 0 6px 0 rgb(230, 53, 85), 0 7px 0 rgb(225, 43, 75), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
  -moz-transition: all 0.3s ease-in-out;
	-ms-transition: all 0.3s ease-in-out;
	-webkit-transition: all 0.3s ease-in-out;
	-o-transition: all 0.3s ease-in-out;
  transition: all 0.3s ease-in-out;
  cursor: pointer;

}
.text-3d:hover {
  -moz-text-shadow: 0 1px 0 RGB(254, 142, 123), 0 2px 0 rgb(249, 137, 117), 0 3px 0 rgb(244, 132, 112), 0 4px 0 rgb(239, 127, 107), 0 5px 0 rgb(234, 122, 102), 0 6px 0 rgb(229, 117, 97), 0 7px 0 rgb(224, 102, 92), 0 8px 0 rgb(219, 97, 87),0 9px 0 rgb(214, 92, 82), 0 1px 5px rgba(0, 0, 0, 0.05),0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15),0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
	-ms-text-shadow:0 1px 0 RGB(254, 142, 123), 0 2px 0 rgb(249, 137, 117), 0 3px 0 rgb(244, 132, 112), 0 4px 0 rgb(239, 127, 107), 0 5px 0 rgb(234, 122, 102), 0 6px 0 rgb(229, 117, 97), 0 7px 0 rgb(224, 102, 92), 0 8px 0 rgb(219, 97, 87),0 9px 0 rgb(214, 92, 82), 0 1px 5px rgba(0, 0, 0, 0.05),0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15),0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
	-webkit-text-shadow: 0 1px 0 RGB(254, 142, 123), 0 2px 0 rgb(249, 137, 117), 0 3px 0 rgb(244, 132, 112), 0 4px 0 rgb(239, 127, 107), 0 5px 0 rgb(234, 122, 102), 0 6px 0 rgb(229, 117, 97), 0 7px 0 rgb(224, 102, 92), 0 8px 0 rgb(219, 97, 87),0 9px 0 rgb(214, 92, 82), 0 1px 5px rgba(0, 0, 0, 0.05),0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15),0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
  -o-text-shadow:0 1px 0 RGB(254, 142, 123), 0 2px 0 rgb(249, 137, 117), 0 3px 0 rgb(244, 132, 112), 0 4px 0 rgb(239, 127, 107), 0 5px 0 rgb(234, 122, 102), 0 6px 0 rgb(229, 117, 97), 0 7px 0 rgb(224, 102, 92), 0 8px 0 rgb(219, 97, 87),0 9px 0 rgb(214, 92, 82), 0 1px 5px rgba(0, 0, 0, 0.05),0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15),0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
  text-shadow: 0 1px 0 RGB(254, 142, 123), 0 2px 0 rgb(249, 137, 117), 0 3px 0 rgb(244, 132, 112), 0 4px 0 rgb(239, 127, 107), 0 5px 0 rgb(234, 122, 102), 0 6px 0 rgb(229, 117, 97), 0 7px 0 rgb(224, 102, 92), 0 8px 0 rgb(219, 97, 87),0 9px 0 rgb(214, 92, 82), 0 1px 5px rgba(0, 0, 0, 0.05),0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15),0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);

	-moz-transform:translate(-51%, 51%);
	-ms-transform:translate(-51%, 51%);
	-webkit-transform:translate(-51%, 51%);
	-o-box-transform:translate(-51%, 51%);
  transform: translate(-51%, 51%);

  -moz-transition: all 0.3s ease-in-out;
	-ms-transition: all 0.3s ease-in-out;
	-webkit-transition: all 0.3s ease-in-out;
	-o-transition: all 0.3s ease-in-out;
  transition: all 0.3s ease-in-out;
  
}
.text1-3d {
  font-family: "Libre Franklin", sans-serif;
  font-size: 48px;
  color: #55cbd3;
  left: 50%;
  top: 50%;
	-moz-transform:translate(-50%, 50%);
	-ms-transform:translate(-50%, 50%);
	-webkit-transform:translate(-50%, 50%);
	-o-box-transform:translate(-50%, 50%);
  transform: translate(-50%, 50%);

  -moz-text-shadow: 0 1px 0 rgb(85, 203, 211), 0 2px 0 rgb(75, 193, 201), 0 3px 0 rgb(65, 183, 191), 0 4px 0 rgb(55, 173, 181), 0 5px 0 rgb(45, 163, 171), 0 6px 0 rgb(35, 153, 161), 0 7px 0 rgb(25, 143, 151), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
	-ms-text-shadow: 0 1px 0 rgb(85, 203, 211), 0 2px 0 rgb(75, 193, 201), 0 3px 0 rgb(65, 183, 191), 0 4px 0 rgb(55, 173, 181), 0 5px 0 rgb(45, 163, 171), 0 6px 0 rgb(35, 153, 161), 0 7px 0 rgb(25, 143, 151), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
	-webkit-transform: 0 1px 0 rgb(85, 203, 211), 0 2px 0 rgb(75, 193, 201), 0 3px 0 rgb(65, 183, 191), 0 4px 0 rgb(55, 173, 181), 0 5px 0 rgb(45, 163, 171), 0 6px 0 rgb(35, 153, 161), 0 7px 0 rgb(25, 143, 151), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
	-o-box-transform: 0 1px 0 rgb(85, 203, 211), 0 2px 0 rgb(75, 193, 201), 0 3px 0 rgb(65, 183, 191), 0 4px 0 rgb(55, 173, 181), 0 5px 0 rgb(45, 163, 171), 0 6px 0 rgb(35, 153, 161), 0 7px 0 rgb(25, 143, 151), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);
  text-shadow: 0 1px 0 rgb(85, 203, 211), 0 2px 0 rgb(75, 193, 201), 0 3px 0 rgb(65, 183, 191), 0 4px 0 rgb(55, 173, 181), 0 5px 0 rgb(45, 163, 171), 0 6px 0 rgb(35, 153, 161), 0 7px 0 rgb(25, 143, 151), 0 1px 5px rgba(0, 0, 0, 0.05), 0 3px 5px rgba(0, 0, 0, 0.15), 0 5px 10px rgba(0, 0, 0, 0.15), 0 7px 10px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.5);

  -moz-transition: all 0.3s ease-in-out;
	-ms-transition: all 0.3s ease-in-out;
	-webkit-transition: all 0.3s ease-in-out;
	-o-transition: all 0.3s ease-in-out;
  transition: all 0.3s ease-in-out;
  cursor: pointer;
}
.text1-3d:hover {
  -moz-text-shadow: 0 1px 0 RGB(199, 218, 199), 0 2px 0 rgb(194, 213, 194), 0 3px 0 rgb(189, 208, 189), 0 4px 0 rgb(184, 203, 184),0 5px 0 rgb(179, 198, 179), 0 6px 0 rgb(174, 193, 174), 0 7px 0 rgb(169, 188, 169), 0 8px 0 rgb(164, 183, 164), 0 9px 0 rgb(159, 179, 159), 0 1px 5px rgba(0, 0, 0, 0.05), 0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15), 0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
	-ms-text-shadow: 0 1px 0 RGB(199, 218, 199), 0 2px 0 rgb(194, 213, 194), 0 3px 0 rgb(189, 208, 189), 0 4px 0 rgb(184, 203, 184),0 5px 0 rgb(179, 198, 179), 0 6px 0 rgb(174, 193, 174), 0 7px 0 rgb(169, 188, 169), 0 8px 0 rgb(164, 183, 164), 0 9px 0 rgb(159, 179, 159), 0 1px 5px rgba(0, 0, 0, 0.05), 0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15), 0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
	-webkit-transform: 0 1px 0 RGB(199, 218, 199), 0 2px 0 rgb(194, 213, 194), 0 3px 0 rgb(189, 208, 189), 0 4px 0 rgb(184, 203, 184),0 5px 0 rgb(179, 198, 179), 0 6px 0 rgb(174, 193, 174), 0 7px 0 rgb(169, 188, 169), 0 8px 0 rgb(164, 183, 164), 0 9px 0 rgb(159, 179, 159), 0 1px 5px rgba(0, 0, 0, 0.05), 0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15), 0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
	-o-box-transform: 0 1px 0 RGB(199, 218, 199), 0 2px 0 rgb(194, 213, 194), 0 3px 0 rgb(189, 208, 189), 0 4px 0 rgb(184, 203, 184),0 5px 0 rgb(179, 198, 179), 0 6px 0 rgb(174, 193, 174), 0 7px 0 rgb(169, 188, 169), 0 8px 0 rgb(164, 183, 164), 0 9px 0 rgb(159, 179, 159), 0 1px 5px rgba(0, 0, 0, 0.05), 0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15), 0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
  text-shadow: 0 1px 0 RGB(199, 218, 199), 0 2px 0 rgb(194, 213, 194), 0 3px 0 rgb(189, 208, 189), 0 4px 0 rgb(184, 203, 184),0 5px 0 rgb(179, 198, 179), 0 6px 0 rgb(174, 193, 174), 0 7px 0 rgb(169, 188, 169), 0 8px 0 rgb(164, 183, 164), 0 9px 0 rgb(159, 179, 159), 0 1px 5px rgba(0, 0, 0, 0.05), 0 5px 5px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.15), 0 15px 10px rgba(0, 0, 0, 0.2), 0 20px 15px rgba(0, 0, 0, 0.5);
  
	-moz-transform:translate(-51%, 51%);
	-ms-transform:translate(-51%, 51%);
	-webkit-transform:translate(-51%, 51%);
	-o-box-transform:translate(-51%, 51%);
  transform: translate(-51%, 51%);
  -moz-transition: all 0.3s ease-in-out;
	-ms-transition: all 0.3s ease-in-out;
	-webkit-transition: all 0.3s ease-in-out;
	-o-transition: all 0.3s ease-in-out;
  transition: all 0.3s ease-in-out;
}
</style>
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
                                    <div class="tab-pane fade show active" id="general_settings" role="tabpanel">
                                        {!!  Form::open(['route' => 'update-settings', 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'update-settings']) !!}
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="settings_language">{{ __('default_language') }}</label>
                                                <select class="form-control" name="default_language"
                                                        id="settings_language">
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
                                                <label for="timezone"
                                                       class="col-form-label">{{ __('timezone') }}</label>
                                                @php
                                                    $selected = settingHelper('timezone');
                                                    $placeholder = 'Select a timezone';
                                                    $formAttributes = array('class' => 'form-control', 'name' => 'timezone');
                                                    $optionAttributes = array('customValue' => 'true');
                                                @endphp
                                                {!! Timezone::selectForm($selected, $placeholder, $formAttributes, $optionAttributes) !!}
                                            </div>
                                        </div>

                                        @php($array = topHeader())
                                        <div class="col-sm-12">
                                            <label for="topbar" id="capital">Topbar background color:</label>
                                            <div id="gradient" class="d-flex flex-column box" style="background-image: linear-gradient(to right,{{$array['color1']}},{{$array['color2']}},{{$array['color3']}});">
                                                <div id="page-content">
                                                  <div class="container text-center">
                                                    <div class="row justify-content-center">
                                                      <div class="col-md-7">
                                                        <div class="font2"> 
                                                        <input class="color1" id="cl1" type="color" name="color1" value="{{$array['color1'] ?? '#131313'}}" />
                                                        <input class="color2" id="cl2" type="color" name="color2" value="{{$array['color2'] ?? '#131313'}}" />
                                                        <input class="color3" id="cl3" type="color" name="color3" value="{{$array['color3'] ?? '#2c2c2c'}}" />
                                                    </div>
                                                    </div>
                                                  </div>
                                                </div>
                                             </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="logo" class="upload-file-btn btn btn-primary"><i
                                                        class="fa fa-folder input-file"
                                                        aria-hidden="true"></i> {{ __('add_logo')}}</label>
                                                <input id="logo" name="logo" onChange="swapImage(this)" data-index="0"
                                                       type="file" class="form-control d-none" accept="image/*">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group text-center">
                                                @if(settingHelper('logo') != Null)
                                                    <img src="{{ static_asset(settingHelper('logo')) }}" data-index="0"
                                                         height="64" width="auto" alt="img">
                                                @else
                                                    <img src="{{static_asset('default-image/default-100x100.png') }}" height="64"
                                                         width="auto" data-index="0" alt="user" class="img-responsive ">
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="favicon" class="upload-file-btn btn btn-primary"><i
                                                        class="fa fa-folder input-file"
                                                        aria-hidden="true"></i> {{ __('add_favicon')}}</label>

                                                <input id="favicon" name="favicon" onChange="swapImage(this)"
                                                       data-index="1" type="file" class="form-control d-none"
                                                       accept="image/*">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group text-center">
                                                @if(settingHelper('favicon') != Null)
                                                    <img src="{{ static_asset(settingHelper('favicon')) }}" data-index="1"
                                                         height="64" width="auto" alt="img">
                                                @else
                                                    <img src="{{static_asset('default-image/default-100x100.png') }}" height="64"
                                                         width="auto" data-index="1" alt="user" class="img-responsive ">
                                                @endif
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
<script>

var css = document.querySelector("h3");

var color1 = document.querySelector(".color1");
var color2 = document.querySelector(".color2");
var color3 = document.querySelector(".color3");
var body = document.getElementById("gradient");
var initColor1 = "#131313";
var initColor2 = "#2c2c2c";
var initColor3 = "#131313";
var initBody = "linear-gradient(to right, " + initColor1 + "," + initColor3 + "," + initColor2 +")";

function setGradient(){
    body.style.background = 
    "linear-gradient(to right, "
    + color1.value
    + ","
    + color2.value
    + ","
    + color3.value
    + ")";
    // css.textContent = body.style.background + ".";
    document.getElementById("cl1").setAttribute('value', color1.value);
    document.getElementById("cl2").setAttribute('value', color2.value);
    document.getElementById("cl3").setAttribute('value', color3.value);
}
color1.addEventListener("input", setGradient);
color2.addEventListener("input", setGradient);
color3.addEventListener("input", setGradient);

</script>
@endsection



@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">
@endsection



@section('content')

    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.UsersUpdate')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('users.update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(count($errors) > 0 )
                            <div class='alert alert-danger'>
                                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                                <ol>
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="nameAr">{{trans('panel.nameArabic')}}</label>
                                            <input type="text" class="form-control" id="nameAr" name="name" value="{{$data->name}}" aria-describedby="nameHelp"
                                                   placeholder="{{trans('panel.nameArabic')}}">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="email">{{trans('panel.email')}}</label>
                                            <input type="email" class="form-control" id="email" name="email"  value="{{$data->email}}" aria-describedby="nameHelp"
                                                   placeholder="{{trans('panel.email')}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="new-password">{{trans('panel.NewPassword')}}</label>
                                            <input type="password" class="form-control" id="new-password" name="new_password" value="" aria-describedby="nameHelp" placeholder="{{trans('panel.NewPassword')}}">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">

                                    {{--<div class="col">
                                        <div class="form-group">
                                            <label for="langs">{{trans('panel.arabic')}}</label>
                                            <select name="langs" id="langs" class="form-control">
                                                <option value="1" {{ in_array(1,explode(',',$data->langs)) ? 'selected' : '' }}>{{trans('panel.ar')}}</option>
                                                <option value="2" {{ in_array(2,explode(',',$data->langs)) ? 'selected' : '' }}>{{trans('panel.tr')}}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col">
                                        <div class="form-group">
                                            <label for="langs">{{trans('panel.turkish')}}</label>
                                            <select name="langs1" id="langs" class="form-control">
                                                <option value="1" {{ in_array(1,explode(',',$data->langs)) ? 'selected' : '' }}>{{trans('panel.ar')}}</option>
                                                <option value="2" {{ in_array(2,explode(',',$data->langs)) ? 'selected' : '' }}>{{trans('panel.tr')}}</option>
                                            </select>
                                        </div>
                                    </div>--}}


                                    <div class="col">
                                        <label>{{ trans('panel.language') }}</label>
                                        <div class="form-group">

                                            <input type="checkbox" {{ in_array('ar',explode(',',$data->langs)) ? 'checked' : '' }} class="ck" id="langs" name="langs[]" value="ar" aria-describedby="nameHelp" placeholder="{{trans('panel.arabic')}}">
                                            {{trans('panel.ar')}}
                                            <input type="checkbox" {{ in_array('tr',explode(',',$data->langs)) ? 'checked' : '' }} class="ck" id="langs" name="langs[]" value="tr" aria-describedby="nameHelp" placeholder="{{trans('panel.turkish')}}">
                                            {{trans('panel.tr')}}

                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <label>{{ trans('panel.areas') }}</label>
                                        <div class="form-group">
                                            <input {{ in_array(1,$loc) ? 'checked' : '' }} id="checkAll" type="checkbox" value="1" name="location"> الكل
                                            @foreach($locations as $location)
                                                <input @if(in_array(1,$loc))
                                                        {{ 'checked' }}
                                                       @else
                                                        @if(in_array($location->id,$loc))
                                                        {{ 'checked' }}
                                                       @endif
                                                       @endif
                                                       type="checkbox" class="" id="location_id" name="location_id[]" value="{{ $location->id }}" aria-describedby="nameHelp" placeholder="{{trans('panel.NewPassword')}}">
                                                @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                                    {{ $location->name_ar }}
                                                @else
                                                    {{ $location->name_tr }}
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

{{--                                <div class="row">--}}
{{--                                    <div class="col">--}}
{{--                                        <label>الدول المسموح تصفحها</label>--}}
{{--                                        <div class="form-group">--}}
{{--                                            @foreach($country as $co)--}}
{{--                                                <input {{ in_array(json_decode(auth()->user()->countries),$co) ? 'checked' : '' }} type="checkbox" class="" id="countries" name="countries[]" value="{{ $co->id }}" aria-describedby="nameHelp" placeholder="{{trans('panel.NewPassword')}}">--}}
{{--                                                {{ $co->name_ar }}--}}
{{--                                            @endforeach--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

                            </div>
                            <div class="col-md-4">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="role_id">{{trans('panel.SelectedRoles')}}</label>
                                        <select name="role_id" id="role_id" class="form-control">
                                            <option value="0" selected disabled>{{trans('panel.SelectedRoles')}}</option>
                                            @foreach($roles as $role)
                                                <option  {{ $data->role_id  == $role->id ? 'selected' : '' }} value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach


                                        </select>
                                    </div>
                                </div>
                                <div class="activation mt-5">
                                    <h4 class="mb-4">{{trans('panel.publishing')}}</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="{{trans('panel.send')}}"/>
                                    <a href="{{route('users.view')}}" class="btn btn-danger btn-block" >{{trans('panel.back')}}</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


@endsection


@section('js')
    <script src="{{ asset('global/vendor/dropify/dropify.min.js') }}"></script>
    <script src="{{ asset('global/js/Plugin/dropify.js') }}"></script>
    <script src="{{ asset('global/vendor/select2/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.dropify').dropify();
            $("#checkAll").click(function(){
                $('input:checkbox').not(this).prop('checked', this.checked);
            });
        });

    </script>
@endsection

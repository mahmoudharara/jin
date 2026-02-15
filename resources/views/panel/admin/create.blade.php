@extends('panel.layouts.index',['sub_title' => 'مستخدمي اللوحة','is_active'=>'admins'])
@section('main')
    @push('panel_css')
        <link href="{{asset('panel/css/prettyPhoto.css')}}" rel="stylesheet">
        <link href="{{asset('panel/css/jasny-bootstrap.min.css')}}" rel="stylesheet">
    @endpush
    <!--begin::Form-->
    @php
        $item = isset($item) ? $item: null;
    @endphp
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">

    {!! Form::open(['method'=>isset($item) ? 'PUT' : 'POST', 'url'=> url()->current() , 'to'=>url()->current(), 'class'=>'form-horizontal','id'=>'form']) !!}
    <div class="row">
        <div class="col-lg-8">
            <div class="kt-portlet m-portlet--tabs">
                <div class="kt-portlet__head">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            مستخدمي اللوحة
                        </h3>
                    </div>
                </div>
                <div class="tab-content">

                    <div class="tab-pane active show" id="m_tabs_6_1" role="tabpanel">
                        <div class="kt-portlet m-portlet--tab">
                            <div class="kt-portlet__body">
                                <div class="form-group m-form__group row">
                                    <label for="example-search-input" class="col-3 col-form-label">الإسم</label>
                                    <div class="col-9">
                                        <input class="form-control m-input" type="text" name="name"
                                               value="{{@$item->name}}" required>
                                    </div>
                                </div>
                                <div class="form-group m-form__group row">
                                    <label for="example-search-input" class="col-3 col-form-label">البريد الإلكتروني</label>
                                    <div class="col-9">
                                        <input class="form-control m-input" type="text" name="email"
                                               value="{{@$item->email}}" required>
                                    </div>
                                </div>

                                @php
                                    $roles = get_all_roles();
                                @endphp
                                <div class="form-group m-form__group row mb-25">
                                    <label for="exampleSelect1" class="col-3 col-form-label">مجموعة الصلاحيات</label>
                                    <div class="col-9">
                                        {{--<select class="form-control m-input" id="exampleSelect1">--}}
                                        <select id="role_id" class="form-control m-input" id="exampleSelect1" name="role_id" required
                                                data-placeholder="الرجاء اختيار مجموعة صلاحيات">
                                            <option value=""></option>
                                            @foreach($roles as $role)
                                                @if (isset($item))
                                                    <option {{$item->roles()->first()->id??0==$role->id?'selected':''}}  value="{{$role->id}}">{{$role->name}}</option>

                                                @else
                                                    <option  value="{{$role->id}}">{{$role->name}}</option>

                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group m-form__group row">
                                    <label for="example-search-input" class="col-3 col-form-label">كلمة المرور</label>
                                    <div class="col-9">
                                        <input class="form-control m-input" type="text" name="password"
                                            {{isset($item) ?'' : 'required'}}>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>


            </div>




        </div>
        <div class="col-lg-4">
            <div class="kt-portlet m-portlet--tab">
                <div class="kt-portlet__body">
                    <div class="m-portlet__head-title col-sm-12">
                        <button type="submit" id="m_login_signin_submit"
                                class="btn btn-success m-btn--wide col-sm-12">{{__('translate.save')}}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {!! Form::close() !!}
    <!--end::Form-->
    </div>
    @push('panel_js')
        <script src="{{asset('/panel/js/jasny-bootstrap.min.js')}}"></script>
        <script src="{{asset('/panel/js/jasny.js')}}"></script>
        <script src="{{asset('panel/js/post.js')}}"></script>

    @endpush
@stop

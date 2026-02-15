@extends('layouts.new_layout_admin',['sub_title' => 'مجموعة الصلاحيات','is_active'=>'roles'])
@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('global/vendor/dropify/dropify.css') }}">

    <style>
        .styled-checkbox {
            position: absolute;
            opacity: 0;
        }

        .styled-checkbox + label {
            position: relative;
            cursor: pointer;
            padding: 0;
        }

        .styled-checkbox + label:before {
            content: '';
            margin-right: 10px;
            display: inline-block;
            vertical-align: text-top;
            width: 20px;
            height: 20px;
            background: #bababa;
        }

        .styled-checkbox:hover + label:before {
            background: #fde07f;
        }

        .styled-checkbox:focus + label:before {
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.12);
        }

        .styled-checkbox:checked + label:before {
            background: #fdba13;
        }

        .styled-checkbox:disabled + label {
            color: #bababa;
            cursor: auto;
        }

        .styled-checkbox:disabled + label:before {
            box-shadow: none;
            background: #bababa;
        }

        .styled-checkbox:checked + label:after {
            content: '';
            position: absolute;
            left: 5px;
            top: 9px;
            background: #bababa;
            width: 2px;
            height: 2px;
            box-shadow: 2px 0 0 white, 4px 0 0 white, 4px -2px 0 white, 4px -4px 0 white, 4px -6px 0 white, 4px -8px 0 white;
            transform: rotate(45deg);
        }

        .unstyled {
            margin: 0;
            padding: 0;
            list-style-type: none;
            direction: ltr;
            display: inline-block

        }

        .unstyled li {
            margin: 20px 50px;
            /*display: flex*/
        }

        .centered {
            width: 300px;
            margin: auto;
        }

        .title {
            text-align: center;
            color: #4571ec;
            margin-left: -150px;

        }

    </style>
@endsection
@section('content')
    <!-- begin::Body -->
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1> {{ trans('panel.RoleGroup') }}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            @if(\Session::has('success'))
                <div class='alert alert-success'>
                    <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                    {{ Session::get('success')}}
                </div>
            @endif
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form class="add-form" action="{{route('roles.create.store')}}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="0">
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
                                            <label for="nameAr">{{ trans('panel.NameGroup') }}</label>
                                            <input type="text" class="form-control" id="nameAr" name="name"
                                                   value="" aria-describedby="nameHelp"
                                                   placeholder="{{ trans('panel.NameGroup') }}">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="deatialTR">{{ trans('panel.DescGroup') }}</label>
                                            <textarea dir="rtl" id="description" name="description"
                                                      class="cke form-control" rows="5">

                                            </textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
{{--                                    <h1 class="title">الصلاحيات </h1>--}}
                                    <div class="row">
                                        <div class="col-4">
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="main"
                                                           name="permissions[]"
                                                            type="checkbox"
                                                           value="main">
                                                    <label for="main">{{ trans('panel.HomePage') }}</label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="department_of_departments"
                                                           type="checkbox" name="permissions[]"
                                                           value="department_of_departments"  >
                                                    <label for="department_of_departments">{{ trans('panel.categoryManagement') }} </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="sub_departments_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="sub_departments_management"  >
                                                    <label for="sub_departments_management">{{ trans('panel.SubcategoryManagement') }}</label>
                                                </li>

                                                <li>
                                                    <input class="styled-checkbox" id="address_change_requests"
                                                           type="checkbox" name="permissions[]"
                                                           value="address_change_requests"  >
                                                    <label for="address_change_requests">{{ trans('panel.LocEdit') }} </label>
                                                </li>

                                                <li>
                                                    <input class="styled-checkbox" id="customer_message_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="customer_message_management"  >
                                                    <label for="customer_message_management">{{ trans('panel.CustomerMSG') }} </label>
                                                </li>

                                            </ul>
                                        </div>
                                        <div class="col-4">
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="orders_and_distribution"
                                                           type="checkbox" name="permissions[]"
                                                           value="orders_and_distribution">
                                                    <label for="orders_and_distribution">{{ trans('panel.Tawz3') }} </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="alerts_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="alerts_management"  >
                                                    <label for="alerts_management">{{ trans('panel.notificationManagement') }} </label>
                                                </li>

                                                <li>
                                                    <input class="styled-checkbox" id="sales_administration"
                                                           type="checkbox" name="permissions[]"
                                                           value="sales_administration"  >
                                                    <label for="sales_administration">{{ trans('panel.InvoiceManage') }} </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="promo_code_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="promo_code_management"  >
                                                    <label for="promo_code_management">{{ trans('panel.PromoManage') }}</label>
                                                </li>

{{--                                                <li>--}}
{{--                                                    <input class="styled-checkbox" id="close_the_application"--}}
{{--                                                           type="checkbox" name="permissions[]"--}}
{{--                                                           value="close_the_application"  >--}}
{{--                                                    <label for="close_the_application">اغلاق التطبيق </label>--}}
{{--                                                </li>--}}

                                            </ul>
                                        </div>
                                        <div class="col-4">
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="slider_management_offers"
                                                           type="checkbox" name="permissions[]"
                                                           value="slider_management_offers">
                                                    <label for="slider_management_offers">ادارة سلايدر العروض</label>
                                                </li>


                                                <li>
                                                    <input class="styled-checkbox" id="delivery_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="delivery_management"  >
                                                    <label for="delivery_management">ادارة الموصلين </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="slider_image_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="slider_image_management"  >
                                                    <label for="slider_image_management">ادارة صور السلايدر </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="delivery_time_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="delivery_time_management"  >
                                                    <label for="delivery_time_management">ادارة اوقات التوصيل </label>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">
                                            <h5 class="title"> الزبائن </h5>
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="custumer_show"
                                                           type="checkbox" name="permissions[]"
                                                           value="custumer_show">
                                                    <label for="custumer_show">عرض ومشاهدة </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="custumer_operation"
                                                           type="checkbox" name="permissions[]"
                                                           value="custumer_operation"  >
                                                    <label for="custumer_operation">العمليات (اضافة /.. )</label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="customer_send_message"
                                                           type="checkbox" name="permissions[]"
                                                           value="customer_send_message"  >
                                                    <label for="customer_send_message">ارسال رسائل </label>
                                                </li>

                                                <li>
                                                    <input class="styled-checkbox" id="customer_send_notification"
                                                           type="checkbox" name="permissions[]"
                                                           value="customer_send_notification"  >
                                                    <label for="customer_send_notification">ارسال اشعارات </label>
                                                </li>


                                            </ul>
                                        </div>
                                        <div class="col-4">
                                            <h5 class="title"> الاصناف المفعلة </h5>
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="items_show"
                                                           type="checkbox" name="permissions[]"
                                                           value="items_show">
                                                    <label for="items_show">عرض ومشاهدة </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="items_add_edit"
                                                           type="checkbox" name="permissions[]"
                                                           value="items_add_edit"    >
                                                    <label for="items_add_edit">اضافة وتعديل </label>
                                                </li>

                                                <li>
                                                    <input class="styled-checkbox" id="items_add_delete"
                                                           type="checkbox" name="permissions[]"
                                                           value="items_add_delete"  >
                                                    <label for="items_add_delete">حذف اصناف </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="items_active_edit"
                                                           type="checkbox" name="permissions[]"
                                                           value="items_active_edit"  >
                                                    <label for="items_active_edit">تقعيل والغاء تفعيل </label>
                                                </li>


                                            </ul>
                                        </div>
                                        <div class="col-4">
                                            <h5 class="title"> ادارة الطلبات اليومية </h5>
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="orders_daily_show"
                                                           type="checkbox" name="permissions[]"
                                                           value="orders_daily_show">
                                                    <label for="orders_daily_show">عرض ومشاهدة </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="orders_daily_stuatus"
                                                           type="checkbox" name="permissions[]"
                                                           value="orders_daily_stuatus"  >
                                                    <label for="orders_daily_stuatus">تغيير حالة الطلب</label>
                                                </li>

                                                <li>
                                                    <input class="styled-checkbox" id="orders_daily_print"
                                                           type="checkbox" name="permissions[]"
                                                           value="orders_daily_print"  >
                                                    <label for="orders_daily_print">الطباعة </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="orders_daily_edit"
                                                           type="checkbox" name="permissions[]"
                                                           value="orders_daily_edit"  >
                                                    <label for="orders_daily_edit">تعديل الطلب</label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="orders_daily_delete"
                                                           type="checkbox" name="permissions[]"
                                                           value="orders_daily_delete"  >
                                                    <label for="orders_daily_delete">حذف الطلب </label>
                                                </li>

                                            </ul>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">
                                            <h5 class="title"> ارشيف الطلبات </h5>
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="archives_orders_show"
                                                           type="checkbox" name="permissions[]"
                                                           value="archives_orders_show">
                                                    <label for="archives_orders_show">عرض ومشاهدة </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="archives_orders_edit"
                                                           type="checkbox" name="permissions[]"
                                                           value="archives_orders_edit"  >
                                                    <label for="archives_orders_edit">تعديل </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="archives_orders_delete"
                                                           type="checkbox" name="permissions[]"
                                                           value="archives_orders_delete"  >
                                                    <label for="archives_orders_delete">حذف </label>
                                                </li>


                                            </ul>
                                        </div>
                                        <div class="col-4">
                                            <h5 class="title"> ادارة المخازن </h5>
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="stores_show" name="permissions[]"
                                                           type="checkbox" value="stores_show">
                                                    <label for="stores_show">عرض ومشاهدة </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="stores_add_transaction" name="permissions[]"
                                                           type="checkbox" value="stores_add_transaction"  >
                                                    <label for="stores_add_transaction">اضافة حركات </label>
                                                </li>


                                            </ul>
                                        </div>

                                        <div class="col-4">
                                            <h5 class="title"> ادارة المناطق </h5>
                                            <ul class="unstyled centered">
                                                <li>
                                                    <input class="styled-checkbox" id="district_management"
                                                           type="checkbox" name="permissions[]"
                                                           value="district_management"  >
                                                    <label for="district_management">عرض ومشاهدة وتعديل </label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="district_management_delete" name="permissions[]"
                                                           type="checkbox" value="district_management_delete">
                                                    <label for="district_management_delete">حذف</label>
                                                </li>
                                                <li>
                                                    <input class="styled-checkbox" id="district_management_add" name="permissions[]"
                                                           type="checkbox" value="district_management_add"  >
                                                    <label for="district_management_add">اضافة   </label>
                                                </li>


                                            </ul>
                                        </div>

                                    </div>


                                </div>


                            </div>
                            <div class="col-md-4">
                                <div class="activation mt-5">
                                    <h4 class="mb-4">النشر</h4>
                                    <input type="submit" name="" class="btn btn-primary btn-block" value="نشر"/>
                                    <a href="{{route('home')}}" class="btn btn-danger btn-block">رجوع</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- end:: Body -->



@endsection

@section('js')
    {{--    <script src="{{asset('panel/js/post.js')}}"></script>--}}

    {{--    <script>--}}

    {{--        $(".checkAll").click(function () {--}}
    {{--            $(this).closest('.form-group').find('input:checkbox').not(this).prop('checked', this.checked);--}}
    {{--        });--}}
    {{--        $('#form').validate();--}}
    {{--    </script>--}}

@endsection

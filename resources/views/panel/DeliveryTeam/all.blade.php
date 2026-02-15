@extends('panel.layouts.index',['sub_title' => trans('panel.DeliveryManagement') ,'is_active'=>'DeliveryTeam'])
@push('panel_css')
@endpush
@section('main')


<div class="d-flex flex-row-reverse m-2">
<a href="#" class="btn btn-secondary btn-sm  ml-2 disabled"  >خريطة الموصلين</a>
<a href="#" class="btn btn-primary btn-sm ml-2 disabled"  >إضافة موصل جديد</a>


</div>
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.DeliveryManagement')
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body pb-0">
                <div class="kt-form kt-form--label-right    ">
                    <div class="row align-items-center">

                        <div class="col-lg-3">
                            <div class="row align-items-center">
                                <div class="col-md-8 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon kt-input-icon--left">
                                        <input type="text" class="form-control"
                                               placeholder="@lang('panel.search')"
                                               id="generalSearch">
                                        <span class="kt-input-icon__icon kt-input-icon__icon--left">
                                  <span><i class="la la-search"></i></span>
                                </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="row align-items-center">
                                <div class="col-md-5 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon">
                                        <div class="kt-form__control">
                                            <lable class="entry-box-content-title">@lang('panel.areas')</lable>
                                            <select class="form-control bootstrap-select" id="location"
                                                    title=@lang('panel.Select') >
                                                <option value=" ">الكل</option>
                                                @foreach($currant_locations as $currant_location )
                                                    <option
                                                        value="{{$currant_location->id}}">{{$currant_location->name_ar}}</option>
                                                @endforeach


                                            </select>
                                        </div>
                                    </div>
                                    </div>

                </div>

                    </div>

                </div>
            </div>
            <div class="kt-portlet__body kt-portlet__body--fit px-4">

                <!--begin: Datatable -->
                <div class="kt-datatable" id="ajax_data"></div>

                <!--end: Datatable -->
            </div>

        </div>

    </div>

    <!-- end:: Content -->



@stop
@push('panel_js')

    <script>
 $('#location').on('change', function () {
            tbl.search($(this).val(),'location_id');
        });
        

    </script>
    <script src="{{asset('panel\js\data_table.js')}}"></script>
    <script>
        window.data_url = '{{route('panel.delivery.all.data')}}';
        window.columns = [
{
            field: 'full_name',
                title: '{{trans("panel.name" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.full_name;

                },
            },
            {
            field: '',
                title: '{{trans("panel.areas" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.location ?  data.location.name_ar :'{{trans('panel.NotSelected')}}' ;
                    // return null ;

                },
            },



            {
                field: 'mobile',
                title: '{{trans("panel.mobile" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.mobile;
                }
            },
            {
                field: 'type',
                title: '{{trans("panel.type" )}}',
                // sortable: 'asc',
                width: 160,
                selector: false,
                textAlign: 'center',
                template: function (data) {


                     if(data.type == 1){
                            return `{{ trans('panel.all') }}`


                            }else if(data.type == 2){
                                return `{{ trans('panel.delivery') }}`
                            }else if(data.type == 3){
                                return `{{ trans('panel.maker') }}`
                            }

                }
            },

            {
                field: 'note',
                title: '{{trans("panel.CustomerNote" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {

                    if (data.note) {
                        return ` <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm"  title="` + data.note + `
">
                             <i class="flaticon-menu-1

"></i>
                    </a> `;

                    } else {

                        return `
                   <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm"   title="{{trans("panel.notFount" )}}">
                        <i class="flaticon-close

"style="color: red;"></i>
                    </a>
                  `;

                    }


                }
            },
            {
                field: 'Actions',
                title: '{{trans("panel.actions" )}}',
                sortable: false,
                width: 50,
                overflow: 'visible',
                textAlign: 'left',
                autoHide: false,
                template: function () {
                    return `

                    <a href="javascript:;" class="" title="Delete">
                        <i class="flaticon2-delete"></i>
                    </a>

                    `

                        ;
                },
            }


        ];

        window.rows = {
            afterTemplate: function (row, data, index) {

                if (data.read_at) {
                    $(row).addClass('readed');
                }
            }

        }








    </script>



@endpush

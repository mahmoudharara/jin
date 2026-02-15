@extends('panel.layouts.index',['sub_title' => trans('panel.promoCodeControl') ,'is_active'=>'Promo'])
@push('panel_css')
@endpush
@section('main')

                    




    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.promoCodeControl')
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
                                            <lable class="entry-box-content-title">@lang('panel.active')</lable>
                                            <select class="form-control bootstrap-select" id="Category_active"
                                                    title=@lang('panel.Select') >
                                              
                                                <option value=" ">@lang('panel.all')</option>
                                                <option value="0">@lang('panel.isUnActive') </option>
                                                <option value="1">@lang('panel.isActive') </option>

                                            </select>
                                        </div>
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
       
       $('#Category_active').on('change', function () {
            tbl.search($(this).val(),'Category_active');
        });
        
    </script>
    <script src="{{asset('panel\js\data_table.js')}}"></script>
    <script>
        window.data_url = '{{route('panel.promo.all.data')}}';
        window.columns = [
{
            field: 'codetext',
                title: '{{trans("panel.promoCodeDiscount" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.codetext;

                },
            },
            {
            field: 'discount',
                title: '{{trans("panel.amountDiscount" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.discount ;

                },
            },
            


            {
                field: 'type',
                title: '{{trans("panel.type" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if(data.type == 0){
                        return `%` ;
                    }else{
                        return  `{{ trans('panel.value') }}`
                    }
                }
            },
            {
                field: 'once',
                title: '{{trans("panel.used" )}}',
                // sortable: 'asc',
                width: 160,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                 
                    if(data.once == 0){
                        return  `{{ trans('panel.oneTime') }}`   
                    }
                    else{
                        return  `{{ trans('panel.manyTime') }}`   
                    }

                }
            },
            {
            field: '',
                title: '{{trans("panel.date" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.date_from + '-' + data.date_to ;

                },
            }, {
            field: 'usersNumber',
                title: '{{trans("panel.usersNumber" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return null ;

                },
            },
            {
            field: 'active',
                title: '{{trans("panel.active" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if(data.active==1){
                        return `<a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm"id="active"  title="` + data.active + `
">
                             <i class="fa fa-check-circle"
                             
"></i>
                    </a> `;
                    }else if(data.active==0){
                        return `<a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm" id="active" title="{{trans("panel.isUnActive" )}}"
">
                             <i class="fa fa-times-circle"
                             
"></i>
                    </a> `;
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
                    <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm" title="Edit details">
                        <i class="flaticon2-file"></i>
                    </a>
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

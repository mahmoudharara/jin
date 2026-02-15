@extends('panel.layouts.index',['sub_title' => trans('panel.messageMagment') ,'is_active'=>'Sms'])
@push('panel_css')
@endpush
@section('main')

                    




    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.messageMagment')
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
        window.data_url = '{{route('panel.contacts.all.data')}}';
        window.columns = [
{
            field: 'customer_data',
                title: '{{trans("panel.name" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.customer_data.first_name+ ' ' +data.customer_data.last_name;

                },
            },
            {
            field: 'mobile',
                title: '{{trans("panel.mobile" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.customer_data.mobile ;

                },
            },
            


            {
                field: 'title',
                title: '{{trans("panel.messageTitel" )}}',
                // sortable: 'asc',
                width: 140,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                   return data.title;
                }
            },
            {
                field: 'created_at',
                title: '{{trans("panel.messageTime" )}}',
                // sortable: 'asc',
                width: 80,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                 
                    return   data.created_at;
                }
            },
           
            {
                field: 'Actions',
                title: '{{trans("panel.actions" )}}',
                sortable: false,
                width: 100,
                overflow: 'visible',
                textAlign: 'left',
                autoHide: false,
                template: function () {
                    return `

                    <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm" title="Show details">
                        <i class="fa fa-eye"></i>
                    </a>
                    <a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm" title="massege">
                        <i class="flaticon2-envelope"></i>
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

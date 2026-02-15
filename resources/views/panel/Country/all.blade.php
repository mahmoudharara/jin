@extends('panel.layouts.index',['sub_title' => trans('panel.ViewAllCountries') ,'is_active'=>'Country'])
@push('panel_css')
@endpush
@section('main')





    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.ViewAllCountries')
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
        window.data_url = '{{route('panel.countries.all.data')}}';
        window.columns = [
{
            field: 'name_ar',
                title: '{{trans("panel.nameArabic" )}}',
                width: 100,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.name_ar;

                },
            },
            {
            field: 'name_tr',
                title: '{{trans("panel.nameTurkish" )}}',
                width: 100,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return data.name_tr;
                    // return null ;

                },
            },



            {
                field: 'intro_state',
                title: '{{trans("panel.Introduction" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.intro_state;
                }
            },
            {
                field: 'short_name',
                title: '{{trans("panel.CountryAbbreviation" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.short_name;
                }
            },
            {
                field: 's_currency',
                title: '{{trans("panel.TheBaseCurrency" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.s_currency;
                }
            },
            {
                field: 'p_currency',
                title: '{{trans("panel.SecondaryCurrency" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.p_currency;
                }
            },
            {
                field: ' apps',
                title: '{{trans("panel.Apps" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                 return data.apps ?  data.apps.name :'{{trans('panel.NotSelected')}}' ;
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

@extends('panel.layouts.index',['sub_title' => trans('panel.GroupManagement') ,'is_active'=>'group'])
@push('panel_css')

@endpush
@section('main')
    <div class="container-portlet mt-4">
        <div class="kt-content  kt-grid__item kt-grid__item--fluid pt-4" id="kt_content">
            <div class="kt-portlet kt-portlet--mobile">
                <div class="kt-portlet__head kt-portlet__head--lg">
                    <div class="kt-portlet__head-label">
                        <h3 class="kt-portlet__head-title">
                            @lang('panel.GroupManagement')
                        </h3>
                    </div>
                    <div class="pt-3">
                        <a href="{{route('panel.group.create')}}" class="btn btn-brand btn-elevate btn-icon-sm btn-sm">
                            <i class="la la-plus"></i>
                            إضافة جديد
                        </a>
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
    </div>

    <!-- end:: Content -->



@stop
@push('panel_js')

    <script src="{{asset('panel\js\data_table.js')}}"></script>
    <script>
        window.data_url = '{{route('panel.group.all.data')}}';
        window.columns = [
            {
                field: 'name',
                title: '{{trans("panel.GroupName" )}}',
                width: 80,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    let locale = '{{\Illuminate\Support\Facades\App::getLocale()}}';
                    return JSON.parse(data.name) && JSON.parse(data.name)[locale] ? JSON.parse(data.name)[locale] : '';

                },
            },


            {
                field: '',
                title: '{{trans("panel.discount" )}}',
                // sortable: 'asc',
                width: 110,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    return data.discount;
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
                template: function (data) {
                    let editURL = `{{url('admin/group/')}}/${data.id}/edit`;
                    return `
                    <a href="${editURL}" class="btn btn-sm btn-clean btn-icon btn-icon-sm" title="Edit details">
                        <i class="flaticon2-file"></i>
                    </a>`;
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

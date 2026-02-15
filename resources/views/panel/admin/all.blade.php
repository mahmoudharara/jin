@extends('panel.layouts.index',['sub_title' => 'مستخدمي اللوحة','is_active'=>'admins'])
@push('panel_css')
@endpush
@section('main')
 
 
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        مستخدمي اللوحة
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body pb-0">
                <div class="kt-form kt-form--label-right kt-margin-t-20 kt-margin-b-10">
                    <div class="row align-items-center">
                        <div class="col-lg-8 ">
                            <div class="row align-items-center">
                                <div class="col-md-5 kt-margin-b-20-tablet-and-mobile">
                                    <div class="kt-input-icon kt-input-icon--left">
                                        <input type="text" class="form-control" placeholder="بحث..."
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

                <div class="dropdown dropdown-inline">
                    <button type="button"
                            class="btn btn-hover-brand btn-elevate-hover btn-icon btn-sm btn-icon-md btn-circle"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="flaticon-more-1"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">

                        <a class="dropdown-item deletes" data-url="{{route('panel.admins.deleteAll')}}"><i class="la la-trash"></i> حذف </a>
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

    <script src="{{asset('panel\js\data_table.js')}}"></script>
    <script>
        window.data_url = '{{route('panel.admins.all.data')}}';
        window.columns = [
            {
                field: 'id',
                title: '',
                width: 10,
                sortable: false,
                // type: 'number',
                selector: {class: 'kt-checkbox--solid', name: 'rr'},
                textAlign: 'center',
            },
          {
                field: 'name',
                title: 'الإسم',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
            },
            {
                field: 'Actions',
                title: 'الإجراءات',
                sortable: false,
                width: 50,
                overflow: 'visible',
                autoHide: false,
                template: function (data) {
                    var path = '{{url('admin/admins/edit')}}' + '/' + data.id;
                    var pathDelete = '{{url('admin/admins')}}' + '/' + data.id;
                    return '\
                    \<input value=' + data.id + ' type="hidden" class="id">\
						<div class="dropdown">\
							<a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-md" data-toggle="dropdown">\
                                <i class="la la-cog"></i>\
                            </a>\
						  	<div class="dropdown-menu dropdown-menu-right">\
						  	\   \<input value=' + data.id + ' type="hidden" class="id_hidden">\
						    	<a class="dropdown-item" href=' + path + '><i class="la la-edit"></i> عرض </a>\
                  <a class="dropdown-item delete2"  href="" data-url="' + pathDelete + '"><i class="la la-trash"></i> حذف </a>\
						  	</div>\
						</div>\
					';
                },
            }
        ];



    </script>

@endpush
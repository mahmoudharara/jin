@extends('panel.layouts.index',['sub_title' => 'القطع','is_active'=>'pieces'])
@section('main')
    @push('panel_css')
    @endpush
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        القطع
                    </h3>

                </div>
                <a href="{{route('panel.pieces.create.index')}}" class="btn btn-brand btn-elevate btn-icon-sm">
                    <i class="la la-plus"></i>
                    إضافة جديد </a>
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
            </div>
            <div class="kt-portlet__body kt-portlet__body--fit px-4">

                <!--begin: Datatable -->
                <div class="kt-datatable" id="ajax_data"></div>

                <!--end: Datatable -->
            </div>

        </div>

    </div>

    <!-- end:: Content -->


    @push('panel_js')

        <script src="{{asset('panel\js\data_table.js')}}"></script>
        <script>
            window.data_url = '{{route('panel.pieces.all.data')}}';
            window.columns = [
                {
                    field: 'id',
                    title: '',
                    width: 10,
                    sortable: false,
                    // type: 'number',
                    selector: {class: 'kt-checkbox--solid', name: 'services'},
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
                    field: 'created_at',
                    title: 'تاريخ الإضافة',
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
                        var path = '{{url('admin/pieces/edit')}}' + '/' + data.id;
                        var pathDelete = '{{url('admin/pieces')}}' + '/' + data.id;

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


            $('.kt-portlet__body .dropdown-menu').on('click', '.deletes', function () {


                // var this_row = $(this).parents('tr');
                var checkedNames = [];
                $.each($("#ajax_data input[type='checkbox']:checked"), function () {
                    checkedNames.push($(this).parents('tr').find('.id').val());
                });
                checkedNames.splice(0, 1);
                if (checkedNames.length != 0) {
                    swal.fire({
                        title: 'هل أنت متأكد من حذف العنصر المحدد ؟ ',
                        type: 'warning',
                        showCancelButton: true,
                        cancelButtonText: 'الغاء',
                        confirmButtonText: 'تأكيد '
                    }).then(function (result) {
                        if (result.value) {
                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });
                            $.ajax({
                                url: "{{url('/')}}",
                                method: "get",
                                data: {checkedNames: checkedNames},
                                success: function (e) {
                                    if (e == 1) {

                                        swal.fire({
                                            title: 'تم الحذف بنجاح  ',
                                            type: 'success',
                                            showCancelButton: false,
                                            confirmButtonText: 'اغلاق ',
                                            dismiss: false
                                        }).then(function (result) {
                                            if (result.value) {
                                                location.reload();
                                            } else {
                                                location.reload();
                                            }
                                        });


                                    } else {
                                        swal.fire(
                                            'حدث خطا اثناء العملية',
                                        );
                                    }

                                }
                            });

                        }
                    });


                } else {
                    swal.fire({
                        title: 'الرجاء اختيار حقل على الاقل للحذف ',
                        type: 'error',
                        showCancelButton: false,
                        confirmButtonText: 'اغلاق ',
                        dismiss: false
                    }).then(function (result) {

                    });
                }

            });

        </script>

    @endpush

@stop

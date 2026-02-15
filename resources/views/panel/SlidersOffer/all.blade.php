@extends('panel.layouts.index',['sub_title' => trans('panel.showSliderImge') ,'is_active'=>'SlidersOffer'])
@push('panel_css')
@endpush
@section('main')

   
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.showSliderImge')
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
        $('.bootstrap-select').selectpicker();
        // $('#deliver_types').on('change', function () {
        //     tbl.search($(this).val(), 'deliver_types');
        // });
      
        $('#Category_active').on('change', function () {
            tbl.search($(this).val(),'Category_active');
        });
        

    </script>
    <script src="{{asset('panel\js\data_table.js')}}"></script>
    <script>
        window.data_url = '{{route('panel.slidersoffer.all.data')}}';
        window.columns = [
{
            field: 'image_ar',
                title: '{{trans("panel.imageArabic" )}}',
                width: 160,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return `
                    
<img src="{{env('Upload_URL')}}`+data.image_ar+`" alt=" " width="100">   `
  ;

                },
            },
            


            {
            field: 'imageTurkish',
                title: '{{trans("panel.imageTurkish" )}}',
                width: 160,
                sortable: false,
                // type: 'number',
                textAlign: 'center',
                template: function (data) {
                    return `
                    
<img src="{{env('Upload_URL')}}`+data.image_tr+`" alt=" " width="100">   `
  ;

                },
            },
            
            {
                field: 'type',
                title: '{{trans("panel.SliderType" )}}',
                // sortable: 'asc',
                width: 160,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if(data.type == 0){
                        return  `{{ trans('panel.SliderLink') }}`   
                    }
                    else if(data.type == 1){
                        return  `{{ trans('panel.SliderCategory') }}`   
                    }
                    else if(data.type == 2){
                        return  `{{ trans('panel.SliderItem') }}`   
                    }else{
                        return  `{{ trans('panel.NoInteractive') }}` 
                    }
                }
            },
            {
                field: 'active',
                title: '{{trans("panel.active" )}}',
                // sortable: 'asc',
                width: 100,
                selector: false,
                textAlign: 'center',
                template: function (data) {
                    if(data.is_active==1){
                        return `<a href="javascript:;" class="btn btn-sm btn-clean btn-icon btn-icon-sm"id="active"  title="` + data.active + `
">
                             <i class="fa fa-check-circle"
                             
"></i>
                    </a> `;
                    }else if(data.is_active==0){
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
                width: 90,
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
        




        $('#location').on('change', function () {
            var id = $(this).val()
            var path = '{{url('admin/orders/edit')}}' + '/' + id;
            $.ajax({
                type: 'put',
                url: path,
                data: {
                    'field': 'delivery_id',
                    'value': delivery_id,
                },
                success: function (data) {
                    if (data.status && data.item ) {
                        console.log(data.item)
                        $('#time').html(data.item).selectpicker('refresh');
                        $('.time-row').fadeOut(300).fadeIn(300).fadeOut(300).fadeIn(300);

                    }

                }
            });
            });
            $('#active').on('click', function () {
            var id = $(this).val()
            
            $.ajax({
                type: 'post',
                url: '{{route('panel.category.all.activation')}}',
                data: {
                    'field': 'active',
                    'value': active,
                },
                success: function (data) {
                    swal("Are you sure you want to do this?", {
  buttons: ["Oh noez!", "Aww yiss!"],
});

                }
            });
            });
           
    
           
            

    </script>



@endpush

@extends('panel.layouts.index',['sub_title' => trans('panel.StoreManagement') ,'is_active'=>'Stors'])
@push('panel_css')
    {{--    <link href="{{asset('panel/css/jstree.bundle.rtl.css')}}" rel="stylesheet" type="text/css" />--}}
{{--    <script src="https://cdn.jsdelivr.net/npm/jquery-sortablejs@latest/jquery-sortable.js"></script>--}}
    <style>

        .kt-notification .kt-notification__item:after {

            font-size: 1rem;

            transform: rotate(180deg);
        }
        .kt-notification  .active{
            transition: background-color 0.3s ease;
            text-decoration: none;
            background-color: #f7f8fa;
        }
        .kt-notification .kt-notification__item .kt-notification__item-details {

            margin: 0px 6px;
        }
        .kt-notification .kt-notification__item {
            cursor: move;
        }

        .kt-notification  .product-item:after{
            content: "";!important;

        }
        #category-name{
            color: #2786fb;
            font-size: 24px;
            margin: 0px 20px;
        }

    </style>
@endpush
@section('main')



    <div class="d-flex flex-row-reverse m-2">


    </div>
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">

                    <h3 class="kt-portlet__head-title">
                        @lang('panel.SortManagement')
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body pb-0">

            </div>
            <div class="kt-portlet__body kt-portlet__body--fit px-4">


                <div class="container-fluid row">

                    <div class="col-xl-4">

                        <!--begin:: Widgets/Notifications-->
                        <div class="kt-portlet kt-portlet--height-fluid">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        @lang('panel.Categorys')
                                    </h3>
                                </div>

                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="kt_widget6_tab1_content" aria-expanded="true">
                                        <div class="kt-notification sortable  categories" data-type="categories">
                                            @foreach($categories as $category)
                                            <span   class="kt-notification__item item-category" data-id="{{$category->id}}">
                                                <div class="kt-notification__item-icon">
{{--                                                     <img src="{{env('Upload_URL').$category->p_image}}" alt=" " width="50">--}}
                                                </div>
                                                <div class="kt-notification__item-details">
                                                    <div class="kt-notification__item-title">
                                                  {{$category->name_ar}}
                                                    </div>

                                                </div>
                                            </span>
@endforeach
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!--end:: Widgets/Notifications-->
                    </div>
                    <div class="col-xl-4">

                        <!--begin:: Widgets/Notifications-->
                        <div class="kt-portlet kt-portlet--height-fluid">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        @lang('panel.Subcategory')
                                    </h3>
                                </div>

                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="kt_widget6_tab1_content" aria-expanded="true">
                                        <div class="kt-notification sortable sub-category" data-type="sub_category">

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!--end:: Widgets/Notifications-->
                    </div>
                    <div class="col-xl-4">

                        <!--begin:: Widgets/Notifications-->
                        <div class="kt-portlet kt-portlet--height-fluid">
                            <div class="kt-portlet__head">
                                <div class="kt-portlet__head-label">
                                    <h3 class="kt-portlet__head-title">
                                        @lang('panel.products')
                                    </h3>
                                </div>

                            </div>
                            <div class="kt-portlet__body">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="kt_widget6_tab1_content" aria-expanded="true">
                                        <div class="kt-notification sortable products"  data-type="product">



                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!--end:: Widgets/Notifications-->
                    </div>

                </div>


                <!--end: Datatable -->
            </div>

        </div>

    </div>

    <!-- end:: Content -->



@stop
@push('panel_js')
    {{--    <script src="{{asset('panel/js/jstree.bundle.js')}}" type="text/javascript"></script>--}}
    {{--    <script src="{{asset('panel/js/treeview.js')}}" type="text/javascript"></script>--}}

    <!--begin::Page Vendors(used by this page) -->
    <script src="{{asset('panel/js/jquery-ui.bundle.js')}}" type="text/javascript"></script>

    {{--<!--end::Page Vendors -->--}}

    {{--<!--begin::Page Scripts(used by this page) -->--}}
    {{--<script src="{{asset('panel/js/draggable.js')}}" type="text/javascript"></script>--}}
    <script>
        $(function () {
            $(document).on("click",".item-category",function() {
                $(".item-category").removeClass("active");
                // $(".tab").addClass("active"); // instead of this do the below
           var _this =  $(this);
                $.ajax({
                    url:"{{ url('admin/sort/find')}}"+'/'+$(this).data('id'),
                    method:"GET",

                    success:function(data)
                    {

                        console.log(data)
                        $('.sub-category').html(data.item)
                        $('.products').html('')
                        _this.addClass("active");
                    }
                });

            });

            $(document).on("click",".item-sub_category",function() {
                $(".item-sub_category").removeClass("active");
                // $(".tab").addClass("active"); // instead of this do the below
                // var interest = $('.categories').find('li.active').data('interest');

                var _this =  $(this);
                $.ajax({
                    url:"{{ url('admin/sort/find/product')}}"+'/'+$(this).data('id'),
                    method:"GET",
                    data:{
                        category_id:$(".categories").find('.active').data('id'),

                    },
                    success:function(data)
                    {

                        console.log(data)
                        $('.products').html(data.item)
                        _this.addClass("active");
                    }
                });

            });

            var $sortableList = $(".sortable");


            var sortEventHandler = function (event, ui) {

                var listElements = $sortableList.children();
                var listValues = [];
                var counter = 1;
                var dataType ='';
                listElements.each(function (element, elm) {
                    dataType= $(this).parents('.sortable').data('type')

                    listValues.push({
                        new_order: counter++,
                        id: elm.dataset.id,
                        // original_order: elm.dataset.order

                    });
                });

                if (dataType == 'categories'){

                    $.ajax({
                        url:"{{ route('panel.sort.edit.category') }}",
                        method:"PUT",
                        data:{
                            items:listValues,

                        },
                        success:function(data)
                        {

                        }
                    });
                }else if (dataType == 'sub_category'){
                    $.ajax({
                        url:"{{ route('panel.sort.edit.subCategory') }}",
                        method:"PUT",
                        data:{
                            items:listValues,

                        },
                        success:function(data)
                        {

                        }
                    });
                }else{
                    $.ajax({
                        url:"{{ route('panel.sort.edit.product') }}",
                        method:"PUT",
                        data:{
                            items:listValues,
                            category_id:$(".categories").find('.active').data('id'),
                        sub_category_id:$(".sub-category").find('.active').data('id'),

                        },
                        success:function(product)
                        {

                        }
                    });
                }


                console.log(listValues);

            };

            $sortableList.sortable({
                stop: sortEventHandler,

            });


        });
    </script>
@endpush

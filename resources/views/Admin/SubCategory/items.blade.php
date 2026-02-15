@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.min.css">
    <style>
        .lable-fet {
            padding: 0 !important;
            border: none !important;
            background: none !important;
        }

        .lable-fet select {
            margin: 0;
            font-weight: normal;
            border-radius: 7px;
            padding: 3px 10px;
            border: 1px solid #8E98A7;
            font-size: 14px;
            height: 30px;
        }
    </style>
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.subManagement')}}/ @if(\Illuminate\Support\Facades\Session::get('applocale') == 'ar')
                                {{ $subCategory->name_ar }}
                            @else
                                {{ $subCategory->name_tr }}
                            @endif </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">

            <div class="tab-content" id="nav-tabContent">

                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable table1" cellspacing="10">
                            <thead>
                            <tr>

                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.itemName')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i></th>



                            </thead>
                            <tbody>
                            @foreach($items as $item)


                                    <tr  data-item_id="{{ $item->item_id }}" id="{{ $item->item_id }}">

                                        <td>
                                            <div class="media align-items-center">
                                                <figure>
                                                    <img  src="{{ $item->itemMarket ? env('Upload_URL').$item->itemMarket->image : '' }}"
                                                         alt="{{ $item->name_ar }}">
                                                </figure>
                                                <div class="media-body">
                                                    <h5 class="mt-0">{{ $item->itemMarket->name_ar ?? '' }}</h5>
                                                    <h5 class="mt-0">[{{ $item->itemMarket->unit_name_ar  ?? ''}}]</h5>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <a href="{{route('items.edit',$item->item_id)}}" class="text-warning"><i class="fa fa-edit fa-fw"></i></a>

                                        </td>

                                    </tr>


                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.29.0/dist/sweetalert2.all.min.js"></script>
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('global/vendor/select2/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            /*$('select').select2({
                placeholder: 'Select an option'
            });*/
            $('.dataTable').DataTable({
                "dom": '<"toolbar">fltip',
                "pageLength": 100,
                "order": [],
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "language": {

                    "decimal": "",
                    "emptyTable": "{{trans('panel.noDataToShow')}}",
                    "info": "{{trans('panel.show')}} _START_ {{trans('panel.to')}} _END_ {{trans('panel.from')}} _TOTAL_ {{trans('panel.element')}}",
                    "infoEmpty": "{{trans('panel.show')}} 0 {{trans('panel.to')}} 0 {{trans('panel.from')}} 0 {{trans('panel.element')}}",
                    "infoFiltered": "(filtered from _MAX_ total entries)",
                    "infoPostFix": "",
                    "thousands": ",",
                    "lengthMenu": "{{trans('panel.show')}} _MENU_ {{trans('panel.fromTheElements')}}",
                    "loadingRecords": "Loading...",
                    "processing": "Processing...",
                    "search": "{{trans('panel.search')}}:",
                    "zeroRecords": "{{trans('panel.noSimilarItems')}}",
                    "paginate": {
                        "first": "{{trans('panel.first')}}",
                        "last": "{{trans('panel.last')}}",
                        "next": "{{trans('panel.next')}}",
                        "previous": "{{trans('panel.previous')}}"
                    },
                    "aria": {
                        "sortAscending": ": activate to sort column ascending",
                        "sortDescending": ": activate to sort column descending"
                    }

                }
            });




            /***** Sorted table1 ************/
            $("table.table1 tbody").sortable({
                placeholder: "ui-state-highlight",
                update: function (event, ui) {
                    var page_id_array = new Array();
                    $('table.table1 tbody tr').each(function () {
                        page_id_array.push($(this).attr("id"));
                    });
                    //alert(page_id_array);
                    $.ajax({
                        url: "{{ route('sub.category.sorted.market') }}",
                        method: "POST",
                        dataType: 'JSON',
                        data: {
                            page_id_array: page_id_array,
                            category_id : "{{ $category_id }}",
                            sub_category_id : "{{ $subCategory->id }}",
                            /*category_id : 1*/

                        },
                        success: function (data) {
                            /*for (var i=0; i<data.length; i++){
                                $('table.table1 tbody tr').each(function (e) {
                                   var id = parseInt($(this).attr('id'));
                                   if(id == data[i].id){
                                       alert(id + ' '+data[i].ordered);
                                       $(this).find('.ordered_item').text(data[i].ordered);
                                   }
                                });
                            }*/
                        }
                    });
                }
            });



        });
    </script>


@endsection


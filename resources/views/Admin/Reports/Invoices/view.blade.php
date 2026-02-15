@extends('layouts.new_layout_admin')

@section('css')
    <style>
        .report-box{
            border: 1px solid #f7f7f7;
            border-radius: 10px;
            padding: 25px;
            margin: 10px;
            box-shadow: 1px 1px 5px #f4f4f4;
            background: #F6FEFF;
            font-weight: normal;
            font-size: 14px;
        }
    </style>
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">

@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.publicBuyTable')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>
        <div class="page-tabs">
            <form id="form_e" action="{{ route('reports.export.invoice') }}" method="POST" class="text-center">
                @csrf
                <input type="hidden" name="r_type" value="2">
                @if(isset($areas))
                @foreach($areas as $ar)
                    <input type="hidden" value="{{ $ar }}" name="areas[]">
                @endforeach
                @endif
                <div class="row">
                    <div class="col-md-4">
                        <div class="input-group">
                            <input name="orders_date" type="date" value="{{ $date }}" max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}"   class="form-control" placeholder="التاريخ"/></div>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input id="r_report1" type="submit" value="{{trans('panel.show')}}" class="btn btn-primary btn-me center-block mr-4" >
                        </div>
                    </div>
                </div>
            </form>

            <div class="tab-pane fade show active mt-5" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="table-responsive table-prod">
                    <p>{{trans('panel.TotalDelivery')}} : {{ number_format(floatval($orderTotal),2,'.','') }} </p>
                    <p>{{trans('panel.TotalDelivery')}} : {{ number_format(floatval($DeliveryTotal),2,'.','') }} </p>
                    <p>{{trans('panel.total')}} : {{ number_format(floatval($orderTotal + $DeliveryTotal),2,'.','') }} </p>
                    <a id="r_report"  href="{{ route('invoices.print',$date) }}" class="btn btn-primary print">{{trans('panel.print')}}</a>

                    <table class="table table-striped dataTable table1" cellspacing="10">
                        <thead>
                        <tr>
                            <th scope="col">
                                <div class="table-header">
                                    {{trans('panel.item')}}
                                </div>
                            </th>
                            <th scope="col">
                                <div class="table-header">
                                    {{trans('panel.unit')}}
                                </div>
                            </th>

                            <th scope="col">
                                <div class="table-header">
                                    {{trans('panel.totalQuantity')}}
                                </div>
                            </th>

                            <th scope="col">
                                <div class="table-header">
                                    {{trans('panel.salesValueDaily')}}
                                </div>
                            </th>

                        </tr>
                        </thead>
                        <tbody>
                        @if(empty($data))
                            <tr class="text-center"><td colspan="6">  {{trans('panel.noDataToShow')}}</td></tr>
                        @else
                            @foreach($data as $item)
                                @if($item->total_quantity != null)
                                    <tr id="{{ $item->id }}">

                                        <td>
                                            <div class="media align-items-center">
                                                <figure>
                                                    <img src="{{ env('Upload_URL').$item->item_image }}" alt="{{ $item->name_ar }}">
                                                </figure>
                                                <div class="media-body">
                                                    <h5 class="mt-0">{{ $item->name_ar }}</h5>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            {{ $item->u_name }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->total_quantity }}
                                        </td>
                                        <td class="text-center">
                                            {{ (/*$item->total_quantity * */$item->total_price) }}
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection

@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('new_assets/js/print.js') }}"></script>
    <script>
        $(document).ready( function () {
            $('#r_report').click(function (e) {
                e.preventDefault();
                $('input[name=r_type]').val(3);
                $('#form_e').submit();
                {{--var date = $('#r_date').val();--}}
                {{--window.location.href = '{{ env('SYSTEM_URL') }}'+'/invoices/view/'+date;--}}
            });


            $('#r_report1').click(function (e) {
                e.preventDefault();
                $('input[name=r_type]').val(2);
                $('#form_e').submit();
                {{--var date = $('#r_date').val();--}}
                {{--window.location.href = '{{ env('SYSTEM_URL') }}'+'/invoices/view/'+date;--}}
            });

            $('.print').printPage();


            $('.dataTable').DataTable({
                "pageLength": 100,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "language": {

                    "decimal":        "",
                    "emptyTable":     "{{trans('panel.noDataToShow')}}",
                    "info":           "{{trans('panel.show')}} _START_ {{trans('panel.to')}} _END_ {{trans('panel.from')}} _TOTAL_ {{trans('panel.element')}}",
                    "infoEmpty":      "{{trans('panel.show')}} 0 {{trans('panel.to')}} 0 {{trans('panel.from')}} 0 {{trans('panel.element')}}",
                    "infoFiltered":   "(filtered from _MAX_ total entries)",
                    "infoPostFix":    "",
                    "thousands":      ",",
                    "lengthMenu":     "{{trans('panel.show')}} _MENU_ {{trans('panel.fromTheElements')}}",
                    "loadingRecords": "Loading...",
                    "processing":     "Processing...",
                    "search":         "{{trans('panel.search')}}:",
                    "zeroRecords":    "{{trans('panel.noSimilarItems')}}",
                    "paginate": {
                        "first":      "{{trans('panel.first')}}",
                        "last":       "{{trans('panel.last')}}",
                        "next":       "{{trans('panel.next')}}",
                        "previous":   "{{trans('panel.previous')}}"
                    },
                    "aria": {
                        "sortAscending":  ": activate to sort column ascending",
                        "sortDescending": ": activate to sort column descending"
                    }

                }
            });
        });
    </script>
@endsection


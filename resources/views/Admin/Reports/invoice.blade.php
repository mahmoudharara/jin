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
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.orderAndDistribution')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>
        <div class="page-tabs">
            {{--            <a href="{{ route('reports.export.items') }}" target="_blank" class="btn btn-primary">--}}
            {{--                {{trans('panel.productsReport')}}--}}
            {{--            </a>--}}

            {{--            <a href="{{ route('reports.export.units') }}" target="_blank" class="btn btn-warning">--}}
            {{--                {{trans('panel.unitsReport')}}--}}
            {{--            </a>--}}

            {{--            <a href="{{ route('stors.export.pdf') }}" target="_blank" class="btn btn-success">--}}
            {{--                تقرير الاصناف القريبة من النفاذ--}}
            {{--            </a>--}}

            <br>
            <div class="row">
                <div class="col-md-6">
                    <div class="report-box">
                        <header class="page-title text-center">
                            <h1>   {{trans('panel.orderTable')}}</h1>
                            <br>
                        </header>
                        <form action="{{ route('reports.export.orders') }}" method="POST" class="text-center">
                            @csrf
                            <div class="input-group">
                                <input name="orders_date" type="date" max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}"   class="form-control" placeholder="التاريخ"/>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col">
                                    <label> {{trans('panel.areas')}}</label>
                                    <div class="input-group">
                                        @foreach($areas as $a)
                                            <input type="checkbox" name="areas[]" value="{{$a->id}}">
                                            {{ $a->name_ar }}                                            &nbsp;
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px">
                                <div class="col">
                                    <label>{{trans('panel.customerType')}}</label>
                                    <div class="input-group">
                                        <div class="radio" style="margin-left: 5px">
                                            <label><input type="radio" value="0" name="customerType" checked>{{trans('panel.all')}}</label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" value="1" name="customerType" >{{trans('panel.customerAr')}} </label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" value="2"  name="customerType">{{trans('panel.customerTr')}}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="submit" value="{{trans('panel.extract')}}" class="btn btn-primary btn-me center-block mt-3" >

                        </form>
                    </div>

                </div>

                <div class="col-md-6">
                    <div class="report-box">
                        <header class="page-title text-center">
                            <h1>{{trans('panel.singleOrderTable')}}</h1>
                            <br>
                        </header>
                        <form action="{{ route('reports.export.orders.items') }}" method="POST" class="text-center">
                            @csrf
                            <div class="input-group">
                                <input name="items_date" type="date"  max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}" class="form-control" placeholder="التاريخ"/>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col">
                                    <label>{{trans('panel.areas')}}</label>
                                    <div class="input-group">
                                        @foreach($areas as $a)
                                            <input type="checkbox" name="areas[]" value="{{$a->id}}">
                                            {{ $a->name_ar }}                                            &nbsp;
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px">
                                <div class="col">
                                    <label>{{trans('panel.customerType')}}</label>
                                    <div class="input-group">
                                        <div class="radio" style="margin-left: 5px">
                                            <label><input type="radio" value="0" name="customerType" checked>{{trans('panel.all')}}</label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" value="1" name="customerType" >{{trans('panel.customerAr')}}</label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" value="2"  name="customerType">{{trans('panel.customerTr')}}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="submit" value="{{trans('panel.extract')}}" class="btn btn-primary btn-me center-block mt-3" >

                        </form>
                    </div>

                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <div class="report-box">
                        <header class="page-title text-center">
                            <h1>{{trans('panel.publicBuyTable')}}</h1>
                            <br>
                        </header>
                        <form id="form_e" action="{{ route('reports.export.invoice') }}" method="POST" class="text-center">
                            @csrf
                            <div class="input-group">
                                <input id="r_date" name="orders_date" type="date" max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}" value="{{ date('Y-m-d') }}"   class="form-control" placeholder="التاريخ"/>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col">
                                    <label>{{trans('panel.areas')}}</label>
                                    <div class="input-group">
                                        @foreach($areas as $a)
                                            <input type="checkbox" name="areas[]" value="{{$a->id}}">
                                            {{ $a->name_ar }}                                            &nbsp;
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" value="1" name="r_type" >
                            <input type="submit" id="e_report" value="{{trans('panel.extract')}}" class="btn btn-primary btn-me mt-3" >
                            <input type="submit" id="r_report" value="{{trans('panel.showReport')}}" class="btn btn-warning btn-me  mt-3" >
                            {{--                            <a href="javascript:;" id="r_report" class="btn btn-warning btn-me  mt-3" >{{trans('panel.showReport')}}</a>--}}
                        </form>


                    </div>

                </div>

                <div class="col-md-6">
                    <div class="report-box">
                        <header class="page-title text-center">
                            <h1>{{trans('panel.customerAddressReport')}}</h1>
                            <br>
                        </header>
                        <form action="{{ route('reports.export.invoice.address') }}" method="POST" class="text-center">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <label>{{trans('panel.date')}}</label>
                                    <div class="input-group">

                                        <input name="orders_date" type="date"  max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}"
                                               class="form-control" placeholder="{{trans('panel.date')}}"/>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col">
                                    <label>{{trans('panel.areas')}}</label>
                                    <div class="input-group">
                                        @foreach($areas as $a)
                                            <input type="checkbox" name="areas[]" value="{{$a->id}}">
                                            {{ $a->name_ar }}                                            &nbsp;
                                        @endforeach
                                    </div>
                                </div>
                                {{--<div class="col">
                                    <label>وقت التوصيل</label>
                                    <div class="input-group">
                                        @foreach($time as $t)
                                            <input type="checkbox" name="time[]" value="{{$t->id}}">
                                            {{ date('H:i',strtotime($t->time_from)) .'-'.date('H:i',strtotime($t->time_to)) }}
                                            &nbsp;
                                        @endforeach
                                    </div>
                                </div>--}}
                            </div>
                            <div class="row" style="margin-top: 10px">
                                <div class="col">
                                    <label>{{trans('panel.customerType')}}</label>
                                    <div class="input-group">
                                        <div class="radio" style="margin-left: 5px">
                                            <label><input type="radio" value="0" name="customerType" checked>{{trans('panel.all')}}</label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" value="1" name="customerType" >{{trans('panel.customerAr')}} </label>
                                        </div>
                                        <div class="radio">
                                            <label><input type="radio" value="2"  name="customerType">{{trans('panel.customerTr')}}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="submit" value="{{trans('panel.extract')}}" class="btn btn-primary btn-me center-block mt-3" >

                        </form>
                    </div>

                </div>
            </div>

        </div>
    </section>
@endsection

@section('js')
    <script>
        $(document).ready(function () {

            ///route('invoices.view.search',date('y-m-d')) }}
            $('#r_report').click(function (e) {
                e.preventDefault();
                $('input[name=r_type]').val(2);
                $('#form_e').submit();
                {{--var date = $('#r_date').val();--}}
                {{--window.location.href = '{{ env('SYSTEM_URL') }}'+'/invoices/view/'+date;--}}
            });
            $('#e_report').click(function (e) {
                e.preventDefault();
                $('input[name=r_type]').val(1);
                $('#form_e').submit();
                {{--var date = $('#r_date').val();--}}
                {{--window.location.href = '{{ env('SYSTEM_URL') }}'+'/invoices/view/'+date;--}}
            });
        });
    </script>
@endsection


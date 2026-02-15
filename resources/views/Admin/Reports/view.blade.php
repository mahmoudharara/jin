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
                        <h1>{{trans('panel.theReports')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>
        <div class="page-tabs">
            {{--<a href="{{ route('reports.export.items') }}" target="_blank" class="btn btn-primary">
                تقرير المنتجات
            </a>

            <a href="{{ route('reports.export.units') }}" target="_blank" class="btn btn-warning">
                تقرير الوحدات
            </a>

            <br>
            <div class="row">
                <div class="col-md-6">
                <div class="report-box">
                <header class="page-title text-center">
                        <h1>جدول الطلبيات</h1>
                        <br>
                    </header>
                <form action="{{ route('reports.export.orders') }}" method="POST" class="text-center">
                        @csrf
                        <div class="input-group">
                            <input name="orders_date" type="date" max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}"   class="form-control" placeholder="التاريخ"/>
                        </div>
                        <input type="submit" value="استخراج" class="btn btn-primary btn-me center-block mt-3" >

                    </form>
                </div>
                    
                </div>
            
                <div class="col-md-6">
                <div class="report-box">
                <header class="page-title text-center">
                        <h1>جدول طلبات مفردة</h1>
                        <br>
                    </header>
                    <form action="{{ route('reports.export.orders.items') }}" method="POST" class="text-center">
                        @csrf
                        <div class="input-group">
                            <input name="items_date" type="date"  max="{{ date('Y-m-d',strtotime(\Carbon\Carbon::now()->addDay())) }}" class="form-control" placeholder="التاريخ"/>
                        </div>
                        <input type="submit" value="استخراج" class="btn btn-primary btn-me center-block mt-3" >

                    </form>
                    </div>
                    
                </div>
            </div>--}}

        </div>
    </section>
@endsection

@section('js')

@endsection


@extends('layouts.new_layout_admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('global/vendor/select2/select2.css') }}">
@endsection
@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="col-md-2">
                    @if(Auth::user()->id == 2)

                    <label>{{trans('panel.closeDay')}}</label>
                    <select class="form-control" name="close_day">
                        @foreach($days as $key=>$value)
                            <option {{ $config->close_day == $key ? 'selected' : '' }} value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                        {{--<option value="">الأحد</option>
                        <option value="">الاثنين</option>
                        <option value="">الثلاثاء</option>
                        <option value="">الأربعاء</option>
                        <option value="">الخميس</option>
                        <option value="">الجمعة</option>
                        <option value="">السبت</option>--}}
                    </select>
                        @endif
                </div>
                {{--<div class="col-md-4">
                   <a href="http://pazarcp.com/demo/public/all_images.zip" class="btn btn-primary">تحميل ملف الصور</a>
                </div>--}}
                @include('layouts.top_bar')
            </div>

        </div>
        @if (Auth::user()->can('main'))
        <div class="row">
{{--            @if( auth()->user()->role_id == 4 ||  auth()->user()->role_id == 5)--}}
            <div class="col-md-9">
                <div class="panel-me">
                    <div class="row">
                        <div class="col">
                            <h4 class="mb-3">{{trans('panel.orders_n')}}</h4>
                            <div class="lable-me clr-t">
                                <h5> TL {{ $orderTotal_n }} </h5>
                            </div>

                            <div class="lable-me me-clr">
                                <h5>{{ $orderCount_n }} {{trans('panel.orders_n')}} </h5>
                            </div>
                        </div>
                        <div class="col mr-3">
                            <h4 class="mb-3">{{trans('panel.orders_t')}}</h4>
                            <div class="lable-me clr-t">
                                <h5> TL {{ $orderTotal }} </h5>
                            </div>

                            <div class="lable-me me-clr">
                                <h5>{{ $orderCount }} {{trans('panel.orders_t')}} </h5>
                            </div>
                        </div>
{{--                        <div class="col mr-3">--}}
{{--                            <div class="lable-me">--}}
{{--                                {!! $chartjs->render() !!}--}}
{{--                                --}}{{--<canvas id="pieChart" height="200"></canvas>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="panel-me light-clr ml-3 panel-font">
                            <h4 class="mb-3">{{trans('panel.sales')}} - <span>{{trans('panel.days')}}</span></h4>
                            {!! $chartjs2->render() !!}
                            {{--<canvas id="barChart" style="width: 100% !important;"></canvas>--}}
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="panel-me light-clr2 mr-3 panel-font">
                            <h4 class="mb-3">{{trans('panel.sales')}} - <span>{{trans('panel.weeks')}}</span></h4>
                            {!! $chartjs3->render() !!}
                            {{--<canvas id="barChart1" style=" width: 100% !important;"></canvas>--}}
                        </div>
                    </div>
                </div>

                {{--<div class="panel-me">
                    <div class="row">
                        <div class="col">
                            <h4 class="mb-3">روابط صفحات التواصل الاجتماعي</h4>
                            <form action="{{ route('app.update.social') }}" method="post">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-md-2 text-center">الفيس بوك</label>
                                    <input type="url" name="fb" value="{{ $config->fb }}" title="" class="col-md-10 form-control">
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 text-center">التويتر</label>
                                    <input type="url" name="tw" value="{{ $config->tw }}" title="" class="col-md-10 form-control">
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 text-center">إنستغرام </label>
                                    <input type="url" name="yt" value="{{ $config->yt }}" title="" class="col-md-10 form-control">
                                </div>

                                <div class="form-group row">
                                    <label class="col-md-10 text-center"></label>
                                    <button type="submit" class="col-md-2 btn btn-success form-control">حفظ</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>--}}
            </div>
{{--           @endif--}}
            <div class="col-md-3">
                <div class="mr-3 mr-0-me">
                    <div class="label-color">
                        <h2>{{ $customerCount }}</h2>
                        <p>{{trans('panel.usersNumber')}}</p>
                    </div>
{{--                    <div class="label-clr-3">--}}
{{--                        <h4>{{ $SMS }}</h4>--}}
{{--                        <p>{{trans('panel.remainingSmsMessages')}}</p>--}}
{{--                    </div>--}}
                    @if( auth()->user()->role_id == 4 ||  auth()->user()->role_id == 5)
                    <div class="label-clr-2">
                        <p>{{trans('panel.numberOfNewUsers')}}</p>
                        <div class="d-flex">
                            <h4>{{ $customerLastWeekCount }}</h4>
                            <p>{{trans('panel.last7Days')}}</p>
                        </div>
                        <div class="d-flex">
                            <h4>{{ $customerLastMonthCount }}</h4>
                            <p>{{trans('panel.last30Days')}}</p>
                        </div>
                    </div>
                    @endif

                    <div class="label-clr-3">
                        <h4>{{ $totalOrderMonth }}</h4>
                        <p>{{trans('panel.lastMonthRate')}}</p>
                    </div>

                    <div class="label-clr-3 yellow-clr">
                        <h4>{{ $totalOneOrderMonth }}</h4>
                        <p> {{trans('panel.lastDayRate')}}</p>
                    </div>

                    <div class="label-clr-3 rad">
                        <h4>{{ $OneOrder }}</h4>
                        <p>  {{trans('panel.dayRate')}} </p>
                    </div>
                </div>
            </div>
        </div>
            @endif
    </section>
@endsection
@section('js')
    <script src="{{ asset('global/vendor/select2/select2.full.min.js') }}"></script>
    <script>

        $(document).ready(function () {
            $('select').select2({
                placeholder: 'Select an option',
                 dir: "rtl"
            });

            $('select[name=close_day]').change(function () {
                var value = $(this).val();
                $.ajax({
                   url: '{{ route('app.update.close.day') }}',
                   type: 'POST',
                   data: { value : value},
                   success: function (data) {

                   }
                });
            });

        });

    </script>
@endsection

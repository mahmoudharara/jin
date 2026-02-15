@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('global/vendor/clockpicker/clockpicker.css') }}">

@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.showDelivedTime')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>
        @if(\Session::has('error'))
            <div class='alert alert-danger'>
                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                {{ Session::get('error')}}
            </div>
        @endif


        @if(count($errors) > 0 )
            <div class='alert alert-danger'>
                <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                <ol>
                    @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                    @endforeach
                </ol>
            </div>
        @endif
        <form class="add-form" action="{{route('timeWorkingDailyUpdate',$id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">

                <div class="col-2 " style="margin: auto">
                    <div class="form-group">
                        <label for="nameAr">{{trans('panel.fromTime')}}</label>
                        <input type="text" class="clockpicker form-control" id="nameAr" name="time_from"
                               value=" " aria-describedby="nameHelp" placeholder="{{trans('panel.fromTime')}}">
                    </div>
                </div>

                <div class="col-2 " style="margin: auto">
                    <div class="form-group ">
                        <label for="nameTr">{{trans('panel.toTime')}}</label>
                        <input type="text" class="clockpicker form-control" id="nameTr" name="time_to"
                               value=" " aria-describedby="nameHelp" placeholder="{{trans('panel.toTime')}}">
                    </div>
                </div>
                <div class="col-2 " style="margin: auto">
                    <div class="form-group ">
                        <label for="nameTr"> {{ trans('panel.amountIncrease') }}</label>
                        <input type="text" class="  form-control" id="nameTr" name="increment"
                               value="{{ old('increment') }}" aria-describedby="nameHelp" placeholder="{{ trans('panel.amountIncrease') }}">
                    </div>
                </div>
                <div class="col-2 " style="margin: auto">
                    <div class="form-group ">
                        <label for="nameTr"> </label>
                        <input type="submit" name="" class="btn btn-primary btn-block" value="{{ trans('panel.ResetTiming') }}"/>
                    </div>
                </div>


            </div>
        </form>
        <div class="page-tabs">
            {{--            <nav class="page-nav clearfix d-block">--}}
            {{--                <div class="btn-top mr-auto float-left" style="margin-bottom: 5px;">--}}
            {{--                    <a href="{{route('time_working.add')}}" class="btn btn-primary">{{trans('panel.addTime')}} </a>--}}
            {{--                </div>--}}
            {{--            </nav>--}}
            <div class="tab-content" id="nav-tabContent">
                @if(\Session::has('success'))
                    <div class='alert alert-success'>
                        <button data-dismiss='alert' class='close m' type='button'>&times;</button>
                        {{ Session::get('success')}}
                    </div>
                @endif
                <div class="error_msg">

                </div>
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <div class="table-responsive table-prod">
                        <table class="table table-striped dataTable s_table1" cellspacing="10">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.fromTime')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.toTime')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{ trans('panel.type') }}
                                    </div>
                                </th>

                                <th scope="col" class="text-center">
                                    <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16"/>
                                </th>

                            </tr>
                            </thead>
                            <tbody>

                            @if(empty($data))
                                <tr class="text-center">
                                    <td colspan="6">{{trans('panel.noDataToShow')}}</td>
                                </tr>
                            @else
                                @foreach($data as $item)
                                    <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                        <th scope="row">
                                            <input type="checkbox" name="time_working_box[]" id="units_box"
                                                   class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                        <td class="text-center">
                                            {{ $item->time_from }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->time_to }}
                                        </td>
                                        <td class="text-center" style="padding: 20px">


                                            <div class="input-group text-center ">
                                                <div class="radio" style="    margin-right: 14px;" >
                                                    <label><input type="radio" class="typeState" value="3" data-id="{{$item->id}}"  name="'type_'{{$item->id}}" {{$item->type == 3 ? 'checked': ''}} >{{ trans('panel.DayAndTom') }}</label>
                                                </div>
                                                <div class="radio" style="    margin-right: 14px;">
                                                    <label><input type="radio" class="typeState" value="2" data-id="{{$item->id}}" name="'type_'{{$item->id}}" {{$item->type == 2 ? 'checked': ''}} >{{ trans('panel.DayJust') }} </label>
                                                </div>
                                                <div class="radio" style="    margin-right: 14px;">
                                                    <label><input type="radio" class="typeState" value="1" data-id="{{$item->id}}" name="'type_'{{$item->id}}" {{$item->type == 1 ? 'checked': ''}} >{{ trans('panel.TomJust') }}</label>
                                                </div>
                                            </div>


                                        </td>


                                        <td class="text-center">
                                            <a href="javascript:;" class="status_msg active-confirm"
                                               data-message="{{$item->active}}" data-id="{{$item->id}}"
                                               data-placement="top" data-toggle="tooltip" title="{{trans('panel.activeAndUnActive')}}">
                                                <img
                                                    src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}"
                                                    alt="Stop" width="16"/>
                                            </a>
                                        </td>


                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('global/vendor/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
    <script type="text/javascript">
        $('.clockpicker').clockpicker({
            autoclose: true,
        });
    </script>
    <script>
        $(document).ready(function () {
            $('.dataTable').DataTable({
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
            {{--$("table.s_table1 tbody").sortable({--}}
            {{--    placeholder: "ui-state-highlight",--}}
            {{--    update: function (event, ui) {--}}
            {{--        var page_id_array = new Array();--}}
            {{--        $('table.s_table1 tbody tr').each(function () {--}}
            {{--            page_id_array.push($(this).attr("id"));--}}
            {{--        });--}}
            {{--        //alert(page_id_array);--}}
            {{--        $.ajax({--}}
            {{--            url: "{{ route('time_working.sorted') }}",--}}
            {{--            method: "POST",--}}
            {{--            dataType: 'JSON',--}}
            {{--            data: {--}}
            {{--                page_id_array: page_id_array,--}}

            {{--            },--}}
            {{--            success: function (data) {--}}

            {{--            }--}}
            {{--        });--}}
            {{--    }--}}
            {{--});--}}

        });
    </script>

    <script>

        $(document).ready(function () {
            var t;
            $(".dataTable").on("click", ".delete-confirm", function (e) {
                e.preventDefault();
                t = $(this);
                var message = $(this).data('message');
                $('#delModal .modal-header h3').html(message);
                $('#delModal .modal-body p').html("" + '{{trans('file.Confirm_Message')}}' + " <span style='color: red;'>" + message + "</span> " + '{{trans('file.Confirm_Message1')}}' + " ");
                $('#delModal').modal('show');
            });

            $('#btnYes1').click(function () {
                var id = $(t).data('id');
                $.ajax({
                    type: 'post',
                    url: '{{route('time_working.delete')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $(t).parent().parent().fadeOut('1000');
                        $('#delModal').modal('hide');
                    }
                });
            });


            /********** Activated or Deactavated ************/
            $(".dataTable").on("click", ".active-confirm", function (e) {
                e.preventDefault();
                t = $(this);
                var message;
                if ($(this).data('message') == 1) message = '{{trans('file.Deactivation')}}'; else message = '{{trans('file.Activation')}}';
                $('#myModal .modal-header h3').html(message);
                $('#myModal .modal-body p').html("" + '{{trans('file.Confirm_Message')}}' + " <span style='color: red;'>" + message + "</span> " + '{{trans('file.Confirm_Message1')}}' + " ");
                $('#myModal').modal('show');

            });
            $(".dataTable").on("click", ".typeState", function (e) {

             var type = this.value;
             var id = $(this).data('id');
             // alert(type);
                $.ajax({
                    type: 'post',
                    url: '{{route('time_working_Daily.updateType')}}',
                    data: {
                        'id': id,
                        'type': type
                    },
                    success: function (data) {
                        $(t).data('message', data);

                    }
                });

            });
            $('#active_btn').click(function () {

                var id = $(t).data('id');
                var status = $(t).data('message');

                $.ajax({
                    type: 'post',
                    url: '{{route('time_working_Daily.activation')}}',
                    data: {
                        'id': id,
                        'active': status
                    },
                    success: function (data) {
                        $(t).data('message', data);
                        if (data == 0) {
                            $(t).parent().parent().find('.res_status').removeClass('text-primary').addClass('text-danger').text('غير مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                        } else if (data == 1) {
                            $(t).parent().parent().find('.res_status').removeClass('text-danger').addClass('text-primary').text('مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop-fill.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                        }
                    }
                });
            });

        });

    </script>
@endsection



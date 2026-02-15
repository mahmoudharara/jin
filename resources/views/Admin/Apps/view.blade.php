@extends('layouts.new_layout_admin')

@section('css')
    <link href="//cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
@endsection

@section('content')
    <section class="main-content">
        <div class="top-bar">
            <div class="row">
                <div class="ml-auto">
                    <header class="page-title">
                        <h1>{{trans('panel.AppsManagement')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav">

                <div class="btn-top mr-auto mb-2">
                    <a href="{{route('apps.add')}}" class="btn btn-primary">{{trans('panel.NewApps')}}</a>

                </div>
            </nav>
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
                        <table class="table table-striped dataTable table1" cellspacing="10">
                            <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.nameArabic')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        الكود
                                    </div>
                                </th>
{{--                                <th scope="col">--}}
{{--                                    <div class="table-header">--}}
{{--                                        الدول--}}
{{--                                    </div>--}}
{{--                                </th>--}}
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center"><i class="text-primary fa fa-eye fa-fw"></i></th>
                                <th scope="col" class="text-center"><i class="text-warning fa fa-edit fa-fw"></i></th>
                                <th scope="col" class="text-center">
                                    <img src="{{ asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />
                                </th>
                                <th scope="col" class="text-danger text-center">
                                    <i class="fa fa-trash fa-fw"></i>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @if(empty($data))
                                <tr class="text-center"><td colspan="6"> {{trans('panel.noDataToShow')}}</td></tr>
                            @else
                                @foreach($data as $item)
                                    @if($item->id != 0)
                                        <tr data-item_id="{{ $item->id }}" id="{{ $item->id }}">
                                            <th scope="row">
                                                <input type="checkbox" name="category_box[]" id="category_box" class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                            <td >
                                                <div class="media align-items-center">
                                                    <figure>

                                                        <img src="{{ env('Upload_URL').$item->image }}" alt="{{ $item->name }}">
                                                    </figure>
                                                    <div class="media-body">
                                                        <h5 class="mt-0">{{ $item->name }}</h5>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $item->code }}
                                            </td>
{{--                                            <td>--}}
{{--                                                @foreach($item->countries as $c)--}}
{{--                                                    {{ $c->countries->name_ar.',' }}--}}
{{--                                                @endforeach--}}
{{--                                            </td>--}}

                                            <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                                <?php
                                                $active = trans('panel.isActive');
                                                $unactive = trans('panel.isUnActive');
                                                ?>
                                                {{ $item->active == 1 ? $active : $unactive }}
                                            </td>

                                            <td class="text-center">
                                                <a href="{{route('slider.apps.view',$item->id)}}" class="text-primary"><i class="fa fa-eye fa-fw"></i></a>

                                            </td>

                                            <td class="text-center">
                                                <a href="{{route('apps.edit',$item->id)}}" class="text-warning"><i class="fa fa-edit fa-fw"></i></a>

                                            </td>

                                            <td class="text-center">
                                                <a href="javascript:;" class="status_msg active-confirm" data-message="{{$item->active}}" data-id="{{$item->id}}" data-placement="top" data-toggle="tooltip" title="{{trans('file.activeAndUnActive')}}">
                                                    <img src="{{ $item->active == 1 ? asset('new_assets/images/stop-fill.png') : asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />
                                                </a>
                                            </td>


                                            <td class="text-center">
                                                <a href="javascript:;" class="text-danger delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i class="fa fa-trash fa-fw"></i></a>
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
        </div>
    </section>
@endsection


@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script>
        $(document).ready( function () {
            $('.dataTable').DataTable({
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

    <script>

        $(document).ready( function () {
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
                    url: '{{route('apps.delete')}}',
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
            $(".dataTable").on("click", ".active-confirm", function(e){
                e.preventDefault();
                t = $(this);
                var message;
                if( $(this).data('message') == 1) message = '{{trans('file.Deactivation')}}'; else message='{{trans('file.Activation')}}';
                $('#myModal .modal-header h3').html(message);
                $('#myModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+message+"</span> "+'{{trans('file.Confirm_Message1')}}'+" ");
                $('#myModal').modal('show');

            });
            $('#active_btn').click(function(){

                var id= $(t).data('id');
                var status = $(t).data('message');

                $.ajax({
                    type: 'post',
                    url: '{{route('apps.activation')}}',
                    data: {
                        'id': id,
                        'active': status
                    },
                    success: function (data) {
                        $(t).data('message',data);
                        if(data == 0) {
                            $(t).parent().parent().find('.res_status').removeClass('text-primary').addClass('text-danger').text('غير مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                        }else if(data == 1){
                            $(t).parent().parent().find('.res_status').removeClass('text-danger').addClass('text-primary').text('مفعل');
                            $(t).parent().parent().find('.status_msg').html('<img src="{{asset('new_assets/images/stop-fill.png') }}" alt="Stop" width="16" />');
                            $('#myModal').modal('hide');
                        }
                    }
                });
            });

            $( "table.table1 tbody" ).sortable({
                placeholder : "ui-state-highlight",
                update  : function(event, ui)
                {
                    var page_id_array = new Array();
                    $('table.table1 tbody tr').each(function(){
                        page_id_array.push($(this).attr("id"));
                    });
                    //alert(page_id_array);
                    $.ajax({
                        url:"{{ route('apps.sorted') }}",
                        method:"POST",
                        dataType: 'JSON',
                        data:{
                            page_id_array:page_id_array,
                        },
                        success:function(data)
                        {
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

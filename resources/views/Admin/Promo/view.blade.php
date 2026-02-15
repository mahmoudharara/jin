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
                        <h1>{{trans('panel.promoCodeControl')}}</h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav">

                <div class="btn-top mr-auto mb-2">
                    <a href="{{route('promo.add')}}" class="btn btn-primary">{{trans('panel.newPromo')}}</a>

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
                                        {{trans('panel.promoCodeDiscount')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.amountDiscount')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.type')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.used')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.date')}}
                                    </div>
                                </th>
                                <th scope="col">
                                    <div class="table-header">
                                        {{trans('panel.usersNumber')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.active')}}
                                    </div>
                                </th>

                                <th scope="col" class="text-center">
                                    <span class="text-warning"><i class="fa fa-edit fa-fw"></i></span>
                                </th>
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
                                <tr class="text-center"><td colspan="6">      {{trans('panel.noDataToShow')}}</td></tr>
                            @else
                                @foreach($data as $item)
                                    @if($item->id != 0)
                                        <tr id="{{ $item->id }}">
                                            <th scope="row">
                                                <input type="checkbox" name="promo_box[]" id="promo_box" class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                            <td class="text-center">
                                                {{ $item->codetext }}
                                            </td>
                                            <td class="text-center">
                                                {{ $item->discount }}
                                            </td>

                                            <td class="text-center">
                                                @if($item->type == 0)
                                                    {{ '%' }}
                                                @else
                                                    {{trans('panel.value')}}
                                                @endif


                                            </td>

                                            <td class="text-center">

                                                @if($item->once == 0)
                                                    {{trans('panel.oneTime')}}
                                                @else
                                                    {{trans('panel.manyTime')}}
                                                @endif


                                            </td>

                                            <td class="text-center">
                                                {{ $item->date_from .'-'. $item->date_to }}
                                            </td>

                                            <td class="text-center ">
                                                <a href="javascript:;" class="used_count" data-id="{{ $item->id }}">{{ $item->used_count }}</a>
                                            </td>

                                            <td class="text-center res_status {{ $item->active == 1 ? 'text-primary' : 'text-danger' }} ">
                                                {{ $item->active == 1 ? trans('panel.isActive'): trans('panel.isUnActive')}}
                                            </td>

                                            <td class="text-center">
                                                <a href="{{route('promo.edit',$item->id)}}" class="text-warning"><i class="fa fa-edit fa-fw"></i></a>

                                            </td>

                                            <td class="text-center">
                                                <a href="javascript:;" class="status_msg active-confirm" data-message="{{$item->active}}" data-id="{{$item->id}}" data-placement="top" data-toggle="tooltip" title="   {{trans('panel.activeAndUnActive')}}">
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

    <div class='modal fade modal-fade-in-scale-up' id='CountUsed' >
        <div class='modal-dialog modal-lg'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h3></h3>
                    <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                </div>
                <div class='modal-body'>
                    <table class="table table-borderd">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>  {{trans('panel.userName')}}</th>
                                <th> {{trans('panel.mobile')}}</th>
                                <th>{{trans('panel.dateUsed')}}</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div class='modal-footer'>
                    <button type="button"  class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">خروج</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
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
                    url: '{{route('promo.delete')}}',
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
                    url: '{{route('promo.activation')}}',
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


            $('.used_count').click(function () {

                var id = $(this).data('id');
                $.ajax({
                    type: 'post',
                    url: '{{route('promo.details')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $('#CountUsed .modal-header h3').html("مستخدمي الكود رقم "+id);
                        $('#CountUsed table tbody').html(data);
                        $('#CountUsed').modal('show');
                    }
                });
            });


        });

    </script>
@endsection



{{--
@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">عرض الميزات</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">الميزات</a></li>
            <li class="breadcrumb-item active">عرض الميزات</li>
        </ol>
        <div class="page-header-actions">
            <a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
               data-original-title="اضافة جديد" href="{{route('promo.add')}}">
                <i class="icon md-notifications-add" aria-hidden="true"></i>
            </a>
            <button type="button" data-type="1" class="activate_all_btn btn btn-sm btn-icon btn-success btn-round" data-toggle="tooltip"
                    data-original-title="تفعيل المحدد">
                <i class="icon md-notifications-active" aria-hidden="true"></i>
            </button>
            <button type="button" data-type="0"  class="deactivate_all_btn btn btn-sm btn-icon btn-warning btn-round" data-toggle="tooltip"
                    data-original-title="إلغاء تفعيل المحدد">
                <i class="icon md-notifications-off" aria-hidden="true"></i>
            </button>
            <button type="button" class="delete_all_btn btn btn-sm btn-icon btn-danger btn-round" data-toggle="tooltip"
                    data-original-title="حذف المحدد">
                <i class="icon md-delete" aria-hidden="true"></i>
            </button>
        </div>
    </div>






    <div class="page-content">
        @if(\Session::has('success'))
        <div class='alert alert-success'>
            <button data-dismiss='alert' class='close m' type='button'>&times;</button>
            {{ Session::get('success')}}
        </div>
    @endif
    <div class="error_msg">

    </div>
    <!-- Panel Table Tools -->
        <div class="panel">
            <header class="panel-heading">
                <h3 class="panel-title">عرض الميزات</h3>
            </header>

            <div class="panel-body">
                <table class="table table-hover dataTable table-striped table-bordered w-full" id="exampleTableTools">
                    <thead>
                    <tr>
                        <th>
                            <div class="checkbox-custom checkbox-primary">
                                <input type="checkbox" id="inputUnchecked" class="group-checkable" />
                                <label for="inputUnchecked"></label>
                            </div>
                        </th>
                        <th>الاسم بالعربية</th>
                        <th>الاسم بالتركية</th>
                        <th>الحالة</th>
                        <th class="text-center">التحكم</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if(empty($data))
                        <tr class="text-center"><td colspan="6">لا يوجد بيانات لعرضها</td></tr>
                    @else
                        @foreach ($data as $val)
                        <tr>
                            <td>
                                <div class="checkbox-custom checkbox-primary">
                                    <input type="checkbox" name="promo_box[]" id="promo_box" class="checkboxes" value="{{ $val->id }}" />
                                    <label for="promo_box"></label>
                                </div>
                            </td>
                            <td>{{ $val->name_ar }}</td>
                            <td>{{ $val->name_tr }}</td>
                            <td id='status_msg'>
                                @if($val->active == 1)
                                <span class="badge badge-success">مفعل</span>
                                @else
                                <span class="badge badge-danger">غير مفعل</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
                                   data-original-title="{{trans('file.Edit')}}" href="{{route('promo.edit',$val->id)}}">
                                    <i class="icon md-edit" aria-hidden="true"></i>
                                </a>
                                <button type="button"  class="btn btn-sm btn-icon @if($val->active == 1)  {{'btn-warning'}} @else {{'btn-success'}} @endif  btn-round active-confirm" data-message="{{$val->active}}" data-id="{{$val->id}}" data-toggle="tooltip"
                                        data-original-title="@if($val->active == 1)  {{ trans('file.Deactivation') }} @else {{ trans('file.Activation') }} @endif">
                                    <i class="icon md-notifications" aria-hidden="true"></i>
                                </button>

                                <button type="button" class="btn btn-sm btn-icon btn-danger btn-round delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$val->id}}" data-toggle="tooltip"
                                        data-original-title="{{trans('file.Delete')}}">
                                    <i class="icon md-delete" aria-hidden="true"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
        <!-- End Panel Table Tools -->

    </div>

@endsection


@section('js')
    <script>
        var t;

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
                url: '{{route('promo.activation')}}',
                data: {
                    'id': id,
                    'active': status
                },
                success: function (data) {
                    $(t).data('message',data);
                    if(data == 0) {
                        $(t).removeClass('btn-warning');
                        $(t).addClass('btn-success');
                        $(t).attr('data-original-title','{{trans('file.Activation')}}');
                        $(t).parent().parent().find('#status_msg').html('<span class="badge badge-danger">'+'{{trans('file.Deactivate')}}'+'</span>');
                        $('#myModal').modal('hide');
                    }else if(data == 1){
                        $(t).removeClass('btn-success');
                        $(t).addClass('btn-warning');
                        $(t).attr('data-original-title','{{trans('file.Deactivation')}}');
                        $(t).parent().parent().find('#status_msg').html('<span class="badge badge-success">'+'{{trans('file.Activate')}}'+'</span>');
                        $('#myModal').modal('hide');
                    }
                }
            });
        });


       $(".dataTable").on("click", ".delete-confirm",function(e){
            e.preventDefault();
            t=$(this);
            var message =$(this).data('message');
            $('#delModal .modal-header h3').html(message);
            $('#delModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+message+"</span> "+'{{trans('file.Confirm_Message1')}}'+" ");
            $('#delModal').modal('show');
        });

        $('#btnYes1').click(function(){
            var id= $(t).data('id');
            $.ajax({
                type: 'post',
                url: '{{route('promo.delete')}}',
                data: {
                    'id': id,
                },
                success: function (data) {
                    $(t).parent().parent().fadeOut('1000');
                    $('#delModal').modal('hide');
                }
            });
        });



        $('.activate_all_btn').on("click",function(e){
            t = $(this);
            var id = [];
            $('input[name="promo_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            if(id.length <= 0){
                var err_msg = "{{trans('file.noSelected_msg')}}";
               var msg = "<div class='alert alert-danger'>"+err_msg+"<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
               $('.error_msg').html(msg);
            }else{
                $('#ActivationAllModal .modal-header h3').html(""+'{{trans('file.Activation')}}'+"");
                $('#ActivationAllModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+'{{trans('file.Activation')}}'+"</span> "+'{{trans('file.Confirm_Selected')}}'+" ");
                $('#ActivationAllModal').modal('show');
            }
        });

        $('.deactivate_all_btn').on("click",function(e){
            t = $(this);
            var id = [];
            $('input[name="promo_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            if(id.length <= 0){
                var err_msg = "{{trans('file.noSelected_msg')}}";
                var msg = "<div class='alert alert-danger'>"+err_msg+"<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
                $('.error_msg').html(msg);
            }else{
                $('#ActivationAllModal .modal-header h3').html(""+'{{trans('file.Activation')}}'+"");
                $('#ActivationAllModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+'{{trans('file.Activation')}}'+"</span> "+'{{trans('file.Confirm_Selected')}}'+" ");
                $('#ActivationAllModal').modal('show');
            }
        });

        $('#btnActivationAll').click(function(){
            var id = [];
            $('input[name="promo_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            $.ajax({
                type: 'post',
                url: '{{route('promo.activation.all')}}',
                data: {
                    'ids': id,
                    'type' : t.data('type')
                },
                success: function (data) {
                    $('#ActivationAllModal').modal('hide');
                    location.reload();
                }
            });
        });



        $('.delete_all_btn').on("click",function(e){
            t = $(this);
            var id = [];
            $('input[name="promo_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            if(id.length <= 0){
                var err_msg = "{{trans('file.noSelected_msg')}}";
                var msg = "<div class='alert alert-danger'>"+err_msg+"<button data-dismiss='alert' class='close m' type='button'>&times;</button></div>";
                $('.error_msg').html(msg);
            }else{
                $('#delAllModal .modal-header h3').html(""+'{{trans('file.Delete')}}'+"");
                $('#delAllModal .modal-body p').html(""+'{{trans('file.Confirm_Message')}}'+" <span style='color: red;'>"+'{{trans('file.Delete')}}'+"</span> "+'{{trans('file.Confirm_Selected')}}'+" ");
                $('#delAllModal').modal('show');
            }
        });

        $('#btnDeleteAll').click(function(){
            var id = [];
            $('input[name="promo_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            $.ajax({
                type: 'post',
                url: '{{route('promo.delete.all')}}',
                data: {
                    'ids': id,
                },
                success: function (data) {
                    $('#delAllModal').modal('hide');
                    location.reload();
                }
            });
        });







    </script>
@endsection
--}}

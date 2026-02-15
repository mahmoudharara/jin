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
                        <h1>{{trans('panel.messageMagment')}} </h1>
                    </header>
                </div>
                @include('layouts.top_bar')
            </div>
        </div>

        <div class="page-tabs">
            <nav class="page-nav">
{{--
                <div class="btn-top mr-auto mb-2">
                    <a href="{{route('contacts.add')}}" class="btn btn-primary">وحدة جديدة</a>

                </div>--}}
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
                                        {{trans('panel.name')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.mobile')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.messageTitel')}}
                                    </div>
                                </th>
                                <th scope="col" class="text-center">
                                    <div class="table-header">
                                        {{trans('panel.messageTime')}}
                                    </div>
                                </th>

                                <th scope="col" class="text-primary text-center">
                                    <i class="fa fa-eye fa-fw"></i>
                                </th>
                                <th scope="col" class="text-warning text-center">
                                    <i class="fa fa-envelope  fa-fw"></i>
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
                                    <tr id="{{ $item->id }}">
                                        <th scope="row">
                                            <input type="checkbox" name="contacts_box[]" id="contacts_box" class="checkboxes" value="{{ $item->id }}" title="ch"/>
                                        <td class="text-center">
                                            <a href="{{ route('contacts.show.message',$item->customer_id) }}">
                                                {{ json_decode($item->customer_data)->first_name .' '.json_decode($item->customer_data)->last_name  }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <div >
                                                {{ json_decode($item->customer_data)->mobile }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div >
                                                {{$item->title }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div >
                                                {{$item->created_at }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <a href="javascript:;" class="text-primary details" data-body="{{ $item->body }}" data-placement="top" data-toggle="tooltip" title="تفاصيل الرسالة"><i class="fa fa-eye fa-fw"></i></a>
                                        </td>
                                        <td class="text-center">
                                            <a href="javascript:;" class="text-warning sms" data-customer_id="{{ $item->customer_id }}" data-phone="{{ json_decode($item->customer_data)->mobile }}" data-placement="top" data-toggle="tooltip" title="ارسال رسالة"><i class="fa fa-envelope fa-fw"></i></a>
                                        </td>
                                        <td class="text-center">
                                            <a href="javascript:;" data-placement="top" data-toggle="tooltip" title="حذف" class="text-danger delete-confirm" data-message='{{trans('file.Delete')}}' data-id="{{$item->id}}"><i class="fa fa-trash fa-fw"></i></a>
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

        <div class='modal fade modal-fade-in-scale-up' id='Details' >
            <div class='modal-dialog'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h3> {{trans('panel.smsDetaile')}}</h3>
                        <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    </div>
                    <div class='modal-body'>

                    </div>
                    <div class='modal-footer'>
                        <button type="button"  class="btn btn-danger waves-effect waves-classic" data-dismiss="modal">إلغاء</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>


        <div class='modal fade modal-fade-in-scale-up' id='SMS' >
            <div class='modal-dialog'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h3>   {{trans('panel.sendSms')}}</h3>
                        <a href='#' data-dismiss='modal' aria-hidden='true' class='close'>×</a>
                    </div>
                    <div class='modal-body'>
                        <input title="" type="hidden" name="phone" readonly />
                        <div class="col">
                            <div class="ajax_msg">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label for="sms_text">{{trans('panel.smsText')}}</label>
                                <textarea dir="rtl" id="sms_text" name="sms_text"  class="form-control" rows="5">{{ old('sms_text') }}</textarea>
                            </div>
                            <div id="sms-counter">
                                <span>{{trans('panel.language')}} : <span class="encoding"></span></span>
                                &nbsp;
                                <span>{{trans('panel.smsNumber')}}: <span class="messages"></span></span>
                                &nbsp;
                                <span>{{trans('panel.remainingCharacters')}}: <span class="remaining"></span></span>
                            </div>
                        </div>
                    </div>
                    <div class='modal-footer'>
                        <button type="button" id="SendSms" class="btn btn-success waves-effect waves-classic">{{trans('panel.send2')}}</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
    </section>
@endsection


@section('js')
    <script src="//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js" type="application/javascript"></script>
    <script src="{{ asset('new_assets/js/messageCount.js') }}"></script>
    <script>
        $('#sms_text').countSms('#sms-counter');
    </script>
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
                    url: '{{route('contacts.delete')}}',
                    data: {
                        'id': id,
                    },
                    success: function (data) {
                        $(t).parent().parent().fadeOut('1000');
                        $('#delModal').modal('hide');
                    }
                });
            });

            $(".dataTable").on("click", ".details",function () {
               var body = $(this).data('body');
               $('#Details .modal-body').html(body);
               $('#Details').modal('show');
            });


            $(".dataTable").on("click", ".sms",function () {
                $('input[name=phone]').val($(this).data('customer_id'));
                $('.ajax_msg').html("");
                $('#SMS').modal('show');
            });

            $('#SendSms').click(function () {
                var phone = $('input[name=phone]').val();
                var sms_text = $('textarea[name=sms_text]').val();
                if(sms_text == "" || phone == ""){
                    $('.ajax_msg').html("<div class='alert alert-danger'>\n" +
                        "<button data-dismiss='alert' class='close m' type='button'>&times;</button>\n" +
                        "{{trans('panel.PleaseEnterTheMessageText')}}" +
                        "                    </div>");
                }else {

                    $.ajax({
                        url: '{{ route('system.sms.post.ajax.send') }}',
                        type: 'POST',
                        data: {
                            sms_mobile: phone,
                            sms_text: sms_text,
                        },
                        success: function (data) {
                            $('input[name=phone]').val("");
                            $('textarea[name=sms_text]').val("");
                            $('.ajax_msg').html("<div class='alert alert-success'>\n" +
                                "                        <button data-dismiss='alert' class='close m' type='button'>&times;</button>\n" +
                                "{{trans('panel.TheMessageWasSentSuccessfully')}}" +
                                "                    </div>");
                            setTimeout(function () {
                                $('.ajax_msg').html("");
                                $('#SMS').modal('hide');
                            },2000);

                        }
                    });

                }



            });




        });

    </script>
@endsection

{{--
@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">عرض الوحدات</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">الوحدات</a></li>
            <li class="breadcrumb-item active">عرض الوحدات</li>
        </ol>
        <div class="page-header-actions">
            <a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
               data-original-title="اضافة جديد" href="{{route('contacts.add')}}">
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
                <h3 class="panel-title">عرض الوحدات</h3>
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
                                    <input type="checkbox" name="contacts_box[]" id="contacts_box" class="checkboxes" value="{{ $val->id }}" />
                                    <label for="contacts_box"></label>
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
                                   data-original-title="{{trans('file.Edit')}}" href="{{route('contacts.edit',$val->id)}}">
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
                url: '{{route('contacts.activation')}}',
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
                url: '{{route('contacts.delete')}}',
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
            $('input[name="contacts_box[]"]:checked').each(function(){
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
            $('input[name="contacts_box[]"]:checked').each(function(){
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
            $('input[name="contacts_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            $.ajax({
                type: 'post',
                url: '{{route('contacts.activation.all')}}',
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
            $('input[name="contacts_box[]"]:checked').each(function(){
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
            $('input[name="contacts_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            $.ajax({
                type: 'post',
                url: '{{route('contacts.delete.all')}}',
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

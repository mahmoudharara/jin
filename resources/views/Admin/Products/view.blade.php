@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{trans('panel.productsShow')}}</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">{{trans('panel.main')}}</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">{{trans('panel.products')}}</a></li>
            <li class="breadcrumb-item active">{{trans('panel.productsShow')}}</li>
        </ol>
        <div class="page-header-actions">
            <a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
               data-original-title="{{trans('panel.addNew')}}" href="{{route('products.add')}}">
                <i class="icon md-notifications-add" aria-hidden="true"></i>
            </a>
            <button type="button" data-type="1" class="activate_all_btn btn btn-sm btn-icon btn-success btn-round" data-toggle="tooltip"
                    data-original-title="{{trans('panel.activateSelected')}}">
                <i class="icon md-notifications-active" aria-hidden="true"></i>
            </button>
            <button type="button" data-type="0"  class="deactivate_all_btn btn btn-sm btn-icon btn-warning btn-round" data-toggle="tooltip"
                    data-original-title="{{trans('panel.deactivateSelected')}}">
                <i class="icon md-notifications-off" aria-hidden="true"></i>
            </button>
            <button type="button" class="delete_all_btn btn btn-sm btn-icon btn-danger btn-round" data-toggle="tooltip"
                    data-original-title="{{trans('panel.deleteSelected')}}">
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
                <h3 class="panel-title">{{trans('panel.productsShow')}}</h3>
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
                        <th>{{trans('panel.nameArabic')}}</th>
                        <th>{{trans('panel.nameTurkish')}}</th>
                        <th>{{trans('panel.state')}}</th>
                        <th class="text-center">{{trans('panel.control')}}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if(empty($data))
                        <tr class="text-center"><td colspan="6">{{trans('panel.noDataToShow')}}</td></tr>
                    @else
                        @foreach ($data as $val)
                        <tr>
                            <td>
                                <div class="checkbox-custom checkbox-primary">
                                    <input type="checkbox" name="products_box[]" id="products_box" class="checkboxes" value="{{ $val->id }}" />
                                    <label for="products_box"></label>
                                </div>
                            </td>
                            <td>{{ $val->name_ar }}</td>
                            <td>{{ $val->name_tr }}</td>
                            <td id='status_msg'>
                                @if($val->active == 1)
                                <span class="badge badge-success">{{trans('panel.isActive')}}</span>
                                @else
                                <span class="badge badge-danger">{{trans('panel.isUnActive')}}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-icon btn-primary btn-round" data-toggle="tooltip"
                                   data-original-title="{{trans('file.Edit')}}" href="{{route('products.edit',$val->id)}}">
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
                url: '{{route('products.activation')}}',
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
                url: '{{route('products.delete')}}',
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
            $('input[name="products_box[]"]:checked').each(function(){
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
            $('input[name="products_box[]"]:checked').each(function(){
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
            $('input[name="products_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            $.ajax({
                type: 'post',
                url: '{{route('products.activation.all')}}',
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
            $('input[name="products_box[]"]:checked').each(function(){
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
            $('input[name="products_box[]"]:checked').each(function(){
                id.push($(this).val());
            });
            $.ajax({
                type: 'post',
                url: '{{route('products.delete.all')}}',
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

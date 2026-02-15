@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{trans('panel.products')}}</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">{{trans('panel.main')}}</a></li>
            <li class="breadcrumb-item"><a href="javascript:void(0)">{{trans('panel.products')}}</a></li>
            <li class="breadcrumb-item active">{{trans('panel.editProducts')}}</li>
        </ol>
    </div>
    <div class="page-content">
        <form action="{{route('products.update',$data->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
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
            <div class="row">
                <div class="col-md-8">
                    <!-- Panel Form Elements -->
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">{{trans('panel.editProducts')}}</h3>
                        </div>
                        <div class="panel-body container-fluid">
                            <div class="row row-lg">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name_ar" class="example-title">{{trans('panel.nameArabic')}}</label>
                                        <input type="text" class="form-control round" id="name_ar" name="name_ar" value="{{$data->name_ar}}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name_tr" class="example-title">{{trans('panel.nameTurkish')}}</label>
                                        <input type="text" class="form-control round" id="name_tr" name="name_tr" value="{{$data->name_tr}}">
                                    </div>
                                </div>
                            </div>

                            <div class="row row-lg">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h4 class="example-title">{{trans('panel.category')}}</h4>
                                        <select class="form-control" data-plugin="select2"  name="category_id">
                                            <option value="0" selected  disabled>{{trans('panel.category')}} ...</option>
                                            @foreach($categories as $category)
                                                <option @if($category->id == $data->category_id) {{ 'selected' }} @endif value="{{ $category->id }}">{{$category->name_ar}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h4 class="example-title">{{trans('panel.item')}}</h4>
                                        <select class="form-control" data-plugin="select2"  name="item_id">
                                            <option value="0" selected  disabled>{{trans('panel.item')}} ...</option>
                                            @foreach($items as $item)
                                                <option @if($item->id == $data->item_id) {{ 'selected' }} @endif value="{{ $item->id }}">{{$item->name_ar}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row row-lg">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="price" class="example-title">{{trans('panel.price')}}</label>
                                        <input type="text" class="form-control round" id="price" name="price" value="{{ $data->price }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="discount_price" class="example-title">{{trans('panel.priceAfterDiscount')}}</label>
                                        <input type="text" class="form-control round" id="discount_price" name="discount_price" value="{{ $data->discount_price }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- End Panel Form Elements -->

                </div>
                <div class="col-md-4">

                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">{{trans('panel.active')}}</h3>
                        </div>
                        <div class="panel-body container-fluid">
                            <!-- Example Default -->
                            <!-- Example Basic -->
                            <div class="form-group">
                                <input data-plugin="switchery" data-color="#00897b" name="active"
                                    @if($data->active == 1) {{ "checked='checked'" }} @endif
                                       value="1" data-switchery="true" type="checkbox">
                            </div>
                            <!-- End Example Basic -->

                        </div>
                    </div>
                    <!-- Panel Input Groups -->
                    <div class="panel">
                        <div class="panel-heading">
                            <h3 class="panel-title">{{trans('panel.send')}}</h3>
                        </div>

                        <div class="panel-body container-fluid">
                            <!-- Example Default -->
                            <div class="mb-20">
                                <button type="submit" id="submit_products" name="submit_products" class="btn btn-block btn-primary">{{trans('panel.edit')}}</button>
                                <a href="{{route('products.view')}}" class="btn btn-block btn-danger">{{trans('panel.back')}}</a>
                            </div>
                        </div>
                        <!-- End Panel Input Groups -->
                    </div>
                </div>


            </div>
        </form>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('select[name=category_id]').change(function () {
                var category_id = $(this).val();
                $.ajax({
                    type: 'post',
                    url: '{{ route('products.getItem') }}',
                    data: {
                        'category_id': category_id
                    },
                    success: function (data) {
                        $('select[name=item_id]').html(data);
                    }
                });
            });
        });
    </script>


@endsection

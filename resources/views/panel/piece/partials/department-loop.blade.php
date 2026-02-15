{{--<label class="col-form-label col-lg-2 col-sm-12">الأقسام</label>--}}
{{--<div class="col-4">--}}

    {{--<select class="form-control kt-selectpicker" title="حدد القسم"--}}
            {{--name="department_id[]" required>--}}
        {{--<option value="1" {{isset($item)?@$item->department_id == 1 ?'selected':'':''}} {{isset($value)&&$value==1?'selected':''}}>--}}
            {{--الإطارات--}}
        {{--</option>--}}
        {{--<option value="2" {{isset($item)?@$item->department_id == 2 ?'selected':'':''}} {{isset($value)&&$value==2?'selected':''}}>--}}
            {{--العدسات اللاصقة--}}
        {{--</option>--}}
        {{--<option value="3" {{isset($item)?@$item->department_id == 3 ?'selected':'':''}} {{isset($value)&&$value==3?'selected':''}}>--}}
            {{--الإكسسوارات--}}
        {{--</option>--}}
        {{--<option value="4" {{isset($item)?@$item->department_id == 4 ?'selected':'':''}} {{isset($value)&&$value==4?'selected':''}}>--}}
            {{--النظارات الشمسية--}}
        {{--</option>--}}
    {{--</select>--}}
{{--</div>--}}



{{--<div class="col-4" hidden>--}}
    {{--<select class="form-control kt-selectpicker" title="حدد المجموعة"--}}
            {{--name="group_id[]">--}}

    {{--</select>--}}
{{--</div>--}}

{{--<input class="form-control" type="text" name="link[]"--}}
       {{--value="" hidden>--}}

{{--<div class="col-md-12" style="margin-top: 20px;">--}}
    {{--<div class="form-group row">--}}
        {{--<label class="col-form-label col-lg-2 col-sm-12">القسم الفرعي</label>--}}
        {{--<div class="col-lg-4 col-md-9 col-sm-12">--}}
            {{--<select class="form-control kt-selectpicker" title="القسم الفرعي" name="sub_category_id">--}}
                {{--@php--}}
                    {{--$categories = \App\SubCategory::query()->get();--}}
                {{--@endphp--}}
                {{--@foreach($categories as $category)--}}
                    {{--<option value="{{$category->id}}" {{isset($item->sub_category_id) && $item->sub_category_id == $category->id ?'selected':''}}>{{$category->name}}</option>--}}
                {{--@endforeach--}}

            {{--</select>--}}
        {{--</div>--}}

    {{--</div>--}}
{{--</div>--}}

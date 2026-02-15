<div class="form-group row">
    <label class="col-form-label col-3">المجموعة</label>
    <div class="col-9">
        <select class="form-control kt-selectpicker" title="حدد المجموعة"
                name="group_id[]" required>
            @foreach($items as $item2)
                <option value="{{$item2->id}}" {{isset($item)?@$item->group_id == $item2->id ?'selected':'':''}} {{isset($value)&&$value==$item2->id?'selected':''}}> {{$item2->name}}</option>
            @endforeach
        </select>
    </div>
</div>


<div class="col-4" hidden>
    <select class="form-control kt-selectpicker" title="حدد القسم"
            name="department_id[]" required>
    </select>
</div>

<input class="form-control" type="text" hidden name="link[]"
       value="" >
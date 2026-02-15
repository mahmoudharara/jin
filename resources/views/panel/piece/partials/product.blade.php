<div class="form-group row">
    <label for="example-text-input" class="col-3 col-form-label">طريقة العرض</label>
    <div class="col-9">
        <select class="form-control kt-selectpicker" title="طريقة العرض" name="display_as">
            <option value="2" {{isset($item)?@$item->display_as == 1 ?'selected':'':''}}>2</option>
            <option value="3" {{isset($item)?@$item->display_as == 1 ?'selected':'':''}}>3</option>
            <option value="4" {{isset($item)?@$item->display_as == 1 ?'selected':'':''}}>4</option>
        </select>
    </div>
</div>

<div class="form-group row">
    <label for="example-text-input" class="col-3 col-form-label">القسم التابع له</label>
    <div class="col-9">
        <select class="form-control kt-selectpicker" id="relatedSelect" title="القسم التابع له" name="related_to">
            <option value="1" {{isset($item)?@$item->related_to == 1 ?'selected':'':''}}>مجموعة</option>
            <option value="2" {{isset($item)?@$item->related_to == 1 ?'selected':'':''}}>قسم</option>
        </select>
    </div>
</div>

<div id="items">

</div>
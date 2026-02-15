<div class="form-group row">
    <label class="col-form-label col-3">طريقة العرض</label>
    <div class="col-9">
        <select class="form-control kt-selectpicker" required id="AdsDisplaySelect" title="طريقة العرض"
                name="display_as">
            <option value="1" {{$adsCount == 1 ?'selected':''}}>1</option>
            <option value="2" {{$adsCount == 2 ?'selected':''}}>2</option>
            <option value="3" {{$adsCount==3 ?'selected':''}}>3</option>
        </select>
    </div>
</div>

<hr>

@for($i=1;$i<=$adsCount;$i++)
    <div class="form-group row">
        <label for="example-text-input" class="col-3 col-form-label">صورة الإعلان</label>
        <div class="col-9">
            <input class="form-control" type="file" name="images[]"
                   value="" required>
        </div>

    </div>

    <div class="form-group row">
        <label class="col-form-label col-3">القسم التابع له</label>
        <div class="col-9">
            <select class="form-control kt-selectpicker" required data-item="{{$i}}" id="relatedAdsSelect"
                    title="القسم التابع له" name="related_to[]">
                <option value="1" {{isset($item)?@$item->related_to == 1 ?'selected':'':''}}>مجموعة</option>
                <option value="2" {{isset($item)?@$item->related_to == 2 ?'selected':'':''}}>قسم</option>
                <option value="3" {{isset($item)?@$item->related_to == 3 ?'selected':'':''}}>رابط خارجي</option>
            </select>
        </div>

    </div>


    <div id="items{{$i}}">

    </div>

    <hr>

@endfor
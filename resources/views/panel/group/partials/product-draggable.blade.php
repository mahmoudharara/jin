<div class="row" id="kt_sortable_portlets">
   @if (isset($products))
        @foreach($products as $product)
            <div class="col-lg-12 col-all">

                <!--begin::Portlet-->
                <div class="kt-portlet kt-portlet--mobile kt-portlet--sortable">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                {{@$product->name_ar??''}}
                            </h3>
                            <input hidden name="items[]" value="{{$product->id}}">
                        </div>
                        <div class="kt-portlet__head-toolbar">
                            <div class="kt-portlet__head-group">
                                <a href="#" class="btn btn-sm btn-icon btn-clean btn-icon-md deleteItem"><i class="la la-close"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!--end::Portlet-->

            </div>
        @endforeach
   @endif
</div>
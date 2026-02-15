<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="warning">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('show_order')}}</v-toolbar-title>
                <v-spacer></v-spacer>
                <v-toolbar-items v-if="order">
                    <v-btn dark text :loading="is_save_loading" @click="saveOrder">{{__trans('submit')}}</v-btn>
                </v-toolbar-items>
                <v-menu v-if="order" bottom right offset-y>
                    <template v-slot:activator="{ on }">
                        <v-btn dark icon v-on="on">
                            <v-icon>mdi-dots-vertical</v-icon>
                        </v-btn>
                    </template>
                    <v-list>
                        <v-list-item @click="() => {}">
                            <v-list-item-title>{{ __trans('test_print')}}</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="() => {}">
                            <v-list-item-title>{{ __trans('print')}}</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="() => {}">
                            <v-list-item-title>{{ __trans('PDF')}}</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>
            </v-toolbar>

            <div v-if="!loading && order">
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card card-custom">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-6 mb-2">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('order_details')}}</span>
                                </h3>
                                <div class="card-toolbar"></div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-2 row">
                                <!--begin::Info-->
                                <div class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('order_no')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg"> # {{ order.id}}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('customer_name')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.customer_name}}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('mobile')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.customer_mobile}}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('note')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.note}}</span>
                                    </div>
                                </div>


                                <div class="col-6 col-md-4" v-if="order.discount">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('discount')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.discount}}</span>
                                    </div>
                                </div>

                                <div class="col-6 col-md-4" v-if="order.promo">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('promo.name')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.promo}}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('total.before')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.total_before}}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans('total')}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.total}}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4">
                                <div class="mb-4 d-flex flex-column">
                                    <span class="text-dark font-weight-bold mb-4">{{__trans('order_time')}}</span>
                                    <span class="text-muted font-weight-bolder font-size-lg">{{ order.order_time}}</span>
                                </div>
                            </div>
<!--                                <div class="col-6 col-md-4">-->
<!--                                    <div class="mb-4 d-flex flex-column">-->
<!--                                        <span class="text-dark font-weight-bold mb-4">{{__trans('order_no')}}</span>-->
<!--                                        <span class="text-muted font-weight-bolder font-size-lg"> # {{ order.id}}</span>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-6 col-md-4">-->
<!--                                    <div class="mb-4 d-flex flex-column">-->
<!--                                        <span class="text-dark font-weight-bold mb-4">{{__trans('customer_name')}}</span>-->
<!--                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.customer_name}}</span>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="col-6 col-md-4">-->
<!--                                    <div class="mb-4 d-flex flex-column">-->
<!--                                        <span class="text-dark font-weight-bold mb-4">{{__trans('mobile')}}</span>-->
<!--                                        <span class="text-muted font-weight-bolder font-size-lg">{{ order.customer_mobile}}</span>-->
<!--                                    </div>-->
<!--                                </div>-->
                                <div class="col-6 col-md-4" v-for="(input ,index) in orderInputs">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">{{__trans(input.label)}}</span>
                                        <span class="text-muted font-weight-bolder font-size-lg">
                                        <component :key="`order-input-${index}`" :is="`${input.component}-field`"
                                                   :old-value="orderOldValue" :properties="input"/>
                                    </span>
                                    </div>
                                </div>
                                <div class="col-12 col-md-12">
                                    <Map ref="orderMap" :mapConfig="mapConfig"
                                         container-style="position: inherit !important;width: 100% !important;"
                                         height="300px"></Map>
                                    <!--<google-map id="map" ref="Map">-->
                                    <!--<google-map-marker-->
                                    <!--:key="index"-->
                                    <!--v-for="(infowindow, index) in infoWindowsList"-->
                                    <!--:position="infowindow.position"-->
                                    <!--@click="toggleInfoWindow(infowindow)"-->
                                    <!--&gt;</google-map-marker>-->
                                    <!--<google-map-infowindow-->
                                    <!--:position="infoWIndowContext.position"-->
                                    <!--:show.sync="showInfo"-->
                                    <!--:options="{maxWidth: 300}"-->
                                    <!--@info-window-clicked="infoClicked"-->
                                    <!--&gt;-->
                                    <!--<h4>{{infoWIndowContext.title}}</h4>-->
                                    <!--<p>{{infoWIndowContext.description}}</p>-->
                                    <!--</google-map-infowindow>-->
                                    <!--</google-map>-->
                                </div>


                                <!--end::Info-->
                            </div>

                            <!--end::Body-->
                        </div>

                    </div>
                    <div class="col-md-8">
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-6 mb-2">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('order_items')}}</span>
                                </h3>
                                <div class="card-toolbar">
                                    <v-dialog v-model="addItemDialog" scrollable max-width="500px">
                                        <template v-slot:activator="{ on }">
                                            <v-btn v-if="!isAddItemHidden" class="ma-2" v-on="on" tile outlined small color="success">
                                                <v-icon left>mdi-plus</v-icon>
                                                {{__trans('add_item')}}
                                            </v-btn>
                                        </template>
                                        <v-card>
                                            <v-card-title>{{__trans('add_item')}}</v-card-title>
                                            <v-divider></v-divider>
                                            <v-card-text style="height: 300px;">
                                                <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                                                    <c-form :hideButtons="true" :submit_loading="is_form_loading"
                                                            :valid="valid" :inputs="inputs"
                                                            inputsContainerClass="" @change="updateForm"
                                                            :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                                        <validation-watcher :valid="valid"
                                                                            @validationObserver="validationObserver"
                                                                            @onValidChanged="onValidChanged"/>
                                                    </c-form>
                                                </ValidationObserver>
                                            </v-card-text>
                                            <v-divider></v-divider>
                                            <v-card-actions>
                                                <v-btn color="blue darken-1" text @click="addItemDialog = false">
                                                    {{__trans('close')}}
                                                </v-btn>
                                                <v-btn :loading="is_form_loading" color="blue darken-1" text
                                                       @click="validate().then(formSubmit)">
                                                    {{__trans('submit')}}
                                                </v-btn>
                                            </v-card-actions>
                                        </v-card>

                                    </v-dialog>


                                </div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-2">
                                <div class="table-responsive items-container">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                        <!--begin::Item-->
                                        <tr v-for="(item , itemIndex) in order.items">
                                            <!--begin::Icon-->
                                            <td class="align-middle w-50px pl-0 pr-2 pb-6">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label"
                                                         :style="`background-image: url('${item.image_url}')`"></div>
                                                </div>
                                                <!--end::Symbol-->
                                            </td>
                                            <!--end::Icon-->
                                            <!--begin::Content-->
                                            <td class="align-middle pb-6">
                                                <div class="font-size-lg font-weight-bolder text-dark-75 mb-1">
                                                    {{item.item.locale_name}}
                                                </div>
                                                <!--<div class="font-weight-bold text-muted">{{item.price}}</div>-->
                                            </td>

                                            <td class="align-middle pb-6">
                                                <div class="font-size-lg font-weight-bolder text-dark-75 mb-1">
                                                    {{item.note}}
                                                </div>
                                                <!--<div class="font-weight-bold text-muted">{{item.price}}</div>-->
                                            </td>

                                            <td class="row font-weight-bold text-muted align-middle text-right pb-6">
                                                <span class="text-success font-size-h5 font-weight-bolder ml-1 mt-3"
                                                      style="min-width: 30px;">{{item.price}}</span>
                                                <span class="svg-icon mt-3">
            <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Navigation/Close.svg-->
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         xmlns:xlink="http://www.w3.org/1999/xlink"
                                                         width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none"
                                                           fill-rule="evenodd">
                                                            <g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)"
                                                               fill="#000000">
                                                                <rect x="0" y="7" width="16" height="2" rx="1"></rect>
                                                                <rect opacity="0.3"
                                                                      transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000)"
                                                                      x="0" y="7" width="16" height="2" rx="1"></rect>
                                                            </g>
                                                        </g>
                                                    </svg><!--end::Svg Icon-->
                                                </span>

                                                <span class="text-success font-size-h5 font-weight-bolder ml-1 mt-1">
                                                    <editable-input :item="item"

                                                                    :column="{route : 'order_item.quantity'}"
                                                                    width="80px !important" @success="onQuantityUpdated"
                                                                    slug="quantity"/>
                                                    <!--{{item.quantity}}-->
                                                </span>
                                            </td>
                                            <td class="text-right align-middle pb-6">
                                                <!--<div class="font-weight-bold text-muted mb-1">To Pay</div>-->
                                                <div class="font-size-lg font-weight-bolder text-dark-75">
                                                    {{item.total_price}}
                                                </div>
                                            </td>
                                            <td class="text-right align-middle pb-6">
                                                <!--<v-btn color="danger">-->
                                                <!--<v-icon small> fa fa-trash </v-icon>-->
                                                <!--</v-btn>-->
                                                <v-btn text icon color="danger" @click="deleteItem(item,itemIndex)">
                                                    <v-icon small> fa fa-trash</v-icon>
                                                </v-btn>
                                            </td>
                                            <!--end::Content-->
                                        </tr>
                                        <!--end::Item-->
                                        </tbody>
                                    </table>
                                </div>
                                <!--begin::Table-->
                                <!--end::Table-->
                            </div>
                            <!--end::Body-->
                        </div>
                    </div>
                </div>
            </div>

            <content-placeholders v-if="loading" :rounded="true">
                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card card-custom">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-6 mb-2">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3  items-loading-title">
                                        <content-placeholders-text :lines="1"/>
                                    </span>
                                </h3>
                                <div class="card-toolbar">
                                </div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-2 row">
                                <!--begin::Info-->
                                <div v-for="i in 9" class="col-6 col-md-4">
                                    <div class="mb-4 d-flex flex-column">
                                        <span class="text-dark font-weight-bold mb-4">
                                            <content-placeholders-text :lines="1"/>
                                        </span>
                                        <span class="text-muted font-weight-bolder font-size-lg">
                                            <content-placeholders-text :lines="1"/>
                                        </span>
                                    </div>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--end::Body-->
                        </div>

                    </div>
                    <div class="col-md-8">
                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-6 mb-2">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3 items-loading-title">
                                        <content-placeholders-text :lines="1"/>
                                    </span>
                                </h3>
                                <div class="card-toolbar">
                                </div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-2">
                                <div class="table-responsive items-container">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                        <!--begin::Item-->
                                        <tr v-for="item in 5">
                                            <!--begin::Icon-->
                                            <td class="align-middle w-50px pl-0 pr-2 pb-6 image-item-loading">
                                                <!--begin::Symbol-->
                                                <content-placeholders-img/>
                                                <!--end::Symbol-->
                                            </td>
                                            <!--end::Icon-->
                                            <!--begin::Content-->
                                            <td class="align-middle pb-6" style="min-width: 80px;">
                                                <div class="font-size-lg font-weight-bolder text-dark-75 mb-1">
                                                    <content-placeholders-text :lines="1"
                                                                               style="width: 100!important;"/>
                                                </div>
                                                <!--<div class="font-weight-bold text-muted">{{item.price}}</div>-->
                                            </td>
                                            <td class="font-weight-bold text-muted align-middle text-right pb-6"
                                                style="min-width: 60px;">
                                                <content-placeholders-text :lines="1"/>
                                            </td>
                                            <td class="text-right align-middle pb-6">
                                                <!--<div class="font-weight-bold text-muted mb-1">To Pay</div>-->
                                                <div class="font-size-lg font-weight-bolder text-dark-75">
                                                    <content-placeholders-text :lines="1"/>
                                                </div>
                                            </td>
                                            <td class="text-right align-middle pb-6 delete-item-loading">
                                                <content-placeholders-img/>
                                            </td>
                                            <!--end::Content-->
                                        </tr>
                                        <!--end::Item-->
                                        </tbody>
                                    </table>
                                </div>
                                <!--begin::Table-->
                                <!--end::Table-->
                            </div>
                            <!--end::Body-->
                        </div>
                    </div>
                    <!--                    <div class="col-md-4 loading-map">-->
                    <!--                        <content-placeholders-img/>-->
                    <!--                    </div>-->
                </div>
            </content-placeholders>

            <div v-if="!loading && !order" class="row justify-center">
                <div class="text-center ">
                    <img class="no-img-table order-no" src="/media/no-data.svg" alt="">
                    <p class="no-result"> {{ $t("order_not_found") }}</p>
                </div>
            </div>

        </v-card>
    </v-dialog>
</template>

<script>
    import {formBuilder} from '../../../../mixins'
    import {ASYNC_SEARCH} from "@riophae/vue-treeselect";
    import Map from "../../../../components/Map";

    export default {
        name: "ViewOrder",
        components: {Map},
        props: {
            show: {
                required: false,
                default: false
            },
            data: {
                required: false,
                default: null
            },
            isAddItemHidden: {
                required: false,
                default: false
            }
        },
        data() {
            return {
                order: null,
                is_save_loading: false,
                orderOldValue: {},
                mapConfig: {},
                orderInputs: [
                    {
                        label: 'address',
                        model: 'location_id',
                        option_name: 'name',
                        option_value: 'id',
                        component: 'tree',
                        multiple: false,
                        options: [],
                    },
                    {
                        label: 'order_date',
                        model: 'order_date',
                        component: 'date',
                    },
                    // {
                    //     label: 'delivery_time',
                    //     model: 'order_time_id',
                    //     option_name: 'time',
                    //     component: 'tree',
                    //     multiple: false,
                    //     options: [],
                    // },
                    {
                        label: 'delivery_price',
                        model: 'delivery_price',
                        component: 'input',
                    },
                ],
                inputs: [
                    {
                        component: 'tree',
                        model: 'item_id',
                        label: 'item.name',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        async: true,
                        endPoint: {route: 'item.index', params: {no_pagination: true}},
                        rules: {
                            required: true,
                        },
                    },
                    {
                        label: 'quantity',
                        model: 'quantity',
                        inputType: 'number',
                        component: 'input',
                    },
                    {
                        component: 'tree',
                        model: 'location_item_id',
                        label: 'location.name',
                        option_name: 'name_ar',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {
                            route: 'location.index', params: {no_pagination: true}
                        },
                        rules: {
                            required: true,
                        },
                    },
                    {
                        component: 'checkbox',
                        model: 'add_as_gift',
                        label: 'add_as_gift',
                        single: true,
                        labelColumns: 0,
                        value: 1,
                    }
                ],
                showInfo: false,
                dialog: false,
                addItemDialog: false,
                infoWIndowContext: {
                    position: {
                        lat: 44.2899,
                        lng:
                            11.8774
                    },
                    zoom: 4
                },
                infoWindowsList: [],
                loading: false
            }
        },
        mixins: [formBuilder],
        methods: {
            onQuantityUpdated(item, input) {
                this.__fetchOrder();
            },
            onSubmitSuccess(response) {
                let _this = this;
                _this.$set(_this,'oldValue',{
                    item_id : null ,
                    quantity : null ,
                    location_item_id : null ,
                    add_as_gift : null ,

                })
                this.__showToast('success', (response.data) ? response.data.message : '');
                this.addItemDialog = false;
                this.order.items.push(response.data.data);
            },
            toggleInfoWindow(context) {
                this.infoWIndowContext = context
                this.showInfo = true
            },
            infoClicked(context) {
                console.log(context)
            },
            __fetchOrder(order) {
                let _this = this;
                order = order || _this.data;
                _this.loading = true;
                _this.request(
                    _this.route('order.find', order.id),
                    {},
                    function ({data}) {
                        _this.order = data.data;
                        _this.orderOldValue = {
                            location_id: _this.order.location_id,
                            order_time_id: _this.order.order_time_id,
                            delivery_price: _this.order.delivery_price,
                            order_date: _this.order.order_date,
                        };
                        _this.$set(_this.orderInputs[0], 'options', _this.order.addresses);
                        _this.$set(_this.orderInputs[2], 'options', _this.order.times);
                        _this.$set(_this.infoWIndowContext, 'position', _this.order.position);
                        _this.mapConfig = [
                            _this.order.latitude,
                            _this.order.longitude,
                            {
                                zoom: 8
                            },
                            [
                                [
                                    _this.order.latitude, _this.order.longitude, {title: _this.order.delivery_address}
                                ]
                            ]

                        ];
                        // setTimeout(function () {
                        //     _this.$refs.orderMap.setPosition(_this.order.latitude, _this.order.longitude);
                        //     _this.$refs.orderMap.addMarker(_this.order.latitude, _this.order.longitude, {title: _this.order.delivery_address});
                        // }, 1000);
                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            deleteItem(item, index) {
                let _this = this;
                _this.__swal({
                    title: _this.__trans('sure_to_delete_single_item'),
                    text: _this.__trans('you_cannot_retrieve_item'),
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "danger",
                    confirmButtonText: _this.__trans('delete'),
                    cancelButtonText: _this.__trans('cancel'),
                }).then(result => {
                    if (result.value) {
                        _this.request(
                            _this.route(`order_item.delete`, item.id),
                            {},
                            function ({data}) {
                                _this.__successSwal(data.message);
                                _this.order.items.splice(index, 1);
                            },
                            function ({data}) {
                                _this.__showToast('error', data.message);
                            },
                        );
                    }
                });
            },
            saveOrder() {
                let _this = this;
                _this.is_save_loading = true;
                _this.request(
                    _this.route('order.update', _this.order.id),
                    _this.form,
                    function ({data}) {
                        _this.dialog = false;
                        _this.__showToast('success', data.message);
                    },
                    function ({data}) {
                        _this.__showToast('error', data.message);
                    },
                    function () {
                        _this.is_save_loading = false;
                    }
                )

            }
        },
        watch: {
            show: function (newVal) {
                this.dialog = newVal;
                if (newVal)
                    this.__fetchOrder();
            },
            order: function (newVal) {
                if (!newVal)
                    return;
                this.endPoint = this.route('order_item.store', newVal.id);
                this.$set(this, 'form', {order_id: newVal.id});
            },
            dialog: function (newVal) {
                if (!newVal)
                    this.$emit('close', newVal);
            }
        }
    }
    ;
</script>
<style>
    .loading-map .vue-content-placeholders-img {
        height: 90vh !important;
    }

    .image-item-loading .vue-content-placeholders-img {
        width: 50px;
        height: 50px;
    }

    .delete-item-loading .vue-content-placeholders-img {
        width: 24px;
        height: 24px;
        margin-right: 6px;
        margin-bottom: 10px;
    }

    .items-loading-title .vue-content-placeholders-text {
        width: 200px;
    }

    #map {
        height: 200px;
    }

    img.no-img-table.order-no {
        width: 50%;
        margin: 15% 10% 5% 10%;
    }
</style>

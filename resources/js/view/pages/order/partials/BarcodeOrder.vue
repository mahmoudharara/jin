<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="success">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('barcode_items')}}</v-toolbar-title>
                <v-spacer></v-spacer>
            </v-toolbar>

            <div v-if="!loading && order" class="row">
                <div class="col-md-4">
                    <div class="card card-custom">
                        <!--begin::Header-->
                        <div class="card-header border-0 pt-6 mb-2">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('order_details')}}</span>
                            </h3>
                            <div class="card-toolbar">
                            </div>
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
                                    <span
                                        class="text-muted font-weight-bolder font-size-lg">{{ order.customer_name}}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="mb-4 d-flex flex-column">
                                    <span class="text-dark font-weight-bold mb-4">{{__trans('mobile')}}</span>
                                    <span
                                        class="text-muted font-weight-bolder font-size-lg">{{ order.customer_mobile}}</span>
                                </div>
                            </div>
<!--                            <div class="col-6 col-md-4">-->
<!--                                <div class="mb-4 d-flex flex-column">-->
<!--                                    <span class="text-dark font-weight-bold mb-4">{{__trans('order_no')}}</span>-->
<!--                                    <span class="text-muted font-weight-bolder font-size-lg"> # {{ order.id}}</span>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="col-6 col-md-4">-->
<!--                                <div class="mb-4 d-flex flex-column">-->
<!--                                    <span class="text-dark font-weight-bold mb-4">{{__trans('customer_name')}}</span>-->
<!--                                    <span-->
<!--                                        class="text-muted font-weight-bolder font-size-lg">{{ order.customer_name}}</span>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="col-6 col-md-4">-->
<!--                                <div class="mb-4 d-flex flex-column">-->
<!--                                    <span class="text-dark font-weight-bold mb-4">{{__trans('mobile')}}</span>-->
<!--                                    <span-->
<!--                                        class="text-muted font-weight-bolder font-size-lg">{{ order.customer_mobile}}</span>-->
<!--                                </div>-->
<!--                            </div>-->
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
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-2">

                            <div class="barcode-input">
                                <v-text-field append-icon="fa fa-check"
                                              :label="__trans('enter_item_barcode')" v-model="barcode" single-line
                                              hide-details
                                              color="success"
                                              v-on:keyup.enter="checkData"
                                ></v-text-field>
                            </div>

                            <div class="table-responsive items-container">

                                <table class="table .table-hover">
                                    <thead>
                                    <tr class="item-tr">
                                        <th scope="col">#</th>
                                        <th scope="col">{{__trans('barcode')}}</th>
                                        <th scope="col">{{__trans('product')}}</th>
                                        <th scope="col">{{__trans('quantity')}}</th>
                                        <th scope="col">{{__trans('price')}}</th>
                                        <th scope="col">{{__trans('total_price')}}</th>
                                        <th>
                                            <i class="fa fa-check fa-fw"></i>
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(item ,index) in order.items">
                                        <th class="item-td" scope="row">{{index+1}}</th>
                                        <td class="item-td"> {{item.barcode}}</td>
                                        <td class="item-td">
                                            <div class="symbol symbol-50 symbol-light-success item-img">
                                                <div class="symbol-label"
                                                     :style="`background-image: url('${item.image_url}')`"></div>
                                            </div>
                                            <span class="span-td-item"> {{item.item.locale_name}}</span>
                                        </td>
                                        <td class="item-td"> {{item.quantity}}</td>
                                        <td class="item-td"> {{item.price}}</td>
                                        <td class="item-td"> {{item.total_price}}</td>
                                        <td class="item-td">
                                            <i v-if="item.checked" class="   flaticon2-check-mark">
                                            </i>
                                            <span v-else
                                                  class="label label-inline label-light-info font-weight-bold">
 {{item.is_checked}}
                                            </span>
                                        </td>
                                    </tr>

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
            <content-placeholders v-if="loading" :rounded="true">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-custom">
                            <!--begin::Header-->
                            <div class="card-header border-0 pt-6 mb-2">
                                <h3 class="card-title align-items-start flex-column">
                                    <span
                                        class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3  items-loading-title">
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
                                    <span
                                        class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3 items-loading-title">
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
                </div>
            </content-placeholders>
        </v-card>
    </v-dialog>
</template>

<script>

    export default {
        name: "BarcodeOrder",
        props: {
            show: {
                required: false,
                default: false
            },
            data: {
                required: false,
                default: null
            }
        },
        data() {
            return {
                barcode: ' ',
                order: null,
                is_save_loading: false,
                orderOldValue: {},
                dialog: false,
                loading: false
            }
        },
        methods: {
            __fetchOrder(order) {
                let _this = this;
                order = order || _this.data;
                _this.loading = true;
                _this.request(
                    _this.route('order.find', order.id, _this.barcode),
                    {},
                    function ({data}) {
                        _this.order = data.data;

                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            checkData() {
                let _this = this;
                _this.request(
                    _this.route('order.check', _this.data.id, _this.barcode),
                    {},
                    function ({data}) {
                        _this.__fetchOrder();
                        _this.__showToast('success',data.message);
                    },
                    function ({data}) {
                        _this.__showToast('error', data.message);
                    },

                    function () {
                        _this.barcode = '';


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
            dialog: function (newVal) {
                if (!newVal)
                    this.$emit('close', newVal);
            }
        }
    };
</script>
<style>
    .barcode-input {
        margin-bottom: 25px;
        padding-left: 35px;
        padding-right: 15px;
    }
</style>

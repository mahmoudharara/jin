<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="warning">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('assign_products_group')}}</v-toolbar-title>
                <v-spacer></v-spacer>
            </v-toolbar>

            <div class="row pt-5">
                <div class="col-md-6">
                    <div class="card card-custom">
                        <!--begin::Body-->
                        <div class="card-body row">
                            <!--begin::Info-->
                            <c-data-table style="width: 100% !important;" resourceName="item" ref="dialogDatatable" :EndPoint="itemsEndPoint"/>
                            <!--end::Info-->
                        </div>

                        <!--end::Body-->
                    </div>

                </div>

                <div class="col-md-6">
                    <div class="card card-custom card-stretch gutter-b">
                        <!--begin::Header-->
                        <div class="card-header border-0 pt-6 mb-2">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('items_order')}}</span>
                            </h3>
                            <div class="card-toolbar">
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-2">

                            <draggable-list :items="items" @end="checkEnd" resource="category"
                                            image-key="image_small" :selected="selected" :loading="loading">
                                <template v-slot:item="{label , item , image}">
                                    <div class="d-flex flex-wrap align-items-center mb-10">
                                        <div class="symbol symbol-60 symbol-2by3 flex-shrink-0">
                                            <div class="symbol-label"
                                                 :style="`background-image: url('${item.image_url}')`"></div>
                                        </div>
                                        <div class="d-flex flex-column ml-4 flex-grow-1 mr-2">
                                            <a href="javascript:;"
                                               class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{label}}</a>
                                            <span class="text-muted font-weight-bold">
                                              {{ __get(item,'category_name') }}
                                            </span>
                                        </div>
                                        <div class="btn-group">
                                            <v-btn color="danger" icon x-small @click="__deleteItem(item)">
                                                <v-icon> fas fa-trash</v-icon>
                                            </v-btn>
                                        </div>
                                    </div>
                                </template>
                            </draggable-list>

                        </div>
                        <!--end::Body-->
                    </div>
                </div>
            </div>
        </v-card>
    </v-dialog>
</template>

<script>
    import draggableList from '../../../../components/draggable/List'
    import list from "../../../../mixins/list";

    export default {
        name: "ProductsGroupDialog",
        components: {
            'draggable-list': draggableList,
        },
        mixins: [list],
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
                item: null,
                selected: null,
                items: [],
                is_save_loading: false,
                dialog: false,
                loading: false
            }
        },
        methods: {
            __fetch(item) {
                let _this = this;
                item = item || _this.data;
                _this.loading = true;
                _this.request(
                    _this.route('products_group.find', _this.data.id),
                    {},
                    function ({data}) {
                        _this.items = data.data.items;
                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            __deleteItem(item) {
                let _this = this;
                _this.items = _.filter(_this.items, function (inner) {
                    return item.id !== inner.id;
                });
                _this.syncItems(_this.items, true);
            },
            syncItems(list, reloadItems = false) {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route(`products_group.order`, _this.data.id),
                    {
                        list
                    },
                    function ({data}) {
                        _this.items = data.data.items;
                        if (reloadItems && _this.$refs.dialogDatatable)
                            _this.$refs.dialogDatatable.fetch();

                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },
            checkEnd(event, list, resource) {
                this.syncItems(list);
            },
            addProductsToGroup(products) {
                let _this = this;
                _this.request(
                    _this.route('products_group.add_products', _this.data.id),
                    {
                        products
                    },
                    function ({data}) {
                        _this.__successSwal(data.message);
                        _this.__fetch();
                        if (_this.$refs.dialogDatatable)
                            _this.$refs.dialogDatatable.fetch();

                    },
                    function () {

                    },
                    function () {

                    }
                );
            },
            onCreate() {
                let _this = this;
                _this.onActionGroupClick('add_products', function (selected, action, resource) {
                    _this.addProductsToGroup(selected)
                });
            }
        },
        watch: {
            show: function (newVal) {
                this.dialog = newVal;
                if (newVal) {
                    this.__fetch();
                    if (this.$refs.dialogDatatable)
                        this.$refs.dialogDatatable.fetch();
                }
            },
            dialog: function (newVal) {
                if (!newVal)
                    this.$emit('close', newVal);
            }
        },
        computed: {
            itemsEndPoint() {
                return this.route('item.group_items', `?selected_group_id=${this.data.id}`);
            }
        }
    };
</script>
<style>
</style>

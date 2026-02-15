<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="primary">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('category_places_order')}}</v-toolbar-title>
                <v-spacer></v-spacer>
            </v-toolbar>

            <div class="row">
                <div class="col-md-4">
                    <div class="card card-custom">
                        <!--begin::Header-->
                        <div class="card-header border-0 pt-6 mb-2">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('place_details')}}</span>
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
                                    <span class="text-dark font-weight-bold mb-4">{{__trans('location.name')}}</span>
                                    <span class="text-muted font-weight-bolder font-size-lg">  {{ data.locale_name}}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="mb-4 d-flex flex-column">
                                    <span class="text-dark font-weight-bold mb-4">{{__trans('close_time')}}</span>
                                    <span class="text-muted font-weight-bolder font-size-lg">{{ data.close_time}}</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="mb-4 d-flex flex-column">
                                    <span class="text-dark font-weight-bold mb-4">{{__trans('type')}}</span>
                                    <span class="text-muted font-weight-bolder font-size-lg">{{ data.type }}</span>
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
                                <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('categories_order')}}</span>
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
                                                 :style="`background-image: url('/image/48x48/${image}')`"></div>
                                        </div>
                                        <div class="d-flex flex-column ml-4 flex-grow-1 mr-2">
                                            <a href="javascript:;"
                                               class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">{{label}}</a>
                                            <span class="text-muted font-weight-bold">
                                                Size: 87KB
                                            </span>
                                        </div>

                                        <span :class="['label label-lg ', item.active ? 'label-light-success' :' label-light-primary', 'label-inline mt-lg-0 mb-lg-0 my-2 font-weight-bold py-4']">
                                            {{ item.active ? __trans('active') : __trans('inactive') }}
                                        </span>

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

    export default {
        name: "CategoryPlaceOrder",
        components: {
            'draggable-list': draggableList,
        },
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
                    _this.route('category.index'),
                    {
                        params: {
                            no_pagination: true,

                        }
                    },
                    function ({data}) {
                        _this.items = data.data;

                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            checkEnd(event, list, resource) {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route(`location.category_order`, _this.data.id),
                    {
                        list
                    },
                    function ({data}) {

                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            }
        },
        watch: {
            show: function (newVal) {
                this.dialog = newVal;
                if (newVal)
                    this.__fetch();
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

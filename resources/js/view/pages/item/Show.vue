<template>
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Profile 4-->
            <div class="d-flex flex-row">
                <!--begin::Aside-->
                <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" id="kt_profile_aside">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <!--begin::Body-->
                        <div class="card-body pt-4">

                            <!--begin::User-->
                            <div v-if="!loading" class="d-flex align-items-center">
                                <div class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center">
                                    <div class="symbol-label previewer-demo-img" @click="showPicture"
                                         :style="`background-image:url('${ __getImage } `"></div>
                                    <previewer ref="previewer" :list="[{src:  __getImage, msrc:  __getImage}]"
                                               :options="options"></previewer>
                                    <i class="symbol-badge bg-success"></i>
                                </div>
                                <div>
                                    <a href="javascript:;"
                                       class="font-weight-bold font-size-h5 text-dark-75 text-hover-primary">
                                        {{ __get(item , 'locale_name') }}
                                    </a>
                                    <div class="text-muted"> {{ __get(item , 'price') }} $</div>
                                    <div class="mt-2 mr-5">
                                        <router-link
                                                class="btn btn-sm btn-success font-weight-bold py-2 px-3 px-xxl-5 my-1"
                                                :to="{name : 'item.edit' , params : {id  : __getId }}">
                                            {{ __trans('edit') }}
                                        </router-link>
                                    </div>
                                </div>
                            </div>
                            <div v-if="loading" class="d-flex align-items-center">
                                <div class="row">
                                    <div class=" col-md-6">
                                        <content-placeholders :rounded="true">
                                            <div class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center">
                                                <content-placeholders-img class="symbol-label"/>
                                                <i class="symbol-badge bg-success"></i>
                                            </div>
                                        </content-placeholders>

                                    </div>
                                    <div class="col-md-6">
                                        <content-placeholders :rounded="true">
                                            <a href="javascript:;"
                                               class="font-weight-bold font-size-h5 text-dark-75 text-hover-primary">
                                                <content-placeholders-text :lines="1"/>
                                            </a>
                                        </content-placeholders>
                                        <div class="text-muted">{{ __get(item, 'price') }} $</div>
                                    </div>
                                </div>
                            </div>
                            <!--end::User-->
                            <!--begin::Contact-->
                            <div v-if="!loading" class="pt-8 pb-6">

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('unit') }}</span>
                                    <span class="text-muted">{{ __get(item, 'locale_unit') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('barcode') }}</span>
                                    <span class="text-muted">{{ __get(item, 'barcode') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('quantity') }}</span>
                                    <span class="text-muted">{{ __get(item, 'quantity') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('limit_store_buy') }}</span>
                                    <span class="text-muted">{{ __get(item, 'limit_store_buy') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('highest_quantity') }}</span>
                                    <span class="text-muted">{{ __get(item, 'highest_quantity') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('price') }}</span>
                                    <span class="text-muted">{{ __get(item, 'price') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('discount_price') }}</span>
                                    <span class="text-muted">{{ __get(item, 'discount_price') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('feature.name') }}</span>
                                    <span class="text-muted">{{ __get(item, 'feature_name') }}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('brand.name') }}</span>
                                    <span class="text-muted">{{ __get(item, 'brand_name') }}</span>
                                </div>
                                <div class="  align-items-center justify-content-between mb-2">
                                    <!--                                    <span class="font-weight-bold mr-2">{{ __trans('category.list') }}</span>-->
                                    <b-badge class="mr-1" variant="secondary" :key="categories"
                                             v-for="category in __get(item,'categories')"
                                    >{{__get(category.category, 'locale_name')}} / {{ __get(category.sub_category,
                                        'locale_name')}}
                                    </b-badge>

                                </div>


                                <!--<div class="d-flex align-items-center justify-content-between  mb-2">-->
                                <!--<span class="font-weight-bold mr-2">{{ __trans('registration_date')}} </span>-->
                                <!--<span class="text-muted"> {{ __get(item,'diff_created_at')}}</span>-->
                                <!--</div>-->

                            </div>
                            <div v-if="loading" class="pt-8 pb-6">

                                <content-placeholders :rounded="true">
                                    <div v-for="index in 6"
                                         class="d-flex align-items-center justify-content-between  mb-2">
                                        <span class="font-weight-bold mr-2  loading-details">
                                            <content-placeholders-text :lines="1"/>
                                        </span>
                                        <span class="text-muted loading-details">
                                            <content-placeholders-text :lines="1"/>
                                        </span>
                                    </div>
                                </content-placeholders>
                            </div>

                            <!--end::Contact-->
                            <!--begin::Contact-->
                            <div class="pb-6 notes-div">
                                {{ __get(item , 'notes') }}
                            </div>
                            <!--end::Contact-->
                            <!--<a href="#" class="btn btn-light-success font-weight-bold py-3 px-6 mb-2 text-center btn-block">Profile-->
                            <!--Overview</a>-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Card-->
                </div>
                <!--end::Aside-->
                <!--begin::Content-->
                <div class="flex-row-fluid">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="col-md-12">
                                <!--begin::Stats Widget 31-->
                                <div class="card card-custom bg-success card-stretch gutter-b">
                                    <!--begin::Body-->
                                    <div class="card-body" style="min-height: 450px">
                                        <span class="svg-icon svg-icon-2x svg-icon-white">
                                            <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Media/Equalizer.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                 height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none"
                                                           fill-rule="evenodd">
															<rect x="0" y="0" width="24" height="24"></rect>
															<rect fill="#000000" opacity="0.3" x="13" y="4" width="3"
                                                                  height="16" rx="1.5"></rect>
															<rect fill="#000000" x="8" y="9" width="3" height="11"
                                                                  rx="1.5"></rect>
															<rect fill="#000000" x="18" y="11" width="3" height="9"
                                                                  rx="1.5"></rect>
															<rect fill="#000000" x="3" y="13" width="3" height="7"
                                                                  rx="1.5"></rect>
														</g>
													</svg>
                                            <!--end::Svg Icon-->
                                        </span>
                                        <div class="statisics-container">
                                            <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block">
                                             {{__trans('last_week')}}
                                            </span>
                                            <span class="font-weight-bold text-white font-size-sm">
                                                {{ __trans('orders_total')}}  :   {{ __get(item,'last_week.total') }}
                                            </span>
                                            <br>
                                            <span class="font-weight-bold text-white font-size-sm">
                                                {{ __trans('order_count')}} :  {{ __get(item,'last_week.count') }}
                                            </span>

                                            <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block">
                                             {{__trans('last_month')}}
                                            </span>
                                            <span class="font-weight-bold text-white font-size-sm">
                                                {{ __trans('orders_total')}}  :   {{ __get(item,'last_month.total') }}
                                            </span>
                                            <br>
                                            <span class="font-weight-bold text-white font-size-sm">
                                                {{ __trans('order_count')}} :  {{ __get(item,'last_month.count') }}
                                            </span>

                                            <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block">
                                                {{__trans('last_year')}}
                                            </span>
                                            <span class="font-weight-bold text-white font-size-sm">
                                                {{ __trans('orders_total')}}  :   {{ __get(item,'last_year.total') }}
                                            </span>
                                            <br>
                                            <span class="font-weight-bold text-white font-size-sm">
                                                {{ __trans('order_count')}} :  {{ __get(item,'last_year.count') }}
                                            </span>
                                        </div>
                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Stats Widget 31-->
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!--begin::List Widget 10-->
                            <div class="card card-custom card-stretch gutter-b">
                                <!--begin::Header-->
                                <div class="card-header border-0">
                                    <h3 class="card-title font-weight-bolder text-dark"> {{
                                        __trans('places_prices')}}</h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-0">
                                    <!--begin::Item-->
                                    <div v-if="!loading" v-for="price in __get(item,'prices')" class="mb-6">
                                        <!--begin::Content-->
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <!--begin::Checkbox-->
                                            <!--<label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 mr-4">-->
                                            <!--<input type="checkbox" value="1"/>-->
                                            <!--<span></span>-->
                                            <!--</label>-->
                                            <!--<v-btn color="success" icon x-small @click="editAddress(place)">-->
                                            <!--<v-icon> fas fa-edit</v-icon>-->
                                            <!--</v-btn>-->
                                            <!--end::Checkbox-->
                                            <!--begin::Section-->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
                                                <div class="d-flex flex-column align-items-cente py-2 w-75">
                                                    <a href="javascript:;" @click="editAddress(place)"
                                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                                        {{ __get(price , 'location_name') }}
                                                    </a>
                                                    <span class="text-muted font-weight-bold place-details">
                                                         {{  `${__trans('location.name')} : ${ __get(price ,'location_name')}` }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold place-details">
                                                         {{  `${__trans('price')} : ${ __get(price ,'price')}` }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold place-details">
                                                         {{  `${__trans('discount_price')} : ${ __get(price ,'discount_price')}` }}
                                                    </span>

                                                    <span class="text-muted font-weight-bold place-details">
                                                         {{  `${__trans('remaining_quantity')} : ${ __get(price ,'amount')}` }}
                                                    </span>

                                                    <span class="text-muted font-weight-bold place-details">
                                                         {{  `${__trans('purchases')} : ${ __get(price ,'purchases')}` }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold place-details">
                                                         {{  `${__trans('sales')} : ${ __get(price ,'sales')}` }}
                                                    </span>
                                                </div>
                                            </div>
                                            <!--end::Section-->
                                        </div>
                                        <!--end::Content-->
                                    </div>
                                    <div v-if="loading" v-for="index in 2" class="mb-6">
                                        <content-placeholders :rounded="true">
                                            <div class="d-flex align-items-center flex-grow-1">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
                                                    <div class="d-flex flex-column align-items-cente py-2 w-75">
                                                        <a href="javascript:;"
                                                           class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                                            <content-placeholders-text :lines="1"/>
                                                        </a>
                                                        <span class="text-muted font-weight-bold place-details">
                                                            <content-placeholders-text :lines="5"/>
                                                        </span>
                                                    </div>
                                                </div>
                                                <!--end::Section-->
                                            </div>
                                        </content-placeholders>
                                        <!--end::Content-->
                                    </div>
                                    <!--end::Item-->
                                </div>
                                <!--end: Card Body-->
                            </div>
                        </div>
                    </div>
                    <!--end::Row-->
                </div>

                <!--end::Content-->
            </div>
            <div class="row">
                <!--begin::Advance Table Widget 8-->
                <div style="width: 95%;" class="card">
                    <!--begin::Header-->
                    <div class="card-header border-0 py-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label font-weight-bolder text-dark">{{ __trans('item_orders') }}</span>
                            <!--<span class="text-muted mt-3 font-weight-bold font-size-sm">More than 400+ new members</span>-->
                        </h3>
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-0 pb-3">
                        <!--begin::Table-->
                        <c-data-table :showSelect="false" resourceName="orderitem" :EndPoint="fetchEndPoint"
                                      :params="{filtered_item_id : __getId  }"/>
                        <!--end::Table-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Advance Table Widget 8-->
            </div>

            <!--end::Profile 4-->
        </div>
        <!--end::Container-->

    </div>
</template>

<script>

    import BasicTable from '@/components/table/Basic'
    import {list} from '@/mixins'

    export default {
        name: "Show",
        components: {
            'v-basic-table': BasicTable
        },
        data() {
            return {
                item: null,
                loading: true,
                places: [],
                columns: [
                    {
                        label: 'total',
                        key: 'total',
                    },
                    {
                        label: 'order_date',
                        key: 'order_date',
                    },
                    {
                        label: 'order_time',
                        key: 'order_time',
                    },
                    {
                        label: 'delivery_status',
                        key: 'status',
                    },
                ],
                // list: [
                //     {
                //         msrc: 'https://tva1.sinaimg.cn/thumbnail/006y8mN6ly1g95rjyub5bj30go0b40wc.jpg',
                //         src: 'https://tva1.sinaimg.cn/large/006y8mN6ly1g95rjyub5bj30go0b40wc.jpg',
                //         w: 600,
                //         h: 400
                //
                //     },
                // ],
                options: {
                    getThumbBoundsFn(index) {
                        // find thumbnail element
                        let thumbnail = document.querySelectorAll('.previewer-demo-img')[
                            index
                            ];
                        // get window scroll Y
                        let pageYScroll =
                            window.pageYOffset || document.documentElement.scrollTop;
                        // optionally get horizontal scroll
                        // get position of element relative to viewport
                        let rect = thumbnail.getBoundingClientRect();
                        // w = width
                        return {x: rect.left, y: rect.top + pageYScroll, w: rect.width};
                        // Good guide on how to get element coordinates:
                        // http://javascript.info/tutorial/coordinates
                    }
                },
                editAddressDialog: false,
                addressDialog: false,
                currentAddress: null
            }
        },
        created() {
            this.fetch();
            let _this = this;
            _this.$root.$on('country-changed', function (resource) {
                _this.$router.push({name: 'item.all'})
            });
        },
        methods: {
            fetch() {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route('item.preview', _this.__getId),
                    {},
                    function ({data}) {
                        _this.item = data.data;
                        _this.places = data.extra && data.extra.places ? data.extra.places : [];
                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            showPicture() {
                this.$refs.previewer.show(0);
            },
            onAddressUpdated(address) {
                this.addressDialog = false;
                this.fetch();
            },
            onOrderUpdated(item) {
                this.fetch();
            },
            editAddress(address) {
                this.currentAddress = address;
                this.addressDialog = true;
            }
        },
        computed: {
            pageTitle() {
                return this.__trans('item.show')
            },
            __getId() {
                return this.$route.params && this.$route.params.id ? this.$route.params.id : 0;
            },
            fetchEndPoint() {
                return this.route('order_item.index');
            },
            __getImage() {
                return this.__get(this.item, 'image_url') ? this.__get(this.item, 'image_url') : '/media/default-product.png'
            }
        },

    }
</script>

<style>
    .item-td .row.order-status {
        width: 100%;
        display: flex;
        justify-content: center;
    }

    table.table.table-hover.min-h-500 {
        min-height: 500px !important;
    }

    .min-h-500 .item-td .vue-content-placeholders-text__line {
        top: 25px;
    }

    .loading-details .vue-content-placeholders-text {
        width: 90px;
    }

    .symbol-label.previewer-demo-img {
        cursor: zoom-in;
    }

    span.card-title.font-weight-bolder.text-white.font-size-h2.mb-0.mt-6.d-block {
        text-align: right;
    }

    .statisics-container {
        margin-top: 20%;
    }
</style>

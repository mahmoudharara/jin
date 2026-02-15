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
                                    <div class="symbol-label"
                                         :style="   `background-image: url(${customer.image_url})`"></div>
                                    <i class="symbol-badge bg-success"></i>
                                </div>
                                <div>
                                    <a href="#" class="font-weight-bold font-size-h5 text-dark-75 text-hover-primary">
                                        {{ __get(customer , 'name') }}
                                    </a>
                                    <!--<div class="text-muted">Application Developer</div>-->
                                    <div class="mt-2">
                                        <router-link
                                                class="btn btn-sm btn-success font-weight-bold py-2 px-3 px-xxl-5 my-1"
                                                :to="{name : 'customer.edit' , params : {id  : __getId }}">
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
                                        <!--<div class="text-muted">Application Developer</div>-->
                                    </div>
                                </div>
                            </div>
                            <!--end::User-->
                            <!--begin::Contact-->
                            <div v-if="!loading" class="pt-8 pb-6">

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('mobile') }}</span>
                                    <span class="text-muted">{{ __get(customer, 'mobile') }}</span>
                                </div>


                                <div class="d-flex align-items-center justify-content-between  mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('type')}} </span>
                                    <span class="text-muted"> {{ __get(customer,'device_type')}}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between  mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('version_name')}} </span>
                                    <span class="text-muted"> {{ __get(customer,'version_name')}}</span>
                                </div>


                                <div class="d-flex align-items-center justify-content-between  mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('device_model')}} </span>
                                    <span class="text-muted"> {{ __get(customer,'model')}}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between  mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('device_version')}} </span>
                                    <span class="text-muted"> {{ __get(customer,'version')}}</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between  mb-2">
                                    <span class="font-weight-bold mr-2">{{ __trans('registration_date')}} </span>
                                    <span class="text-muted"> {{ __get(customer,'diff_created_at')}}</span>
                                </div>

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
                                {{ __get(customer , 'notes') }}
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
                <div class="flex-row-fluid ml-lg-8">
                    <!--begin::Row-->
                    <div class="row">
                        <div class="col-lg-6">

                            <div class="col-md-12">
                                <!--begin::Stats Widget 31-->
                                <div class="card card-custom bg-danger card-stretch gutter-b">
                                    <!--begin::Body-->
                                    <div class="card-body">
												<span class="svg-icon svg-icon-2x svg-icon-white">
													<!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Media/Equalizer.svg-->

                                                    		<svg xmlns="http://www.w3.org/2000/svg"
                                                                 xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                                 height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none"
                                                           fill-rule="evenodd">
															<polygon points="0 0 24 0 24 24 0 24"></polygon>
															<path d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                                  fill="#000000" fill-rule="nonzero"
                                                                  opacity="0.3"></path>
															<path d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                                  fill="#000000" fill-rule="nonzero"></path>
														</g>
													</svg>
                                                    <!--end::Svg Icon-->
												</span>
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block">{{ __get(customer,'order_count') }} </span>
                                        <span class="font-weight-bold text-white font-size-sm"> {{__trans('orders_count')}} </span>
                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Stats Widget 31-->
                            </div>

                            <div class="col-md-12">
                                <!--begin::Stats Widget 30-->
                                <div class="card card-custom bg-info card-stretch gutter-b">
                                    <!--begin::Body-->
                                    <div class="card-body">
												<span class="svg-icon svg-icon-2x svg-icon-white">
													<!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Communication/Group.svg-->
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
                                        <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block">{{ __get(customer,'order_sum') }}</span>
                                        <span class="font-weight-bold text-white font-size-sm">{{__trans('orders_sum')}} </span>
                                    </div>
                                    <!--end::Body-->
                                </div>
                                <!--end::Stats Widget 30-->
                            </div>

                        </div>
                        <div class="col-lg-6">
                            <!--begin::List Widget 10-->
                            <div class="card card-custom card-stretch gutter-b">
                                <!--begin::Header-->
                                <div class="card-header border-0">
                                    <h3 class="card-title font-weight-bolder text-dark"> {{ __trans('addresses')}}</h3>
                                </div>
                                <!--end::Header-->
                                <!--begin::Body-->
                                <div class="card-body pt-0">
                                    <!--begin::Item-->
                                    <div v-if="!loading" v-for="address in __get(customer,'addresses')" class="mb-6">
                                        <!--begin::Content-->
                                        <div class="d-flex align-items-center flex-grow-1">
                                            <!--begin::Checkbox-->
                                            <!--<label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 mr-4">-->
                                            <!--<input type="checkbox" value="1"/>-->
                                            <!--<span></span>-->
                                            <!--</label>-->
                                            <v-btn color="success" icon x-small @click="editAddress(address)">
                                                <v-icon> fas fa-edit</v-icon>
                                            </v-btn>
                                            <!--end::Checkbox-->
                                            <!--begin::Section-->
                                            <div class="d-flex flex-wrap align-items-center justify-content-between w-100">
                                                <div class="d-flex flex-column align-items-cente py-2 w-75">
                                                    <a href="javascript:;" @click="editAddress(address)"
                                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                                        {{ __get(address , 'name') }}
                                                    </a>
                                                    <span v-for="place  in __get(address,'places', [])"
                                                          class="text-muted font-weight-bold place-details">
                                                         {{  `${place.label} : ${place.details}` }}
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
                            <span class="card-label font-weight-bolder text-dark">{{ __trans('customer_orders') }}</span>
                            <!--<span class="text-muted mt-3 font-weight-bold font-size-sm">More than 400+ new members</span>-->
                        </h3>
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body pt-0 pb-3">
                        <!--begin::Table-->
                        <v-basic-table tableClass="min-h-500" :columns="columns" :records="__get(customer,'orders')"
                                       :loading="loading">
                            <template v-slot:[`item.status`]="{index , record}">
                                <order-status @updated="onOrderUpdated" :item="record"></order-status>
                            </template>
                        </v-basic-table>
                        <!--end::Table-->
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Advance Table Widget 8-->
            </div>

            <!--end::Profile 4-->
        </div>
        <!--end::Container-->
        <AddressDialog :show="addressDialog" :places="places" :data="currentAddress"
                       @update="onAddressUpdated" @close="addressDialog = false"></AddressDialog>

    </div>
</template>

<script>

    import AddressDialog from "./partials/AddressDialog";
    import BasicTable from '../../../components/table/Basic'

    export default {
        name: "Show",
        components: {
            AddressDialog,
            'v-basic-table': BasicTable
        },
        data() {
            return {
                customer: null,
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
                editAddressDialog: false,
                addressDialog: false,
                currentAddress: null
            }
        },
        created() {
            let _this = this;
            this.fetch();
            _this.$root.$on('customer-updated', function (id) {
                _this.fetch(id);
            });
            _this.$root.$on('country-changed', function (resource) {
                _this.$router.push({name: 'customer.all'})
            });
        },
        methods: {
            fetch(id = null) {
                let _this = this;
                id = id || _this.__getId;
                _this.loading = true;
                _this.request(
                    _this.route('customer.find', id),
                    {},
                    function ({data}) {
                        _this.customer = data.data;
                        _this.places = data.extra && data.extra.places ? data.extra.places : [];
                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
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
                return this.__trans('customer.show')
            },
            __getId() {
                return this.$route.params && this.$route.params.id ? this.$route.params.id : 0;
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
</style>

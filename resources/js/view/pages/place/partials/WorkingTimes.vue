<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="warning">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('working_times')}}</v-toolbar-title>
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
                            <div class="col-6 col-md-4" v-for="(input ,index) in computedInputs">
                                <div class="mb-4 d-flex flex-column">
                                    <span class="text-dark font-weight-bold mb-4">{{__trans(input.label)}}</span>
                                    <span class="text-muted font-weight-bolder font-size-lg">
                                        <component :key="`order-input-${index}`" :is="`${input.component}-field`"
                                                   :old-value="oldValue" :properties="input"/>
                                    </span>
                                </div>
                            </div>
                            <div class="col-12">
                                <v-btn :loading="is_save_loading" :disabled="is_save_loading" @click="resetTimes"
                                       color="success" class="ma-2 white--text ">
                                    {{__trans('reset_time') }}
                                    <v-icon left dark> flaticon-file-1</v-icon>
                                </v-btn>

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
                                <span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('working_times.show')}}</span>
                            </h3>
                            <div class="card-toolbar">
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-2">
                            <v-basic-table :columns="columns" :records="records" :loading="loading">
                                <template v-slot:[`item.type`]="{index , record}">
                                    <b-form-radio-group
                                            id="btn-radios-2"
                                            v-model="records[index].type"
                                            :options="typeOptions"
                                            buttons
                                            button-variant="outline-warning"
                                            size="sm"
                                            name="radio-btn-outline"
                                            @change="updateType($event,record,index)"
                                    ></b-form-radio-group>
                                </template>
                                <template v-slot:[`item.active`]="{index , record}">
                                    <status-switch endPoint="work_time.update_status" idKey="work_time_id" :item="record" slug="active"/>
                                </template>

                            </v-basic-table>
                        </div>
                        <!--end::Body-->
                    </div>
                </div>
            </div>
        </v-card>
    </v-dialog>
</template>

<script>
    import BasicTable from '../../../../components/table/Basic'
    import {formBuilder} from '../../../../mixins'

    export default {
        name: "WorkingTimes",
        components: {
            'v-basic-table': BasicTable,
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
        mixins: [formBuilder],
        data() {
            return {
                barcode: ' ',
                item: null,
                selected: null,
                items: [],
                records_type: [],
                is_save_loading: false,
                dialog: false,
                loading: false,
                inputs: [
                    {
                        label: 'time_from',
                        model: 'time_from',
                        component: 'time',
                        options: {
                            format: 'hh:mm:ss'
                        }
                    },
                    {
                        label: 'time_to',
                        model: 'time_to',
                        component: 'time',
                        options: {
                            format: 'hh:mm:ss'
                        }
                    },
                    {
                        label: 'increase_amount',
                        model: 'increment',
                        inputType: 'number',
                        component: 'input',
                    },
                ],
                columns: [
                    {
                        label: 'time_from',
                        key: 'time_from',
                    },
                    {
                        label: 'time_to',
                        key: 'time_to',
                    },
                    {
                        label: 'type',
                        key: 'type',
                    },
                    {
                        label: 'status',
                        key: 'active',
                    },
                ],
                records: []
            }
        },
        methods: {
            __fetch(item) {
                let _this = this;
                item = item || _this.data;
                _this.loading = true;
                _this.request(
                    _this.route('location.find', _this.data.id),
                    {},
                    function ({data}) {
                        _this.records = data.data.working_times;
                    },
                    function () {

                    },
                    function () {
                        // setTimeout(function () {
                        _this.loading = false;
                        // }, 10000)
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
            },
            updateType(type, record, index) {
                console.log('updateType', type, record, index);
                let _this = this;
                // _this.loading = true;
                _this.request(
                    _this.route(`work_time.update_daily`, record.work_time_id),
                    {
                        type
                    },
                    function ({data}) {

                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },
            onSubmitSuccess(response) {
                this.__showToast('success', (response.data) ? response.data.message : '');
            },
            resetTimes() {
                let _this = this;
                _this.is_save_loading = true;
                _this.request(
                    _this.route('location.reset_times', _this.data.id),
                    _this.form,
                    function ({data}) {
                        _this.__showToast('success', data.message);
                        console.log('heeee',data)
                        _this.records = data.data;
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
                    this.__fetch();
            },
            dialog: function (newVal) {
                if (!newVal)
                    this.$emit('close', newVal);
            }
        },
        computed: {
            typeOptions() {
                return [
                    {text: this.__trans('today_and_tomorrow'), value: 3},
                    {text: this.__trans('today_only'), value: 2},
                    {text: this.__trans('tomorrow_only'), value: 1},
                ];
            },
            computedInputs() {
                return this.inputs;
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

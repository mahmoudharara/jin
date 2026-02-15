<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="warning">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('edit_address_dialog')}}</v-toolbar-title>
                <v-spacer></v-spacer>
            </v-toolbar>

            <div class="row pt-8">
                <div class="col-md-8">
                    <div class="card card-custom">
                        <!--begin::Header-->

                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-2 row">
                            <!--begin::Info-->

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
                                <v-btn :loading="is_save_loading" :disabled="is_save_loading" @click="submitAddress"
                                       color="success" class="ma-2 white--text ">
                                    {{__trans('submit') }}
                                    <v-icon left dark> flaticon-file-1</v-icon>
                                </v-btn>

                            </div>

                            <!--end::Info-->
                        </div>

                        <!--end::Body-->
                    </div>

                </div>
                <div class="col-md-4">
                    <Map ref="orderMap" :mapConfig="mapConfig"
                         container-style="position: inherit !important;width: 100% !important;"
                         height="300px"></Map>
                </div>

            </div>
        </v-card>
    </v-dialog>
</template>

<script>
    import BasicTable from '../../../../components/table/Basic'
    import {formBuilder} from '../../../../mixins'
    import Map from "../../../../components/Map";

    export default {
        name: "AddressDialog",
        components: {
            Map,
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
            },
            places: {
                required: false,
                default: []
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
                mapConfig: [],
                is_save_loading: false,
                dialog: false,
                showInfo: false,
                infoWIndowContext: {
                    position: {
                        lat: 44.2899,
                        lng:
                            11.8774
                    },
                    zoom: 4
                },
                infoWindowsList: [],
                loading: false,
                inputs: [
                    {
                        label: 'latitude',
                        model: 'latitude',
                        component: 'input',
                    },
                    {
                        label: 'longitude',
                        model: 'longitude',
                        component: 'input',
                    },

                ],
            }
        },
        methods: {
            __fetch() {
                let _this = this;
                _this.oldValue = _this.placesOldValue;
                _this.mapConfig = [
                    _this.oldValue.latitude,
                    _this.oldValue.longitude,
                    {
                        zoom: 8
                    },
                    [
                        [
                            _this.oldValue.latitude, _this.oldValue.longitude, {title: ''}
                        ]
                    ]

                ];
            },
            onSubmitSuccess(response) {
                this.__showToast('success', (response.data) ? response.data.message : '');
            },
            infoClicked() {

            },
            submitAddress() {
                let _this = this;
                _this.is_save_loading = true;
                _this.request(
                    _this.route('address.update', _this.data.id),
                    _this.form,
                    function ({data}) {
                        _this.__showToast('success', data.message);
                        _this.$emit('update', _this.data);
                        _this.dialog = false;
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
                    this.$emit('close', this.data);
            }
        },
        computed: {
            placesOldValue() {
                let _this = this;
                let oldValue = {
                    latitude: _this.data.latitude,
                    longitude: _this.data.longitude,
                };
                if (_this.data && _this.data.places) {
                    _.forEach(_this.data.places, function (item, key) {
                        oldValue[item.key] = item.details;
                    });
                    console.log('placesOldValue', oldValue);
                }
                return oldValue;
            },
            computedInputs() {
                return [
                    ...this.inputs,
                    ..._.map(this.places, function (place) {
                        return {
                            label: place.name,
                            model: `place_${place.id}`,
                            component: 'input',
                        };
                    })
                ];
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

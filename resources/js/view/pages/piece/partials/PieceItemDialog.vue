<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="primary">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{ dialogTitle}}</v-toolbar-title>
                <v-spacer></v-spacer>
                <v-toolbar-items>
                    <v-btn dark text :loading="is_form_loading" @click="formSubmit">
                        {{__trans('submit')}}
                    </v-btn>
                </v-toolbar-items>
            </v-toolbar>

            <div class="row pt-8">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <!--begin::Body-->
                        <div class="card-body pt-2 row">
                            <!--begin::Info-->
                            <div class="container">
                                <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                                    <c-form :key="formKey" :submit_loading="is_form_loading" :valid="valid"
                                            :inputs="computedInputs"
                                            @change="updateForm" :oldValue="oldValue"
                                            :hide-buttons="true" @submit="validate().then(formSubmit)">
                                        <validation-watcher :valid="valid" @validationObserver="validationObserver"
                                                            @onValidChanged="onValidChanged"/>
                                    </c-form>
                                </ValidationObserver>
                            </div>
                            <!--end::Info-->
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
    import Map from "../../../../components/Map";

    export default {
        name: "PieceItemDialog",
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
            type: {
                required: true,
                default: null
            }
        },
        mixins: [formBuilder],
        data() {
            return {
                item: null,
                items: [],
                formKey: 'form_key',
                DELIMITER: "%%",
                is_save_loading: false,
                dialog: false,
                loading: false,
                computedInputs: [],
                inputs: [
                    {
                        component: 'input',
                        model: 'text',
                        label: 'brief_text',
                        rules: {
                            required: true,
                        },
                        multiLang: true
                    },
                    {
                        component: 'tree',
                        model: 'locations',
                        label: 'locations',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: true,
                        endPoint: {route: 'location.index', params: {no_pagination: true}},
                    },
                    {
                        component: 'image',
                        model: 'image',
                        label: 'image',
                        image_url_option: '%%image_url',
                        rules: {
                            required: true,
                        },
                        styleAttribute: 'width:300px !important ;height : 300px !important',
                    },
                    {
                        component: 'tree',
                        model: 'related_to',
                        label: 'related_to',
                        option_name: 'name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        translated_labels: true,
                        options: [
                            {
                                id: 9,
                                name: "nothing",
                            },
                            {
                                id: 1,
                                name: "item.name",
                            },
                            {
                                id: 2,
                                name: "category.name",
                            },
                            {
                                id: 3,
                                name: "sub_category.name",
                            },
                            {
                                id: 4,
                                name: "group.name",
                            },
                            {
                                id: 5,
                                name: "external_link",
                            },
                            {
                                id: 6,
                                name: "brand.name",
                            },
                        ],
                        rules: {
                            required: true,
                        },
                    },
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
                        component: 'tree',
                        model: 'category_id',
                        label: 'category.name',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {route: 'category.index', params: {no_pagination: true}},
                        rules: {
                            required: true,
                        },
                    },
                    {
                        component: 'tree',
                        model: 'sub_category_id',
                        label: 'sub_category.name',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {
                            route: 'sub_category.index',
                            params: {no_pagination: true, category_id: this.$route.query.category_id}
                        },
                        rules: {
                            required: true,
                        },
                    },
                    {
                        component: 'tree',
                        model: 'group_id',
                        label: 'group.name',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {route: 'products_group.index', params: {no_pagination: true}},
                        rules: {
                            required: true,
                        },
                    },

                    {
                        component: 'tree',
                        model: 'brand_id',
                        label: 'brand.name',
                        option_name: 'name_ar',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {route: 'brand.index', params: {no_pagination: true}},
                        rules: {
                            required: true,
                        },
                    },
                    {
                        component: 'input',
                        model: 'link',
                        label: 'external_link',
                        rules: {
                            required: true,
                        },
                    },
                ],
            }
        },
        methods: {
            onCreated() {
                let _this = this;
                _this.computedInputs = _.map(JSON.parse(JSON.stringify(this.inputs)), function (input) {
                    input.model = `${_this.DELIMITER}${input.model}`;
                    return input;
                });
                _this.listenFormChanges(function (model, value) {
                    if (!model.includes(_this.DELIMITER))
                        return;

                    if (model === `${_this.DELIMITER}related_to`)
                        _this.onRelatedToChanged(value);

                });

            },
            onRelatedToChanged(type) {
                this.findByModel(this.computedInputs, `${this.DELIMITER}brand_id`).hide = type !== 6;
                this.findByModel(this.computedInputs, `${this.DELIMITER}link`).hide = type !== 5;
                this.findByModel(this.computedInputs, `${this.DELIMITER}group_id`).hide = type !== 4;
                this.findByModel(this.computedInputs, `${this.DELIMITER}sub_category_id`).hide = type !== 3;
                this.findByModel(this.computedInputs, `${this.DELIMITER}category_id`).hide = type !== 2;
                this.findByModel(this.computedInputs, `${this.DELIMITER}item_id`).hide = type !== 1;
            },
            __fetch() {
                let _this = this;
                let oldValue = {};
                _.forEach(JSON.parse(JSON.stringify(_this.inputs)), function (input) {
                    oldValue[`${_this.DELIMITER}${input.model}`] = _this.data && _this.data[input.model] ? _this.data[input.model] : null;
                    if (input.model === 'text') {
                        oldValue[`${_this.DELIMITER}${input.model}_ar`] = _this.data && _this.data[`${input.model}_ar`] ?  _this.data[`${input.model}_ar`] : null;
                        oldValue[`${_this.DELIMITER}${input.model}_en`] = _this.data && _this.data[`${input.model}_en`] ?  _this.data[`${input.model}_en`] : null;
                        oldValue[`${_this.DELIMITER}${input.model}_tr`] = _this.data && _this.data[`${input.model}_tr`] ?  _this.data[`${input.model}_tr`] : null;
                    }
                });
                oldValue[`${_this.DELIMITER}image_url`] = _this.data && _this.data.image_url ? _this.data.image_url : null;
                _this.$set(_this, 'oldValue', oldValue);
                _this.formKey = _this.formKey + 1;
                this.endPoint = this.data && this.data.id ? this.route(`piece_item.update`, this.data.id) : this.route('piece_item.store');
                _this.form = {
                    piece_id: _this.$route.params.id
                };

                console.log('endPoint ddd', this.endPoint)
            },
            passingRequestData() {
                let _this = this;
                let newForm = {};
                _.forEach(this.form, function (value, key) {
                    let newKey = key.includes(_this.DELIMITER) ? key.replace(_this.DELIMITER, "") : key;
                    newForm[newKey] = value;
                });
                console.log('beforeRequest', newForm, this.$route.params.id);

                return newForm;
            },
            onSubmitSuccess(response) {
                this.__showToast('success', (response.data) ? response.data.message : '');
                this.$emit('updated', this.__isEdit, response.data.data);
                this.dialog = false;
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

            },
            onTypeChanged(type) {
                this.findByModel(this.computedInputs, `${this.DELIMITER}locations`).hide = type !== 9 && type !== 4 && type !== 5;
                this.findByModel(this.computedInputs, `${this.DELIMITER}text`).hide = type !== 4;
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
            },
            type: function (newVal) {
                this.onTypeChanged(newVal);
            }
        },
        computed: {
            placesOldValue() {
                let _this = this;
                let oldValue = {};
                if (_this.data && _this.data.places) {
                    _.forEach(_this.data.places, function (item, key) {
                        oldValue[item.key] = item.details;
                    });
                }
                return oldValue;
            },
            __isEdit() {
                return this.data && this.data.id;
            },
            __getId() {
                return this.__isEdit ? this.data.id : 0;
            },
            dialogTitle() {
                return this.__isEdit ? this.__trans('edit_piece_item') : this.__trans('add_piece_item');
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

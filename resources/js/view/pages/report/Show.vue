<template>
    <div class="row">
        <div class="col-md-6" v-for="(report , index) in computedReports">
            <v-card :key="`card_${index}`">
                <v-card-title>
                    {{ __trans(report.label) }}
                </v-card-title>
                <v-divider class="mx-4"></v-divider>
                <b-form-group v-for="(input ,index) in report.inputs" :label="__trans(input.label)"
                              :label-for="`form_group_${index}`" :key="`form_group_${index}`"
                              :class="input.class ? input.class : 'col-md-12'" label-cols="4" label-cols-lg="2">
                    <slot :name="`input.${input.model}`" v-bind:properties="input" :index="index" :oldValue="oldValue">
                        <component :is="`${input.component}-field`" :properties="input" :oldValue="oldValue"
                                   :key="`input_${index}`"></component>
                    </slot>
                </b-form-group>
                <v-divider class="mx-4"></v-divider>
                <v-card-actions style="justify-content: flex-end;">
                    <v-btn :loading="self[`${report.key}_loading`]" color="error" text @click="submit(report)">
                        {{ __trans('extract') }}
                    </v-btn>
                </v-card-actions>
            </v-card>
        </div>

    </div>
</template>

<script>
    export default {
        data() {
            return {
                oldValue: {},
                self: this,
                reports: [
                    {
                        label: 'orders',
                        key: 'orders',
                        inputs: [
                            {
                                component: 'date',
                                model: 'date_from',
                                label: 'date_from',
                                rules: {
                                    required: true,
                                },
                            },
                            {
                                component: 'date',
                                model: 'date_to',
                                label: 'date_to',
                                rules: {
                                    required: true,
                                },
                            },
                            {
                                component: 'tree',
                                model: 'location_id',
                                label: 'location',
                                option_name: 'locale_name',
                                option_value: 'id',
                                "search-nested": true,
                                endPoint: {route: 'location.index', params: {no_pagination: true}},
                                rules: {
                                    required: true,
                                },
                            },

                        ],
                    },
                    {
                        label: 'customers',
                        key: 'customers',
                        inputs: [
                            {
                                component: 'date',
                                model: 'date_from',
                                label: 'date_from',
                                rules: {
                                    required: true,
                                },
                            },
                            {
                                component: 'date',
                                model: 'date_to',
                                label: 'date_to',
                                rules: {
                                    required: true,
                                },
                            },
                            {
                                component: 'tree',
                                model: 'location_ids',
                                label: 'location',
                                option_name: 'locale_name',
                                option_value: 'id',
                                "search-nested": true,
                                endPoint: {route: 'location.index', params: {no_pagination: true}},
                                rules: {
                                    required: true,
                                },
                            },
                        ],
                    },
                    {
                        label: 'sales',
                        key: 'sales',
                        inputs: [
                            {
                                component: 'date',
                                model: 'date_from',
                                label: 'date_from',
                                rules: {
                                    required: true,
                                },
                            },
                            {
                                component: 'date',
                                model: 'date_to',
                                label: 'date_to',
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
                        ],
                    },
                    {
                        label: 'purchases',
                        key: 'purchases',
                        inputs: [
                            {
                                component: 'date',
                                model: 'date_from',
                                label: 'date_from',
                                rules: {
                                    required: true,
                                },
                            },
                            {
                                component: 'date',
                                model: 'date_to',
                                label: 'date_to',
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
                        ],
                    },

                ]
            }
        },
        methods: {
            extract([beg, end]) {
                const matcher = new RegExp(`${beg}(.*?)${end}`, 'gm');
                const normalise = (str) => str.slice(beg.length, end.length * -1);
                return function (str) {
                    return str.match(matcher).map(normalise);
                }
            },
            updateForm(formKey, model, value) {
                console.log('updateForm', formKey, model, value);
                if (this[formKey])
                    this.$set(this[formKey], model, value);
                else {
                    let form = {};
                    form[model] = value;
                    this[formKey] = form;
                }

                console.log('updateForm', this[formKey]);
            },
            submit(report) {
                let _this = this;
                _this[`${report.key}_loading`] = true;
                _this.request(
                    report.endPoint,
                    _this[report.key],
                    function ({data}) {
                        console.log('response response', data.data)

                        window.open(data.data.link);

                    },
                    function ({data}) {

                    },
                    function () {
                        // _this[`${report.key}_loading`] = false;
                    }
                )
            },
            isLoading(report) {
                return this[`${report.key}_loading`];
            }
        },
        mounted() {
            let _this = this;
            _this.$root.$on('form-changes', function (model, value) {
                let formKey = _this.extract(["@@", "@@"])(model).toString();
                _this.updateForm(formKey, model.replace(`@@${formKey}@@`, ""), value);
            });
        },
        computed: {
            computedReports() {
                let _this = this;
                return _.map(_this.reports, function (report) {
                    report.inputs = _.map(JSON.parse(JSON.stringify(report.inputs)), function (input) {
                        input.model = `@@${report.key}@@${input.model}`;
                        return input;
                    });
                    report.endPoint = _this.route(`report.${report.key}`);
                    return report;
                })
            }
        }
    };
</script>

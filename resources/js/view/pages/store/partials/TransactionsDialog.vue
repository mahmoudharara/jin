<template>
    <v-dialog v-model="transactionsDialog" scrollable max-width="500px">

        <v-card>
            <v-card-title>{{__trans('add_item')}}</v-card-title>
            <v-divider></v-divider>
            <v-card-text style="height: 400px;">
                <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                    <c-form :hideButtons="true" :submit_loading="is_form_loading"
                            :valid="valid" :inputs="inputs"
                            inputsContainerClass="" @change="updateForm"
                            :oldValue="oldValue">
                        <validation-watcher :valid="valid"
                                            @validationObserver="validationObserver"
                                            @onValidChanged="onValidChanged"/>
                    </c-form>
                </ValidationObserver>
            </v-card-text>
            <v-divider></v-divider>
            <v-card-actions>
                <v-btn color="blue darken-1" text @click="transactionsDialog = false">
                    {{__trans('close')}}
                </v-btn>
                <v-btn :loading="is_form_loading" color="blue darken-1" text @click="validate().then(formSubmit)">
                    {{__trans('submit')}}
                </v-btn>
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>
    import {formBuilder} from '@/mixins'

    export default {
        mixins: [formBuilder],
        data() {
            return {
                item: null,
                resource: 'storeItemTransaction',
                transactionsDialog: false,
                is_form_loading: false,
                inputs: [
                    {
                        component: 'tree',
                        model: 'transaction_type_id',
                        label: 'transactions.type',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {route: 'storeItemTransaction.types'},
                        rules: {
                            required: true,
                        },
                    },
                    {
                        label: 'amount',
                        model: 'amount',
                        inputType: 'number',
                        component: 'input',
                        rules: {
                            required: true,
                        },

                    },
                    {
                        label: 'price',
                        model: 'price',
                        inputType: 'number',
                        component: 'input',
                        rules: {
                            required: true,
                        },
                    },
                    {
                        component: 'tree',
                        model: 'to_location_id',
                        label: 'to_location',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {route: 'location.index', params: {no_pagination: true}},
                        rules: {
                            required: true,
                        }
                    },

                    {

                        label: 'note',
                        model: 'note',
                        rows: '4',
                        component: 'text-area',
                        rules: {
                            required: false,
                        },
                    },

                ],

            }
        },
        methods: {
            onCreated() {
                let _this = this;
                this.openDialogWatcher();
                this.endPoint = this.route('storeItemTransaction.store');
                _this.findByModel(_this.inputs, 'price').hide = true;
                _this.findByModel(_this.inputs, 'to_location_id').hide = true;

                this.listenFormChanges(function (model, value) {
                    if (model !== 'transaction_type_id')
                        return;

                    _this.findByModel(_this.inputs, 'price').hide = parseInt(value) !== 3;
                    _this.findByModel(_this.inputs, 'to_location_id').hide = parseInt(value) !== 1;

                });
                console.log('...this.$route.query', this.$route.query)
            },

            openDialogWatcher() {
                let _this = this;

                _this.findByModel(_this.inputs, 'amount').value = 100;
                _this.$root.$on('item-transaction-dialog', function (item) {
                    _this.$set(_this, 'oldValue', {
                        transaction_type_id:null,
                        amount:null,
                        price:null,
                        note:null,
                    });
                    _this.transactionsDialog = true;
                    console.log('transaction-dialog', item);
                });
            },
            passingRequestData() {
                return {
                    // item_id: this.__getId,
                    // transaction_type_id: 4,
                    ...this.form,
                    ...this.$route.params
                };
            },
            successSubmit() {
                let _this = this;
                _this.transactionsDialog = false;


                this.$root.$emit('reload-table', this.resource);
                this.resetForm();

            },

        },
        computed: {
            __getId() {
                return this.item && this.item.id ? this.item.id : null;
            }
        }


    };
</script>


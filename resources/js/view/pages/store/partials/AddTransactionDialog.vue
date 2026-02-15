<template>
    <v-dialog v-model="addTranslateDialog" scrollable max-width="500px">

        <v-card>
            <v-card-title>{{__trans('add_item')}}</v-card-title>
            <v-divider></v-divider>
            <v-card-text style="height: 200px;">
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
                <v-btn color="blue darken-1" text @click="addTranslateDialog = false">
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
                resource: 'storeItem',
                addTranslateDialog: false,
                is_form_loading: false,
                inputs: [
                    {
                        label: 'amount',
                        model: 'amount',
                        inputType: 'number',
                        component: 'input',
                    },
                    {
                        label: 'price',
                        model: 'price',
                        inputType: 'number',
                        component: 'input',
                    },

                ],

            }
        },
        methods: {
            onCreated() {
                this.openDialogWatcher();
                this.endPoint = this.route('storeItemTransaction.store');

            },
            openDialogWatcher() {

                let _this = this;
                _this.$root.$on('transaction-dialog', function (item) {
                    _this.$set(_this,'oldValue',{
                        amount : null ,
                        price : null
                    })
                    _this.addTranslateDialog = true;
                    _this.item = item;
                    console.log('transaction-dialog', item, _this.oldValue);

                });
            },
            passingRequestData() {
                return {
                    item_id: this.__getId,
                    transaction_type_id: 4,
                    ...this.form,
                    ...this.$route.query
                };
            },
            successSubmit() {
                this.addTranslateDialog = false;

                this.$root.$emit('reload-table', this.resource);
                this.resetForm();
                this.oldValue = Object.assign({}, {});
            },
        },
        computed: {
            __getId() {
                return this.item && this.item.id ? this.item.id : null;
            }
        }


    };
</script>


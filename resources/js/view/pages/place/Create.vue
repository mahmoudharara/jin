<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle">
                    <template v-slot:preview>
                        <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                            <c-form :submit_loading="is_form_loading" :valid="valid" :inputs="inputs"
                                    @change="updateForm" :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                <!--<template v-slot:[`input.delivery_prices`]="{properties}">-->

                                <!--</template>-->
                                <validation-watcher :valid="valid" @validationObserver="validationObserver"
                                                    @onValidChanged="onValidChanged"/>
                            </c-form>
                        </ValidationObserver>
                    </template>
                </KTCodePreview>
            </div>
        </div>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import inputs from './partials/inputs';
    import {formBuilder} from "../../../mixins";

    export default {
        mixins: [formBuilder],
        data() {
            return {
                form: {
                    delivery: {
                        today: [
                            {
                                id: 0,
                                value: ''
                            },
                        ],
                        tomorrow: [
                            {
                                id: 0,
                                value: ''
                            }
                        ]
                    }
                },
                items: [],
                inputs,
                redirect_to: {name: 'place.all'},
                resource: 'location',
                title_key: 'name_ar'
            }
        },
        methods: {
            onCreated() {
                console.log('form[properties.model]', this.form.delivery.tomorrow[0]['id']);
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);
                let _this = this;

                let close_text =  this.findInput(this.inputs, 'close_text');
                let working_to =  this.findInput(this.inputs, 'working_to');
                let working_from =  this.findInput(this.inputs, 'working_from');
                let error_coefficient =  this.findInput(this.inputs, 'error_coefficient');


                let branchId =  this.findInput(this.inputs, 'branch_id_arp');//.hide = true;
                this.$set(branchId , 'hide' ,true )
                this.$set(close_text , 'hide' ,true )
                this.$set(working_from , 'hide' ,true )
                this.$set(working_to , 'hide' ,true )
                this.$set(error_coefficient , 'hide' ,true )
                this.listenFormChanges(function (model, value) {
                    if (model === 'connect_with_arp' ){
                        let object =  this.findInput(this.inputs, 'branch_id_arp');
                        this.$set(object , 'hide' ,parseInt(value) !== 1 )
                    }
                    else if (model === 'is_determine_working_hours'){
                        let close_text =  this.findInput(this.inputs, 'close_text');
                        let working_to =  this.findInput(this.inputs, 'working_to');
                        let working_from =  this.findInput(this.inputs, 'working_from');

                        this.$set(close_text , 'hide' ,parseInt(value) !== 1 )
                        this.$set(working_to , 'hide' ,parseInt(value) !== 1 )
                        this.$set(working_from , 'hide' ,parseInt(value) !== 1 )
                    }

                    else if (model === 'connect_with_sulala_moll'){
                        let error_coefficient =  this.findInput(this.inputs, 'error_coefficient');
                        this.$set(error_coefficient , 'hide' ,parseInt(value) !== 1 )

                    }






                }.bind(this));


        },

            getChildren(item) {
                // console.log('getChildren' , item);
                return item && item.children ? item.children : [];
            },
            fetchWorkingTimes() {
                let _this = this;
                _this.request(
                    _this.route('location.working_times', _this.$route.params.id ? _this.$route.params.id : 0),
                    {},
                    function ({data}) {
                        console.log('fetchWorkingTimes', _this.items);
                        _this.form.delivery = {
                            today: _.map(data.data[0].children, function (item) {
                                return {
                                    id: 0,
                                    value: ''
                                }
                            }),
                            tomorrow: _.map(data.data[1].children, function (item) {
                                return {
                                    id: 0,
                                    value: ''
                                }
                            })
                        };
                        _this.items = data.data;

                    },
                    function ({data}) {

                    },
                    function () {

                    }
                );
            },
            afterFetch({data}) {
                /* @Todo, you can override the method then customize it as you want */
                // data.data.delivery
                let response = data.data;
                let _this = this;
                let delivery = {
                    today: _.map(_this.items[0].children, function (item) {
                        let newItem = _.find(response.delivery.today, function (fetchedItem) {
                            return fetchedItem.id === item.id;
                        });
                        return newItem ? newItem : {
                            id: 0,
                            value: ''
                        }
                    }),
                    tomorrow: _.map(_this.items[1].children, function (item) {
                        let newItem = _.find(response.delivery.tomorrow, function (fetchedItem) {
                            return fetchedItem.id === item.id;
                        });
                        return newItem ? newItem : {
                            id: 0,
                            value: ''
                        }
                    }),
                };
                console.log('afterFetch',response.delivery.today, response.delivery.tomorrow, delivery);


                this.$set(this.form, 'delivery', delivery);

            },
        },
        computed: {
            computedDeliveryItems() {
                let _this = this;
                return _.map(_this.items, function (item) {
                    item.name = _this.__trans(item.name);
                    return item
                });
            }
        }
    };
</script>
<style>
    .nested-checkbox {
        margin-right: 10%;
    }

    .nested-checkbox .col-form-label {
        margin-top: 5px;
    }
</style>

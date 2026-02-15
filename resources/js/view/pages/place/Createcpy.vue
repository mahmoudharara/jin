<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle">
                    <template v-slot:preview>
                        <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                            <c-form :submit_loading="is_form_loading" :valid="valid" :inputs="inputs"
                                    @change="updateForm" :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                <template v-slot:[`input.delivery`]="{properties}">
                                    <v-expansion-panels  focusable multiple>
                                        <v-expansion-panel v-for="(item,i) in computedDeliveryItems" :key="i">
                                            <v-expansion-panel-header>
                                                <v-checkbox :key="`${item.name}_${i}_child`"
                                                            v-model="form[properties.model][item.key]"
                                                            :value="item.key"
                                                            color="green">
                                                    <template v-slot:label>
                                                        {{ item.name }}
                                                    </template>
                                                </v-checkbox>
                                            </v-expansion-panel-header>
                                            <v-expansion-panel-content>
                                                <v-checkbox v-for="(nested,index) in getChildren(item)"
                                                            class="nested-checkbox" :key="`${nested.name}_child`"
                                                            v-model="form[properties.model][item.key][index]['id']"
                                                            :value="nested.id"
                                                            color="green">
                                                    <template v-slot:label>
                                                        <b-form-group style="width: 100%" :label="nested.time" :label-cols="4" label-cols-lg="2">
                                                            <b-form-input v-on:click.stop
                                                                          v-model="form[properties.model][item.key][index].value"
                                                                          :disabled="!(form[properties.model][item.key][index]['id'])"
                                                                          :key="`${nested.name}_child_input`"></b-form-input>
                                                        </b-form-group>
                                                    </template>
                                                </v-checkbox>
                                            </v-expansion-panel-content>
                                        </v-expansion-panel>
                                    </v-expansion-panels>
                                </template>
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
                // form: {
                //     delivery: {
                //         today: [
                //             {
                //                 id: 0,
                //                 value: ''
                //             },
                //         ],
                //         tomorrow: [
                //             {
                //                 id: 0,
                //                 value: ''
                //             }
                //         ]
                //     }
                // },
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
                this.fetchWorkingTimes()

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
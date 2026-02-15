<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="validation"
                        v-slot="{ invalid , errors , validated}">

        <tree-field ref="places" :properties="__options" :validation="__options.rules" :oldValue="pricesOldValue"></tree-field>
        <div class="row">
            <v-card width="100%" class="places-card">
                <v-list-item two-line v-for="(item ,index) in selected_items" :key="`item_list_${index}`">
                    <v-list-item-content>
                        <v-list-item-title>{{__getName(item)}}</v-list-item-title>
                        <v-list-item-subtitle>
                            <div class="row">
                                <div class="col-md-6">
                                    <b-form-input :disabled="isDisypled(item)" v-model="prices[item]" :placeholder="__trans('price')"/>
                                </div>
                                <div class="col-md-6">
                                    <b-form-input :disabled="isDisypled(item)" v-model="discount_prices[item]" :placeholder="__trans('discount_price')"/>
                                </div>
                            </div>
                        </v-list-item-subtitle>
                        <v-divider :key="index"></v-divider>
                    </v-list-item-content>
                </v-list-item>
            </v-card>
        </div>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../../mixins/fields'
    import {mapActions, mapState} from "vuex";
    import * as _ from "lodash";

    export default {
        name: "InputField",
        mixins: [input],
        data: () => ({
            input: null,
            pricesOldValue: {},
            selected_items: [],
            prices: [],
            discount_prices: [],
        }),
        methods: {
            parsingOldValue(oldValue) {

                let _this = this;
                _this.pricesOldValue = {
                    selected_items: _.map(oldValue.prices, function (itemPrice) {
                        return itemPrice && itemPrice.location_id ? itemPrice.location_id : undefined;
                    })
                };
                console.log('_this.pricesOldValue',_this.pricesOldValue);
                let prices = [];
                let discount_prices = [];
                _.forEach(oldValue.prices, function (itemPrice) {
                    prices[itemPrice.location_id] = itemPrice.price;
                    discount_prices[itemPrice.location_id] = itemPrice.discount_price;
                });

                _this.$set(_this, 'prices', prices);
                _this.$set(_this, 'discount_prices', discount_prices);

                return {};
                // return oldValue;
            },
            __getName(id) {
                console.log('sssssss',id)
                let temp = this.__find(id);
                console.log('test',temp)
                return temp ? temp.locale_name : 'Test';
            },
            __getOptions(id) {
                let temp = this.__find(id);
                console.log('__getOptions', temp);
                return temp ? _.map(temp.children, function (child) {
                    child.text = child.locale_name;
                    return child;
                }) : [];
            },
            isDisypled(item){
                let temp = this.__find(item);
                return temp?.connect_with_sulala_moll===1
            },
            __find(id) {
                console.log('error',this.locations)

                let _this = this;
                return _.find(_this.locations, function (item) {
                    console.log('error1',id,item.id)
                    return item.id === id;
                })
            },
            computedLocationPrices(newVal) {

                newVal = newVal || this.selected_items;

                let array = [];
                let _this = this;
                _.forEach(newVal, function (value) {
                    if (value)
                        array.push({
                            'location_id': value,
                            'price': _this.prices && _this.prices[value] ? _this.prices[value] : '',
                            'discount_price': _this.discount_prices && _this.discount_prices[value] ? _this.discount_prices[value] : '',
                        });
                });

                return array;
            },
            onSelectChange() {
                this.$commit(this.computedLocationPrices());
            },
            onInputCreated() {
                let _this = this;
                _this.getLocations();

                _this.$root.$on('form-changes', function (model, value) {
                    if (model !== 'selected_items')
                        return;

                    _this.selected_items = value;
                })
            },
            ...mapActions('setting', ['getLocations']),
        },
        watch: {
            selected_items: function (newVal) {
                console.log('selected_items_', newVal);
                this.$commit(this.computedLocationPrices(newVal));


            },
            __getName:{
                deep: true,

                // We have to move our method to a handler field
                handler: function (newVal) {

                    this.$commit(this.__getName(newVal));
                }
            },
            __getOptions:{
                deep: true,

                // We have to move our method to a handler field
                handler: function (newVal) {

                    this.$commit(this.__getOptions(newVal));
                }
            },

            prices: {
                // This will let Vue know to look inside the array
                deep: true,

                // We have to move our method to a handler field
                handler: function (newVal) {

                    this.$commit(this.computedLocationPrices());
                }
            },
            discount_prices: {
                // This will let Vue know to look inside the array
                deep: true,

                // We have to move our method to a handler field
                handler: function (newVal) {
                    this.$commit(this.computedLocationPrices());
                }
            },

        },
        computed: {

            __options() {
                return {
                    model: 'selected_items',
                    label: 'location',
                    option_name: 'locale_name',
                    option_value: 'id',
                    "search-nested": true,
                    endPoint: {route: 'location.index', params: {no_pagination: true}},
                    rules: {
                        required: false,
                    },
                    // model: 'selected_items',
                    // label: 'location.name',
                    // option_name: 'locale_name',
                    // "search-nested": true,
                    // "flatten-search-results": true,
                    // "value-consists-of": "BRANCH_PRIORITY",
                    // normalizer: function (node) {
                    //     console.log('normalizer normalizer', node);
                    //     return {
                    //         id: node.id,
                    //         label: node.locale_name,
                    //         children: null
                    //     }
                    // },
                    // vuex: {
                    //     module: 'setting',
                    //     getter: 'getLocations',
                    //     filter: function (options) {
                    //         return options;
                    //     },
                    // },
                    // // options: this.locations,
                    // // endPoint: {name: 'location.index', params: {no_pagination: true}},
                    // rules: {
                    //     required: false,
                    // }
                }
            },
            ...mapState({
                locations: state => state.setting.locations,
            }),
        }
    }
</script>

<style>
    .input-error {
        border: 0.8px solid #fd397a;
        border-radius: 5px;
    }

    .invalid-feedback {
        display: block !important;
    }

    .vue-treeselect__control {
        display: contents !important;
    }

    .vue-treeselect__placeholder, .vue-treeselect__single-value {
        line-height: 22px !important;
    }

    .no-padding-group {
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }


    .places-card.v-card.v-sheet.theme--light {
        top: 28px;
        right: 10px;
        width: 97% !important;
    }
    .v-application--is-ltr .v-expansion-panel-header__icon {
        margin-left: auto;
        padding: 30px;
    }
</style>

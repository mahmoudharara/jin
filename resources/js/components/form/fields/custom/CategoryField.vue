<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="validation"
                        v-slot="{ invalid , errors , validated}">

        <tree-field :properties="categoryOptions" :validation="categoryOptions.rules"
                    :oldValue="categoryOldValue"></tree-field>
        <div class="row">
            <b-form-group v-for="(category ,index) in selected_categories" :label="__getName(category)"
                          class="col-md-12 no-padding-group" :label-for="`form_group_${index}`"
                          :key="`form_group_${index}`"
                          label-cols="4" label-cols-lg="4">

                <select2 v-model="sub_categories[`${category}`]" :options="__getOptions(category)"
                         @input="onSelectChange" @change="onSelectChange"></select2>

                <!--<b-form-select v-model="sub_categories[`${category}`]"-->
                <!--:options="__getOptions(category)"-->
                <!--value-field="id"-->
                <!--text-field="locale_name"-->
                <!--disabled-field="notEnabled"-->
                <!--@change="onSelectChange"-->
                <!--&gt;</b-form-select>-->

                <!--<component :is="`${input.component}-field`" :properties="input" :oldValue="oldValue"-->
                <!--:key="`input_${index}`"></component>-->
            </b-form-group>


        </div>

        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../../mixins/fields'
    import {mapActions, mapState} from "vuex";

    export default {
        name: "InputField",
        mixins: [input],
        data: () => ({
            input: null,
            categoryOldValue: {},
            selected_categories: [],
            sub_categories: [],
            categoryOptions: {
                model: 'selected_categories',
                label: 'category.name',
                option_name: 'locale_name',
                "search-nested": true,
                "flatten-search-results": true,
                "value-consists-of": "BRANCH_PRIORITY",
                normalizer: function (node) {
                    console.log('normalizer normalizer', node);
                    return {
                        id: node.id,
                        label: node.locale_name,
                        children: null
                    }
                },
                vuex: {
                    module: 'setting',
                    getter: 'getCategories',
                    filter: function (options) {
                        return options;
                    },
                },
                rules: {
                    required: true,
                }
            }
        }),
        methods: {
            parsingOldValue(oldValue) {
                let _this = this;
                _this.categoryOldValue = {
                    selected_categories: _.map(oldValue.categories, function (category) {
                        return category && category.category_id ? category.category_id : undefined;
                    })
                };
                let sub_categories = [];
                _.forEach(oldValue.categories, function (category) {
                    sub_categories[category.category_id] = category.sub_category_id;
                });
                _this.$set(_this, 'sub_categories', sub_categories);
                return oldValue;
            },
            __getName(id) {
                let temp = this.__find(id);
                return temp ? temp.locale_name : '';
            },
            __getOptions(id) {
                let _this = this;
                let temp = this.__find(id);
                console.log('__getOptions', temp);
                return temp ? _.map(temp.children, function (child) {
                    child.text = child.locale_name ? child.locale_name : _this.__trans('untitled');
                    return child;
                }) : [];
            },
            __find(id) {
                let _this = this;
                return _.find(_this.categories, function (category) {
                    return category.id === id;
                })
            },
            computedSubCategories(newVal) {
                newVal = newVal || this.selected_categories;
                let array = [];
                let _this = this;
                _.forEach(newVal, function (value) {
                    if (value)
                        array.push({
                            'category_id': value,
                            'sub_category_id': _this.sub_categories && _this.sub_categories[value],
                        });
                });
                return array;
            },
            onSelectChange() {
                this.$commit(this.computedSubCategories());
            },
            onInputCreated() {
                let _this = this;
                _this.getCategories();

                _this.$root.$on('form-changes', function (model, value) {
                    if (model !== 'selected_categories')
                        return;

                    _this.selected_categories = value;
                })
            },
            ...mapActions('setting', ['getCategories']),
        },
        watch: {
            selected_categories: function (newVal) {
                console.log('selected_categories 3333', newVal);
                this.$commit(this.computedSubCategories(newVal));

            },
            sub_categories: {
                // This will let Vue know to look inside the array
                deep: true,

                // We have to move our method to a handler field
                handler: function (newVal) {
                    this.$commit(this.computedSubCategories());
                }
            },
        },
        computed: {
            ...mapState({
                categories: state => state.setting.categories,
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
</style>

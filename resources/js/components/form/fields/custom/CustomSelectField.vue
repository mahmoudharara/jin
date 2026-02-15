<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="validation"
                        v-slot="{ invalid , errors , validated}">

        <tree-field :properties="selectProps" :validation="selectProps.rules" ref="$select"
                    :oldValue="categoryOldValue"></tree-field>
        <div class="row">
            <b-form-group v-for="(item ,index) in selected_items" :label="__getName(item)"
                          class="col-md-12 no-padding-group" :label-for="`form_group_${index}`"
                          :key="`form_group_${index}`"
                          label-cols="4" label-cols-lg="4">


                <component v-for="(input , inputIndex) in nestedInputs(item,index)"
                           :key="`input_${inputIndex}`" :is="`${input.component}-field`" :properties="input"
                       :id="`input_${inputIndex}`"    :validation="input.rules"
                           :oldValue="{}"
                ></component>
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
            selected_items: [],
            sub_categories: [],
            __data: [],
            DELIMITER: '$$'
        }),
        methods: {
            nestedInputs(item, index) {
                let _this = this;
                if (!_this.properties || !_this.properties.inputs)
                    return [];

                return _.map(JSON.parse(JSON.stringify(this.properties.inputs)), function (input) {
                    input.model = `${input.model}${_this.DELIMITER}${item}${_this.DELIMITER}${index}`;
                    return input;
                });
            },
            parsingOldValue(oldValue) {
                let _this = this;
                _this.categoryOldValue = {
                    selected_items: _.map(oldValue.categories, function (category) {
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
                let temp = this.__find(id);
                console.log('__getOptions', temp);
                return temp ? temp.children : [];
            },
            __find(id) {
                let _this = this;
                return _.find(_this.$refs.$select.optionsData, function (category) {
                    return category.id === id;
                })
            },
            computedSubCategories(newVal) {
                newVal = newVal || this.selected_items;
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
                console.log('nestedInputs', _this.nestedInputs);

                _this.$root.$on('form-changes', function (model, value) {
                    if (model.includes(_this.DELIMITER))
                        _this.__update(model, value);

                    if (model !== _this.selectProps.model)
                        return;

                    _this.selected_items = value;
                })
            },
            __update(model, value) {

                console.log('__update', this.__getIndex(model), this.__getAttributeName(model), value);

                if (value instanceof Object)
                    value = value.id;

                // if (this.__data[this.__getIndex(model)])
                //     return this.$set(this.__data[this.__getIndex(model)], this.__getAttributeName(model), value);

                let data = Object.assign({}, this.__data && this.__data[parseInt(this.__getIndex(model))] ? this.__data[parseInt(this.__getIndex(model))] : {});
                data[this.__getParentAttributeName()] = this.__getParentID(model);
                data[this.__getAttributeName(model)] = value;
                console.log('__getParentAttributeName', model, this.__getIndex(model), data);

                if (!this.__data || !this.__data.length === 0)
                    this.__data = [];

                this.__data[parseInt(this.__getIndex(model))] = data;
                // this.$set(this.__data, parseInt(this.__getIndex(model)), data);
                // this.__data.push(data) ;
                //
                // return this.$set(this.__data[this.__getIndex(model)], this.__getAttributeName(model), value);

                // this.__data[this.__getIndex(model)][this.__getAttributeName(model)] = value;
            },
            __getIndex(model) {
                return model.split(this.DELIMITER)[2];
            },
            __getParentID(model) {
                return model.split(this.DELIMITER)[1];
            },
            __getAttributeName(model) {
                return model.split(this.DELIMITER)[0];
            },
            __getParentAttributeName() {
                return this.selectProps.model;
            },
            ...mapActions('setting', ['getCategories']),
        },
        watch: {
            __data: function (newVal) {
                console.log('__data ', newVal);
            },
            selected_items: function (newVal) {
                console.log('selected_items 3333', newVal);
                // this.$commit(this.computedSubCategories(newVal));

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
            selectProps: function () {
                return this.properties && this.properties.selectProps ? this.properties.selectProps : {};
            },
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

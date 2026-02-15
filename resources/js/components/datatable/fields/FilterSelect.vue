<template>
    <!--<select class="form-control" @input="onChange($event , attributes)" v-bind="attributes" v-model="selectValue">-->
        <!--<option value="">{{$t('select option')}} ...</option>-->
        <!--<option :value="option.id" v-for="(option , index) in computedOptions" :key="`option_${index}`">-->
            <!--{{option.text}}-->
        <!--</option>-->
    <!--</select>-->

    <!--<select2 v-model="selectValue" :options="computedOptions" v-bind="attributes" @input="onChange($event , attributes)"-->
    <!--@change="onChange($event , attributes)"></select2>-->
    <tree-field :old-value="{}" :properties="componentAttributes"></tree-field>
</template>

<script>
    import {mapActions} from "vuex";

    export default {
        name: "select",
        props: {
            attributes: {
                required: false,
                type: Object
            }
        },
        data() {
            return {
                options_: [],
                filtered_options: [],
                localAttributes_: this.attributes,
                selectValue: null,
            }
        },
        methods: {
            onChange(event, attributes) {
                this.$emit('input', this.selectValue, attributes)
            },
            optionsHandler() {
                console.log('attributes', this.attributes)
                let endPoint = this.attributes.options;
                if (endPoint.vuex) {
                    this.loadVuex();
                }
            },
            loadVuex(options) {
                if (options.end_point) {
                    this[options.end_point]();
                }
                // eval('this.' + options.end_point + '()');
                // console.log('statess', this.$store.state.setting.constants)
                let result = this.$store.getters[options.getter]; //eval('this.$store.getters["' + options.getter + '"]');
                console.log('resultOfSelect', result)
                if (!options.condition)
                    return result;
                return result.filter((item) => {
                    let condition = options.condition.replace('{item}', 'item')
                    // console.log('item.parent_id', item.parent_id)
                    if (item.hasOwnProperty('parent_id'))
                        return eval(condition) && item.parent_id !== null;
                    else
                        return eval(condition)
                })

            },
            loadBackEndOptions(options) {
                let link = this.route(this.__endPoint.route);
                let params = {
                    params: this.__endPoint.params
                }
                this.request(link, params, function ({data}) {
                    let options_ = data.data;
                    if (!(data.data instanceof Array)) {
                        options_ = data.data.data
                    }
                    this.options_ = options_;
                    // if (options.condition) {
                    //     this.options_ = options_.filter((item) => {
                    //         let condition = options.condition.replace('{item}', 'item')
                    //         if (item.hasOwnProperty('parent_id'))
                    //             return eval(condition) && item.parent_id !== null;
                    //         else
                    //             return eval(condition)
                    //
                    //     })
                    // }
                    // if (this.__attributes.field_text)
                    //     this.optionText = this.__attributes.field_text
                }.bind(this))

            },
            /**
             * append Vuex's actions with this instance
             * @author Amr
             */
            ...mapActions('setting', ['getCountries', 'fetchCities', 'getConstants']),
        },
        created() {
            // this.getConstants();
            let options = this.__attributes.options;
            if (this.vueX) {
                this.options_ = this.loadVuex(options);
                return;
            }
            if (this.__endPoint) {
                this.loadBackEndOptions();
                return;
            }

            this.options_ = options;
            // console.log('routess', this.attributes)
            // this.route('',);
        },
        mounted() {
            console.log('attributes', this.attributes)
            let _this = this;
            this.$root.$on('form-changes', function (model, value) {
                if (model !== _this.attributes.filter_name)
                    return;

                _this.selectValue = value;
                _this.$emit('input', _this.selectValue, _this.attributes)


            });
        },
        computed: {
            optionValue() {
                return this.attributes.options && this.attributes.options.value ? this.attributes.options.value : 'id'
            },
            optionText() {
                return this.__attributes.field_text ? this.__attributes.field_text : 'locale_name'
            },
            vueX() {
                return this.attributes && this.attributes.vuex ? this.attributes.vuex : null
            },
            __endPoint() {
                return this.__attributes && this.__attributes.end_point ? this.__attributes.end_point : null
            },
            __attributes() {
                return this.attributes.attributes ? {
                    ...this.attributes.attributes,
                } : {};
            },
            componentAttributes() {
                return {
                    component: 'tree',
                    model: this.attributes.filter_name,
                    label: this.attributes.label,
                    option_name: 'text',
                    option_value: 'id',
                    options: this.computedOptions,
                    multiple: false,
                    ...this.attributes
                }
            },
            computedOptions() {
                let _this = this;
                let options = [];
                if (_this.attributes.has_filtered_options)
                    _.map(this.filtered_options, function (option) {
                        options.push({
                            id: option[_this.optionValue],
                            text: _this.__trans(option[_this.optionText]),
                        })
                    });
                else
                    _.map(this.options_, function (option) {
                        options.push({
                            id: option[_this.optionValue],
                            text: _this.__trans(option[_this.optionText]),
                        })
                    });
                return options;
            }
        },
        watch: {
            selectValue: function (val, oldVal) {
                this.$emit('input', val, this.attributes)
            },
        }
    }
</script>

<style scoped>

</style>
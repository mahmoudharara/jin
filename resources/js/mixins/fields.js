import * as _ from "lodash";

let vuex = {
    methods: {
        // $emitChanges() {
        //     let $emitValue = this.properties.push_object ? this.fullObject : this.input;
        //     if ($emitValue !== null)
        //         this.$root.$emit('form-changes', this.properties.model, $emitValue);
        //
        //     this.$emit('change', this.fullObject);
        // },
        __findSelectOption(model, value, options) {
            if (options && options.length == 0) {
                throw null;
            }
            return _.find(options, (item) => {
                return item[model] === value;
            })
        },
        /**
         * this method is used to return the initialized
         * value if properties don't have any
         * just throw exception with null value
         *
         * @author WeSSaM
         */
        __getTheDefaultValue() {
            if (this.oldValue.hasOwnProperty(this.properties.model))
                return this.oldValue[this.properties.model];
            else if (this.properties.hasOwnProperty('value'))
                return this.properties.value;
            else
                throw null;
        },
        /**
         * this function is used to set the first element
         * as a default value for the select
         * @author WeSSaM
         */
        __setDefaultOption(options) {
            try {
                /**
                 * searchedModel: object's attribute user has provided
                 * to make select deal with
                 *
                 * searchedValue: the value of object's attribute component
                 * looks for
                 *
                 * @note: if __findSelectOption throws exception means that there
                 * is no initialized value
                 * @type {default.computed.option_value|(function(): *)}
                 */
                let searchedModel = this.option_value
                let searchedValue = this.__getTheDefaultValue();
                this.input = this.__findSelectOption(searchedModel, searchedValue, options)[searchedModel];
            } catch (e) {
                // if (options && options.length > 0 && options[0].hasOwnProperty(this.optionValue))
                //     this.input = (this.input) ? this.input : options[0][this.option_value];
            }
        },
        /**
         * this function is used to
         * remove the attributes may object owns
         * which 'cause Json circular error
         *
         * @param options
         * @return {*}
         * @private
         * @author WeSSaM
         */
        sanitize(options) {
            // by pass the next operations if array has no elements
            if (!options || options.length === 0)
                return options;
            // walk through the elements
            options.forEach((item) => {
                delete item.parent; /* remove this attribute because it has no effect on the options */
                delete item.children  /* remove this attribute my 'cause problems to the for sibmiting operation*/;
            });
            return options;
        },
        isNumber(n) {
            /**
             * check if parameter is number or string
             * using regex test
             * @param n
             * @return {*}
             * @private
             * @author WeSSaM
             */
            return /^-?[\d.]+(?:e-?\d+)?$/.test(n);
        }

    },
    computed: {
        fullObject: function () {
            let _this = this;
            if (this.optionsData && this.optionsData.length === 0) {
                // return (this.field === 'select' || this.field === 'ajax-select') && !this.oldValue[this.field] instanceof Object ?
                //     {id: this.oldValue[this.field]} : this.oldValue[this.field]

                // console.log('this.oldValue[this.field]', this.field, this.oldValue[this.field]);
                if ((_this.properties.component === 'select' || _this.properties.component === 'ajax-select')
                    && this.oldValue && _this.isNumber(this.oldValue[this.field]))
                    return {id: this.oldValue[this.field]};

                return this.oldValue[this.field];
            }
            let object = _.find(this.optionsData, function (object) {
                return object[_this.optionValue] === _this.input;
            });
            //@todo here to test
            console.log('parsing-old-value-' + this.field, this.field, object, this.input, this.options)

            return (object && Object.keys(object).length) ? object : {};
        },
        optionsData: function () {
            let options = this.properties.options;
            let _this = this;

            if (this.properties.async) {
                return []
            }

            /**
             * check if properties has End Point
             * if this condition true then options will be loaded after sending ajax request to this end point
             * @author WeSSaM
             */
            if (this.properties.hasOwnProperty('endPoint')) {
                options = this.options;
            }

            /**
             * check if properties has vuex object
             * if this condition true then options will be loaded from Vuex according to passed module
             * @author WeSSaM
             */
            if (this.properties.hasOwnProperty('vuex')) {
                if (this.properties.vuex.filter instanceof Function) {
                    options = this.properties.vuex.filter(this.$store.getters[this.getterPath]);
                    console.log('optionssss', this.$store.getters[this.getterPath]);

                } else {
                    /**
                     * filter options based on vuex params ( if there is no filter function in the object )
                     * @author WeSSaM
                     */
                    options = _.filter(this.$store.getters[this.getterPath], function (option) {
                        if (_this.properties.vuex.params) {
                            let filtered = true;
                            _.forEach(_this.properties.vuex.params, function (object, key) {
                                // console.log('_this.properties.vuex.params', object, key,option[key],option);
                                filtered = filtered && option[key] === object;
                            });
                            return filtered;
                        }
                        return true;
                    });
                }
            }
            /**
             * remove the unnecessary attributes
             * @author WeSSaM
             */
            // options = this.sanitize(options);
            /**
             * set the first element as the selected options
             * @author WeSSaM
             */
            console.log('optionssss', options);

            this.__setDefaultOption(options);

            if (_this.properties && _this.properties.translated_labels)
                return _.map(options, function (option) {
                    option[_this.optionName] = _this.__trans(option[_this.optionName]);
                    return option;
                });

            console.log('this.properties.filter', this.properties.filter, this.properties);
            if (this.properties.filter instanceof Function) {
                options = this.properties.filter(this.options, this);
            }

            return options;
        }
        ,

    }
};

let input = {
        props: {
            properties: {
                required: true,
            },
            validation: {
                required: false,
            },
            oldValue: {
                required: true,
            },
            rowData: {
                required: false
            }
        },
        created() {
            this.onInputCreated();
            this.onInputChanges();
            if (this.properties.endPoint)
                this.fetchOptions();
        },
        data() {
            return {
                input: null,
                options: [],
                is_loading: false
            }
        },
        watch: {
            "properties.endPoint": {
                handler(newVal) {
                    // alert('endpoint')
                    if (newVal)
                        this.fetchOptions();

                    console.log('endPoint endPoint', newVal)
                },
                deep: true
            },
            "rowData": function (val, oldVal) {
                console.log('rowData', val);
                // if (this.properies && this.properies.calculatedValue && this.properies.calculatedValue instanceof Function)
                //     return this.properies.calculatedValue(this.field, val);
            },
            'oldValue': {
                handler: function (val, oldVal) {
                    /**
                     * set the old value to the current input
                     * @author WeSSaM
                     */
                    console.log('parsingOldValue after', this.field, this.input);

                    if (this.component == 'multiselect')
                        console.log('MultiSelectField', this.field, val, val[this.field]);
                    if (!(val && val.hasOwnProperty(this.field)))
                        return;

                    this.input = this.parsingOldValue(val);
                },
                deep: true,
                immediate: true,
            },
            'input': {
                handler: function (val, oldVal) {
                    /**
                     * Here we emit the changes in the global instance to give
                     * the others the ability to listen to the select's changes
                     * @author WeSSaM
                     */
                    this.input = this.parsingInput(val);
                    this.touch();
                },
                deep: true,
                immediate: true
            }
        },
        methods: {
            $commit(data) {
                /**
                 * emit changes to root for the current field
                 * @author WeSSaM
                 */
                console.log('form-changes', this.field, data)
                this.$root.$emit('form-changes', this.field, data);
            },
            onInputChanges() {
                let _this = this;
                this.$root.$on('input-changed', function (input, value) {
                    if (input.model != _this.field)
                        return ;

                    this.input = value;
                    _this.$commit(value);


                });

            },
            hasOption(option) {
                /**
                 * check if this particular option has valid value
                 * invalid options won't be displayed
                 * @author WeSSaM
                 */
                return option.hasOwnProperty(this.optionValue);
            },
            touch() {
                /**
                 * commit computed input ( after processing ) to parents
                 * @author WeSSaM
                 */
                console.log('$commit', this.computedInput, this.field);
                this.$commit(this.computedInput);


            },
            async fetchOptions() {
                /**
                 * refresh options by sending new request to end point
                 * @author WeSSaM
                 */
                let _this = this;
                _this.is_loading = true;
                await _this.request(
                    _this.route(_this.properties.endPoint.route, _this.properties.endPoint.params),
                    {params: _this.properties.endPoint.params},
                    function (response) {
                        if (response.data.data.data != undefined)
                            _this.options = response.data.data.data;
                        else {
                            _this.options = response.data.data;
                        }
                        // Bus.$emit(_this.field + '-data-fetched');
                        if (_this.properties['value'] !== undefined) {
                            if (_this.oldValue[_this.properties.model] != undefined) {
                                _this.input = _this.oldValue[_this.properties.model];
                            }
                            if (_this.properties['value'] != undefined) {
                                _this.input = _this.properties['value'];
                            }
                            _this.options.forEach((item) => {
                                if (_this.oldValue[_this.properties.model] == item.id) {
                                    _this.input = item[_this.option_value];
                                }
                            })
                        }
                    },
                    function () {
                        _this.options = [];
                    },
                    function () {
                        _this.is_loading = false;
                    });
            },
            onInputCreated() {
                /* @Todo, you can override the method then customize it as you want */
            },
            parsingOldValue(val) {
                /* @Todo, you can override the method then customize it as you want */
                return (val[this.field] && val[this.field].hasOwnProperty(this.optionValue)) ? val[this.field][this.optionValue] : val[this.field];
            },
            parsingInput(val) {
                /* @Todo, you can override the method then customize it as you want */
                console.log('parsingInput', val);
                return val;
            },
            __onInputChanges() {

            }
        },
        computed: {
            computedInput: function () {
                /**
                 * preparing input to be committed
                 * @author WeSSaM
                 */
                switch (this.component) {
                    // case 'select' :
                    //     return this.fullObject;
                    default :
                        return this.input;
                }
            },
            placeholder: function () {
                /**
                 * return translated placeholder
                 * @author WeSSaM
                 */
                switch (this.component) {
                    case 'select' :
                    case 'multiselect' :
                    case 'ajax-select' :
                    case 'ajax-multiselect' :
                    case  'checkbox' :
                    case  'radio' :
                    case  'tree' :
                        return this.properties.placeholder ? this.$t(this.properties.placeholder) :
                            `${this.$t('select')} ${this.$t(this.properties.label)}`;
                    case 'attachment' :
                        return this.properties.placeholder ? this.$t(this.properties.placeholder) :
                            `${this.$t('choose')} ${this.$t(this.properties.label)}`;
                    default :
                        return this.properties.placeholder ? this.$t(this.properties.placeholder) :
                            `${this.$t('enter')} ${this.$t(this.properties.label)}`;

                }
            },
            rows: function () {

                return this.properties.rows ?? 3

            },

            component: function () {
                /**
                 * return the current component name
                 * @author WeSSaM
                 */
                return this.properties.component;
            },
            field: function () {
                /**
                 * return field name
                 * @author WeSSaM
                 */
                return this.properties.model;
            },
            optionName: function () {
                /**
                 * return the default option text key
                 * @author WeSSaM
                 */
                return (this.properties.option_name !== undefined) ? this.properties.option_name : 'name';
            },
            optionValue: function () {
                /**
                 * return the default option value key
                 * @author WeSSaM
                 */
                return (this.properties.option_value !== undefined) ? this.properties.option_value : 'id';
            },
            getterPath: function () {
                /**
                 * @return Vuex module path
                 * @author WeSSaM
                 */
                if (this.properties.vuex)
                    return `${this.properties.vuex.module}/${this.properties.vuex.getter}`;
                return '';
            },
            selectedValue: function () {
                /**
                 * @return current selected object
                 * @author WeSSaM
                 */
                return this.input.hasOwnProperty(this.optionValue) ? this.input[this.optionValue] : '';
            },
            isLoading: function () {
                /**
                 * @author WeSSaM
                 */
                return (!(this.optionsData.length > 0) || this.is_loading) &&
                    (this.properties.hasOwnProperty('is_loading') && this.properties.is_loading);
            }
        }
    }
;

export {
    vuex,
    input
};

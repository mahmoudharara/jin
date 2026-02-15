<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="validation"
                        v-slot="{ invalid , errors , validated}">
        <treeselect v-bind="properties" :placeholder="placeholder"
                    :class="{'form-control custom-treeselect' :true , 'is-invalid' : invalid && validated ,'cselect' : true}"
                    v-model="input" :multiple="isMultiple" :options="optionsData" :normalizer="normalizer"
                    :loadOptions="loadOptions" search-nested>
            <!--<div slot="value-label" slot-scope="{ node }">{{ node.raw[optionName] }}</div>-->

        </treeselect>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import TreeSelect, {ASYNC_SEARCH} from '@riophae/vue-treeselect'
    import '@riophae/vue-treeselect/dist/vue-treeselect.css'
    import {input, vuex} from "../../../mixins/fields";

    export default {
        name: "InputField",
        mixins: [input, vuex],
        components: {TreeSelect},
        data: () => ({
            input: null,
        }),
        methods: {
            // parsingInput(input){
            //     console.log('parsingInput',input);
            //   return input ;
            // },
            normalizer(node) {
                console.log('this.properties.normalizer',this.properties.normalizer)
                if (this.properties && this.properties.normalizer && this.properties.normalizer instanceof Function)
                    return this.properties.normalizer(node);

                return {
                    id: node[this.optionValue],
                    label: node[this.optionName],
                    children: node.children && node.children.length > 0  ? node.children : undefined,
                }
            },
            parsingOldValue(val) {
                // console.log('paaaaaarse', val, val[this.field]);
                if (!val[this.field])
                    return null;
                // if (val.hasOwnProperty(this.field) && val[this.field] && !(val[this.field] instanceof Array) && !(Number.isInteger(val[this.field]))) {
                //     // let oldValue = val[this.field] ? val[this.field] : [];
                //     // oldValue.push(val[this.field].id);
                //     return val[this.field].id
                //
                // }
                return (val[this.field] && val[this.field].hasOwnProperty(this.optionValue)) ? val[this.field][this.optionValue] : val[this.field];
            },
            /**
             * this method removes the empty
             * child from the object
             * @param options
             * @return {*[]|*}
             * @author WeSSaM
             */
            sanitizer(options) {
                if (!(options instanceof Array))
                    return options;
                return options.map(this.childrenMap);
            },
            /**
             *  check if the object's children array
             *  is empty or not
             *  if so remove it, otherwise
             *  call method again 'till removing
             *  the all empty children
             *
             * @param child
             * @return {*}
             * @author WeSSaM
             */
            removeEmptyChild(child) {
                if (!child.children || child.children.length == 0) {
                    delete child['children'];
                    return child;
                }
                child.children = child.children.map(this.childrenMap);
                return child;
            },
            /**
             * the body of removeEmptyChild and sanitizer
             * map function
             *
             * @param item
             */
            childrenMap: function (item) {
                return this.removeEmptyChild(item)
            },
            loadOptions: function ({action, searchQuery, callback}) {
                if (action === ASYNC_SEARCH) {
                    this.request(
                        this.route(this.properties.endPoint.route),
                        {
                            params: {...this.properties.endPoint.params, searchQuery}
                        },
                        function ({data}) {
                            callback(null, data.data)
                        },
                        function () {
                            callback(null, [])
                        }
                    );
                }
            },

        },
        computed: {
            isMultiple() {
                return this.properties.multiple !== undefined && this.properties.multiple != null ? this.properties.multiple : true
            }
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
</style>

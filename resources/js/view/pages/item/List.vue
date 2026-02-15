<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle">
            <template v-slot:preview>
                <div>
                    <c-data-table :resourceName="resource" ref="item" :EndPoint="fetchEndPoint">

                        <template v-slot:filters="props">
                            <b-row class="col-md-12">
                                <b-col md="4" v-for="(filter , index) in computedFilters" :key="index">
                                    <div :id="`input-group-${index}`" role="group" class="form-group input">
                                        <label :id="`input-group-${index}__BV_label_`" :for="`input-${index}`"
                                               class="d-block">{{filter.label ? $tn(filter.label.toLowerCase()) : ''}}
                                            :</label>
                                        <div>
                                            <component :is="`${filter.component}-field`" :properties="filter"
                                                       :oldValue="oldValue"
                                                       :key="`input_${index}`"></component>

                                        </div>
                                    </div>
                                    <div>

                                    </div>
                                </b-col>
                                <b-col md="2">
                                    <router-link
                                        class="btn btn-sm btn-info font-weight-bold py-2 px-3 px-xxl-5 my-1"
                                        :to="{name : 'item.excel_create' }">
                                        {{ __trans('excl_items_create') }}
                                    </router-link>
                                </b-col>

<!--                                <b-col md="2">-->
<!--                                    <router-link-->
<!--                                        class="btn btn-sm btn-info font-weight-bold py-2 px-3 px-xxl-5 my-1"-->
<!--                                        :to="{name : 'item.import' }">-->
<!--                                        {{ __trans('import_items') }}-->
<!--                                    </router-link>-->
<!--                                </b-col>-->

                            </b-row>
                        </template>
                    </c-data-table>

                </div>
            </template>
        </KTCodePreview>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list, route} from '../../../mixins'
    import * as _ from "lodash";

    export default {
        data() {
            return {
                resource: 'item',
                filters: [
                    {
                        component: 'input',
                        model: 'name',
                        label: 'name',
                    },
                    {
                        component: 'input',
                        model: 'barcode',
                        label: 'barcode',
                    },
                    {
                        component: 'select',
                        model: 'category_id',
                        label: 'category.name',
                        option_name: 'locale_name',
                        option_value: 'id',
                        multiple: false,
                        // normalizer: function (node) {
                        //     console.log('normalizer test',node)
                        //     return {
                        //         id: node.id,
                        //         label: node.locale_name,
                        //         children : undefined
                        //     }
                        // },
                        endPoint: {route: 'category.index', params: {no_pagination: true}},
                        rules: {
                            required: false,
                        },
                    },
                    {
                        component: 'select',
                        model: 'sub_category_id',
                        label: 'sub_category.name',
                        option_name: 'locale_name',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        endPoint: {},
                        rules: {
                            required: false,
                        },
                    },
                    {
                        component: 'select',
                        model: 'is_active',
                        label: 'active',
                        option_name: 'text',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        translated_labels: true,
                        options: [
                            {
                                id: 0,
                                text: 'inactive'
                            },
                            {
                                id: 1,
                                text: 'active'
                            },
                        ],
                        rules: {
                            required: false,
                        },
                    },


                ],
                form: {},
                oldValue: {}
            }
        },
        mixins: [list, route],
        computed: {
            datatableRef() {
                if (this.$refs.item)
                    return this.$refs.item;
                return {};
            },
            computedFilters() {
                return _.map(this.filters, function (filter) {
                    let newFilter = Object.assign({}, filter);
                    newFilter.model = `filter_${filter.model}`;
                    newFilter.filter = filter.filter;
                    return newFilter;
                })
            }
        },
        methods: {
            onCreate() {
                // this.$router.replace({query: {}});
                this.oldValue = this.$route.query;
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
            findByModel(array, model) {
                let input;
                _.forEach(array, function (object) {
                    if (object.inputs && object.inputs.length > 0)
                        input = _.find(object.inputs, function (nestedInput) {
                            return nestedInput.model === model;
                        });

                    if (object.model === model)
                        input = object;

                });
                return input;
            },
        },
        mounted() {
            let _this = this;
            this.$root.$on('form-changes', function (model, value) {
                // alert('fff');
                if (!model.includes('filter_')) return;
                _this.$set(_this.form, model, value);
                // let newQuery = {};
                //
                // newQuery = JSON.parse(JSON.stringify(this.$route.query));
                // delete newQuery['page'];
                // alert('ff');
                // let newModel = model.replace('filter_', '');
                // if (newModel === 'category_id') {
                //     let input = this.findByModel(this.filters, 'sub_category_id');
                //     input.endPoint = {route: 'sub_category.index', params: {no_pagination: true, category_id: value}};
                //     delete newQuery['filter_sub_category_id'];
                //     newQuery[model] = value;
                //     this.__pushToRoute(newQuery);
                //
                //     console.log('query query ', newQuery);
                // } else {
                //     newQuery[model] = value;
                //     this.__pushToRoute(newQuery);
                // }
                //

            }.bind(this));

        },

        watch: {
            'form': {
                // This will let Vue know to look inside the array
                deep: true,
                immediate: true,
                // We have to move our method to a handler field
                handler: function (newVal, oldVal) {
                    console.log('Object.values(newVal)', Object.values(newVal));
                    if (Object.values(newVal).length === 0) return;

                    let query = JSON.parse(JSON.stringify(this.$route.query));
                    query['page'] = 1;
                    if (this.datatableRef) {
                        this.datatableRef.page = 1;
                    }
                    this.$router.replace({query: {...query, ...newVal}});
                }
            },
            'form.filter_category_id': {
                handler: function (newVal, oldVal) {
                    let input = this.findByModel(this.filters, 'sub_category_id');
                    input.endPoint = {route: 'sub_category.index', params: {no_pagination: true, category_id: newVal}};
                    Object.assign(this.oldValue, {...this.oldValue, filter_sub_category_id: undefined})
                }
            },
            '$route.query': {
                // This will let Vue know to look inside the array
                deep: true,

                // We have to move our method to a handler field
                handler: function () {
                    // alert(!this.$route.query.page)
                    if (this.datatableRef && this.datatableRef.fetch instanceof Function) {
                        this.datatableRef.fetch();
                    }


                }
            }
        }
    };
</script>

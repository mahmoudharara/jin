<template>
    <div>
        <AddTransactionDialog></AddTransactionDialog>
        <KTCodePreview v-bind:title="pageTitle" :hideButtons="true">
            <template v-slot:preview>
                <div>
                    <Statistics :statistics="statistics"/>
                    <c-data-table :enableSearch="true"   ref="item_datatable" :resourceName="resource" :EndPoint="fetchEndPoint"
                                  @data-fetched="onFetch">
                        <template v-slot:filters="props">
                            <b-row class="col-md-12">
                                <b-col md="4" v-for="(filter , index) in computedFilters" :key="index">
                                    <div :id="`input-group-${index}`" role="group" class="form-group input">
                                        <label :id="`input-group-${index}__BV_label_`" :for="`input-${index}`"
                                               class="d-block">{{filter.label ? $tn(filter.label.toLowerCase()) : ''}}
                                            :</label>
                                        <div>
                                            <component :is="`${filter.component}-field`" :properties="filter"
                                                       :oldValue="{}"
                                                       :key="`input_${index}`"></component>

                                        </div>
                                    </div>
                                </b-col>
                                <b-col md="2" v-if="data.extra.connect_with_sulala_moll">
                                    <router-link
                                        class="btn btn-sm btn-info font-weight-bold py-2 px-3 px-xxl-5 my-1"
                                        :to="{name : 'store.sulala_items_create' }">
                                        {{ __trans('sulala_items_create') }}
                                    </router-link>
                                </b-col>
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
    import {list, route} from "../../../mixins";
    import AddTransactionDialog from "./partials/AddTransactionDialog";
    import Statistics from "@/components/Statistics";

    export default {
        props: {},

        data() {
            return {
                form: {},
                 oldValue: {},
                resource: 'storeItems',
                data: null,
                store: null,
                dialog: false,
                addItemDialog: false,
                filters: [
                    {
                        component: 'tree',
                        model: 'type',
                        label: 'order_item_type',
                        option_name: 'text',
                        option_value: 'id',
                        "search-nested": true,
                        multiple: false,
                        translated_labels: true,
                        options: [
                            {
                                id: 1,
                                text: 'in_store'
                            },
                            {
                                id: 2,
                                text: 'out_store'
                            },
                            {
                                id: 3,
                                text: 'close_to_force'
                            },

                        ],
                        rules: {
                            required: true,
                        },
                    },



                ],
                statistics: [
                    {
                        label: 'store_name',
                        color: 'success',
                        value: null,
                        icon: '/media/svg/icons/Tools/Compass.svg'
                    },
                    {
                        label: 'item_number',
                        color: 'info',
                        value: null,
                        icon: '/media/svg/icons/Files/Folder-error.svg'
                    },
                ],
                columns: [
                    {
                        'text': 'name',
                        'value': 'local_name',
                    },
                ],
            }
        },
        components: {Statistics, AddTransactionDialog},
        mixins: [list, route],
        methods: {
            onCreate() {

                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"},
                ]);
                let _this = this;

                // setTimeout(function () {
                //     console.log('this.__extra()', _this.__extra(), _this.statistics);
                //
                // }, 3000)
            }
        },

        computed: {
            datatableRef() {
                if (this.$refs.item_datatable)
                    return this.$refs.item_datatable;
                return {};
            },
            computedFilters() {
                return _.map(this.filters, function (filter) {
                    let newFilter = JSON.parse(JSON.stringify(filter));
                    newFilter.model = `filter_${filter.model}`;
                    newFilter.filter = filter.filter;
                    return newFilter;
                })
            }
        },
        mounted() {
            let _this = this;
            // _this.$root.$on('form-changes', function (model, value) {
            //
            //     if (!model.includes('filter_')) return;
            //
            //     let newQuery = {};
            //     newQuery[model.replace('filter_', '')] = value;
            //     _this.pushQuery(newQuery);
            // });
            // this.oldValue['type'] = parseInt(this.$route.query.filter_type);

            this.$root.$on('form-changes', function (model, value) {

                // if (!model.includes('filter_')) return;
                _this.$set(_this.form, model, value);
                // _this.$set(_this.oldValue, 'type', 3);

                // _this.$set(_this.old_, model, value);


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
            data: function (newVal) {
                this.$set(this.statistics[0], 'value', newVal.extra ? newVal.extra.locale_name : '');
                this.$set(this.statistics[1], 'value', newVal.extra ? newVal.extra.count_items : '');
                // this.$set(this.statistics[1],'value', newVal.extra.name_ar)
                // this.statistics[0].value = newVal.extra.locale_name;
            },
            '$route.query': {
                // This will let Vue know to look inside the array
                deep: true,

                // We have to move our method to a handler field
                handler: function () {
                    if (this.datatableRef && this.datatableRef.fetch instanceof Function)
                        this.datatableRef.fetch();

                }
            }
        }
    };
</script>

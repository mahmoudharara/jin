<template>
    <b-row class="col-md-12">
        <b-col md="4" v-for="(filter , index) in updatedFilters" :key="index">
            <div :id="`input-group-${index}`" role="group" class="form-group input">
                <label :id="`input-group-${index}__BV_label_`" :for="`input-${index}`"
                       class="d-block">{{filter.label ? $tn(filter.label.toLowerCase()) :
                    ''}} :</label>
                <div>
                    <component :is="`b-form-${filter.field_type}`" :key="index"
                               :class="filter.field_type !== 'cselect' ? 'form-control custom-select' : ''"
                               :placeholder="filter.attributes.placeholder ? $t(filter.attributes.placeholder.toLowerCase()) : ''"
                               v-bind="filter.attributes"
                               :attributes="filter"
                               :ref="`filter_${filter.filter_name}`"
                               @input="input($event,filter)">
                    </component>
                </div>
            </div>
        </b-col>
    </b-row>
</template>
<script>
    import {hash, route} from '../mixins'
    import _ from 'lodash'

    export default {
        mixins: [hash, route],
        props: {
            filters: {
                required: false,
                default: []
            },
            resourceName: {
                required: true,
                type: String,
                default: ''
            }

        },
        data() {
            return {
                localFilters: [],
                filterHash: ''
            }
        },
        computed: {
            updatedFilters() {
                // let queryFilters = this.queryFilters();
                // if (queryFilters.length == 0)
                //     this.filters;
                this.localFilters = this.filters.map((item) => {
                    if (item.attributes.options) {
                        item.attributes.options.map((option) => {
                            option.text = this.$t(option.text.toLowerCase())
                            return option;
                        })
                    }
                    return item;
                })
                return this.localFilters;
            }
        },
        methods: {
            /**
             * this method returns the standard name of
             * filter's hash in the url
             * @author WeSSaM
             */
            getFilterName() {
                return `filter`;
                // return `${this.resourceName}_filter`
            },
            /**
             * this method pushes the generated hash
             * to the link
             */
            pushHashToLink(hash) {
                let filterName = this.getFilterName();
                let routeQuery = [];
                routeQuery[filterName] = hash;
                this.pushQuery(routeQuery);
            },
            /**
             * this method creates filter's hash
             * base on Base64 algorithm
             *
             * @author WeSSaM
             */
            createHash() {
                let hashedFilter = this.encryptBase64(this.localFilters);
                /*
                 * push the hash to the link
                 * @author WeSSaM
                 */
                this.pushHashToLink(hashedFilter);
                return hashedFilter;
            },
            /**
             * this method is used to save the used filters
             * into localFilter
             *
             * @param filter
             * @author WeSSaM
             */
            saveFilter(filter) {
                console.log('saveFilter', filter)
                // if the filter is existed in the localFilters, remove it
                // then push the new one that owns the new value
                // remove the duplication that may occur
                _.remove(this.localFilters, function (item) {
                    return item.filter_name == filter.filter_name;
                })
                // push the filter once it has a valid value
                if (filter.value != '')
                    this.localFilters.push(filter)
                // if localfilters has no value, reset it
                if (this.localFilters.length == 0) {
                    this.filterHash = null
                    return;
                }
                /*
                * generate filter's hash
                *
                * @author WeSSaM
                */
                this.filterHash = this.createHash();
            },
            input: _.debounce(function (value, filter) {
                let _this = this;
                console.log('filter', filter)
                filter.value = value;

                if (filter.attributes.filter_options && filter.attributes.filter_options.length > 0) {
                    _.forEach(filter.attributes.filter_options, function (filterOption) {
                        // let newFilter = _.find(_this.localFilters, function (localFilter) {
                        //     return localFilter.filter_name === filterOption.key;
                        // });
                        if (_this.$refs[`filter_${filterOption.key}`] && _this.$refs[`filter_${filterOption.key}`][0]) {
                            let $ref = _this.$refs[`filter_${filterOption.key}`][0];
                            $ref.filtered_options = _.filter($ref.options_, function (option) {
                                return option[filter.filter_name] === value;
                            });
                            console.log('location_id', filter, filterOption, $ref.options_ , $ref.filtered_options );
                        }

                        // let evalString = filterOption.condition.replace("{this}", "filter").replace("{object}", "newFilter");

                    });
                }

                /*
               * save the used filters
               *
               * @author WeSSaM
               */
                this.saveFilter(filter);
            }, 500),
            /**
             * this method gets the url filter's hash
             * @author WeSSaM
             */
            queryFilters() {
                try {
                    let urlData = this.$route.query[this.getFilterName()];
                    let urlFilters = this.decryptBase64(urlData);
                    return urlFilters;
                } catch (e) {
                    return [];
                }
            }
        },
        watch: {
            /**
             * listen to filter hash changes
             *
             * @param newValue
             * @author WeSSaM
             */
            filterHash: function (newValue) {
                this.$emit('filter-resource', newValue)
            }
        }
    }
</script>
<style scoped>
    .filter {
        float: left;
        margin-left: 10px;
    }
</style>


<!--<template>-->
<!--<b-row class="col-md-12">-->
<!--<b-col md="4" v-for="(filter , index) in updatedFilters" :key="index">-->
<!--<div :id="`input-group-${index}`" role="group" class="form-group input">-->
<!--<label :id="`input-group-${index}__BV_label_`" :for="`input-${index}`"-->
<!--class="d-block">{{filter.label ? $tn(filter.label.toLowerCase(), $t(filter.filter_name)) :-->
<!--''}} :</label>-->
<!--<div>-->
<!--<component :is="filter.field_type !== 'select2' ? `b-form-${filter.field_type}` : filter.field_type"-->
<!--:key="index" :class="{'form-control custom-select' :filter.field_type !== 'select2' }"-->
<!--:placeholder="filter.attributes.placeholder ? $t(filter.attributes.placeholder.toLowerCase()) : ''"-->
<!--v-bind="filter.attributes"-->
<!--:attributes="filter"-->
<!--@change="input($event,filter)"-->
<!--@input="input($event,filter)">-->
<!--</component>-->
<!--</div>-->
<!--</div>-->
<!--</b-col>-->
<!--</b-row>-->
<!--</template>-->
<!--<script>-->
<!--import {hash, route} from '../mixins'-->
<!--import _ from 'lodash'-->

<!--export default {-->
<!--mixins: [hash, route],-->
<!--props: {-->
<!--filters: {-->
<!--required: false,-->
<!--default: []-->
<!--},-->
<!--resourceName: {-->
<!--required: true,-->
<!--type: String,-->
<!--default: ''-->
<!--}-->

<!--},-->
<!--data() {-->
<!--return {-->
<!--localFilters: [],-->
<!--filterHash: ''-->
<!--}-->
<!--},-->
<!--computed: {-->
<!--updatedFilters() {-->
<!--// let queryFilters = this.queryFilters();-->
<!--// if (queryFilters.length == 0)-->
<!--//     this.filters;-->
<!--this.localFilters = this.filters.map((item) => {-->
<!--if (item.attributes.options) {-->
<!--item.attributes.options.map((option) => {-->
<!--option.text = this.$t(option.text.toLowerCase())-->
<!--return option;-->
<!--})-->
<!--}-->
<!--return item;-->
<!--})-->
<!--return this.localFilters;-->
<!--}-->
<!--},-->
<!--methods: {-->
<!--/**-->
<!--* this method returns the standard name of-->
<!--* filter's hash in the url-->
<!--* @author WeSSaM-->
<!--*/-->
<!--getFilterName() {-->
<!--return `filter`;-->
<!--// return `${this.resourceName}_filter`-->
<!--},-->
<!--/**-->
<!--* this method pushes the generated hash-->
<!--* to the link-->
<!--*/-->
<!--pushHashToLink(hash) {-->
<!--let filterName = this.getFilterName();-->
<!--let routeQuery = [];-->
<!--routeQuery[filterName] = hash;-->
<!--this.pushQuery(routeQuery);-->
<!--},-->
<!--/**-->
<!--* this method creates filter's hash-->
<!--* base on Base64 algorithm-->
<!--*-->
<!--* @author WeSSaM-->
<!--*/-->
<!--createHash() {-->
<!--let hashedFilter = this.encryptBase64(this.localFilters);-->
<!--/*-->
<!--* push the hash to the link-->
<!--* @author WeSSaM-->
<!--*/-->
<!--this.pushHashToLink(hashedFilter);-->
<!--return hashedFilter;-->
<!--},-->
<!--/**-->
<!--* this method is used to save the used filters-->
<!--* into localFilter-->
<!--*-->
<!--* @param filter-->
<!--* @author WeSSaM-->
<!--*/-->
<!--saveFilter(filter) {-->
<!--// if the filter is existed in the localFilters, remove it-->
<!--// then push the new one that owns the new value-->
<!--// remove the duplication that may occur-->
<!--_.remove(this.localFilters, function (item) {-->
<!--return item.filter_name == filter.filter_name;-->
<!--})-->
<!--// push the filter once it has a valid value-->
<!--if (filter.value != '')-->
<!--this.localFilters.push(filter)-->
<!--// if localfilters has no value, reset it-->
<!--if (this.localFilters.length == 0) {-->
<!--this.filterHash = null-->
<!--return;-->
<!--}-->
<!--/*-->
<!--* generate filter's hash-->
<!--*-->
<!--* @author WeSSaM-->
<!--*/-->
<!--this.filterHash = this.createHash();-->
<!--},-->
<!--input: _.debounce(function (value, filter) {-->
<!--console.log('filter', filter)-->
<!--filter.value = value;-->
<!--/*-->
<!--* save the used filters-->
<!--*-->
<!--* @author WeSSaM-->
<!--*/-->
<!--this.saveFilter(filter);-->
<!--}, 500),-->
<!--/**-->
<!--* this method gets the url filter's hash-->
<!--* @author WeSSaM-->
<!--*/-->
<!--queryFilters() {-->
<!--try {-->
<!--let urlData = this.$route.query[this.getFilterName()];-->
<!--let urlFilters = this.decryptBase64(urlData);-->
<!--return urlFilters;-->
<!--} catch (e) {-->
<!--return [];-->
<!--}-->
<!--}-->
<!--},-->
<!--watch: {-->
<!--/**-->
<!--* listen to filter hash changes-->
<!--*-->
<!--* @param newValue-->
<!--* @author WeSSaM-->
<!--*/-->
<!--filterHash: function (newValue) {-->
<!--this.$emit('filter-resource', newValue)-->
<!--}-->
<!--}-->
<!--}-->
<!--</script>-->
<!--<style scoped>-->
<!--.filter {-->
<!--float: left;-->
<!--margin-left: 10px;-->
<!--}-->
<!--</style>-->
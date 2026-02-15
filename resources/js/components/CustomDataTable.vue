<template>
    <div class="custom-datatable">
        <v-card-title v-if="enableSearch">
            {{__trans('search')}}
            <v-spacer></v-spacer>
            <v-text-field v-model="q"
                          @input="search" append-icon="flaticon-search"
                          :label="__trans('search_text')"
                          single-line
                          hide-details
            ></v-text-field>
        </v-card-title>
        <v-data-table
                :headers="__columns"
                :items="rows"
                :options.sync="options"
                :server-items-length="pagination.total"
                :loading="loading"
                loading-text="Loading... Please wait"
                disable-pagination
                :hide-default-footer="true"
                :hide-default-header="hideDefaultHeader"
                v-model="selected"
                :single-select="false"
                item-key="id"
                :show-select="showSelect"
                class="elevation-1">

            <template v-slot:header="props">
                <slot name="header" v-bind="props"></slot>
            </template>

            <template v-slot:top>
                <div class="btn-toolbar justify-content-between" role="toolbar"
                     aria-label="Toolbar with button groups">
                    <div class="col-md-9">
                        <slot name="filters" v-bind="props">
                            <c-filters v-if="filters && filters.length > 0"
                                       :filters="filters" :resource-name="resource ? resource : resourceName"
                                       @filter-resource="filterResource"></c-filters>

                        </slot>
                    </div>
                    <div class="col-md-3 row mt-15" v-if="selected && selected.length > 0">
                        <h5 class="m-2">
                            تم تحديد {{selected.length }} عنصر
                        </h5>

                        <div class="btn-group" role="group" aria-label="First group">
                            <v-btn v-for="(action , i) in actions_group" text icon :color="action.color"
                                   :key="`actions_group_${i}`"
                                   @click="handleActionGroup(action,resource ? resource : __resource)">
                                <v-icon>{{action.icon}}</v-icon>
                            </v-btn>
                        </div>
                    </div>
                </div>
            </template>

            <template v-slot:no-data>
                <div class="text-center">
                    <img class="no-img-table" src="/media/no-data.svg" alt="">
                    <p class="no-result"> {{ $t("no_results") }}</p>
                </div>
            </template>

            <template v-slot:[`item.sub_categories`]="{ item }">
                <v-icon small class="mr-2" @click="__goToSubCategories(item)">
                    fa fa-eye
                </v-icon>
            </template>

            <template v-slot:[`item.actions`]="{ item }">
                <v-icon     v-if="isDisplayed(action)"

                    small :class="['mr-2' , action.color]"
                        @click="handleAction(action,item,resource ? resource : __resource)"
                        :key="action.key"
                        v-for="(action ,index) in actions">
                    {{action.icon}}
                </v-icon>

            </template>
            <template v-slot:[`item.active`]="{ item }">
                <status-switch :endPoint="`${__resource}.status`" :item="item" slug="active"/>
            </template>
            <template v-slot:[`item.is_active`]="{ item }">
                <status-switch :endPoint="`${__resource}.status`" :item="item" slug="is_active"/>
            </template>

            <template v-for="column in customComponentColumns" v-slot:[`item.${column.value}`]="{ item }">
                <component :is="column.component" :item="item" :column="column" :slug="column.value"></component>
            </template>

            <template v-if="overwriteRow" v-slot:item="props">
                <slot name="item" v-bind="props"></slot>
            </template>
            <template v-slot:footer>
                <div v-if="rows && rows.length >0" class="pagination-container">
                    <v-pagination
                            v-model="page"
                            :length="paginator ? paginator.last_page : 0"
                            @input="handlePageChange"
                            circle
                    ></v-pagination>
                    <v-row align="center">


                        <v-col
                                class="d-flex mt-5"
                                cols="2"
                                sm="2"
                        >
                            <v-select
                                    :items="items"
                                    v-model="perPage"
                                    :label="__trans('per_page')"
                                    solo
                                    @change="handlePerPageChange"
                            ></v-select>
                        </v-col>
                    </v-row>

                </div>
            </template>
        </v-data-table>
    </div>
</template>

<script>
    import {list, route} from '@/mixins'

    export default {

        mixins: [list, route],
        name: "CustomDataTable",
        props: {
            EndPoint: {
                required: true,
            },
            resourceName: {
                required: false,
            },
            overwriteRow: {
                required: false,
                default: false
            },
            enableSearch: {
                required: false,
                default: false
            },
            params: {
                required: false,
                default: null
            },
            showSelect: {
                required: false,
                default: true
            },
            staticColumns: {
                required: false,
                default: null
            },
            hideDefaultHeader: {
                required: false,
                default: false
            },
            extraParams: {
                required: false,
                default: {}
            }
        },
        data() {
            return {
                active: [],
                selected: [],
                resource: '',
                page: 1,
                perPage: '10',
                paginator: null,
                extra: null,
                filterHash: '',
                rows: [],
                loading: true,
                options: {},
                actions_group: [],
                columns: [],
                filters: [],
                items: ['10', '50', '100', '200'],
                q: ''
            }
        },
        watch: {
            selected: {
                handler(newVal, old) {
                    console.log('selected', newVal);
                },
                deep: true,
            },
            loading: function () {
                // KTApp.block('#kt_blockui_content', {
                //     overlayColor: '#000000',
                //     state: 'primary',
                //     message: 'Processing...'
                // });
            },
            page: function (value) {
                let newQuery = {};
                newQuery = JSON.parse(JSON.stringify(this.$route.query));

                newQuery['page'] = value;
                // console.log('newQuery000',newQuery)
                this.__pushToRoute(newQuery);
                // this.$router.replace(newQuery)

            },

        },
        created() {

            this.page = parseInt(_.get(this.$route, 'query.page', 1));
            console.log('this.page',typeof this.page);
        },
        mounted() {

            this.fetch();
            let _this = this;
            _this.$root.$on('language-changed', function (language) {
                _this.fetch();
            });
            _this.$root.$on('reload-table', function (resource) {
                // if (resource === _this.resource)
                _this.fetch();
            });


            _this.$root.$on('empty-selected-table', function (resource) {
                // if (resource === _this.resource)
                _this.$set(_this, 'selected', []);
            });

            _this.$root.$on('country-changed', function (resource) {

                _this.fetch();
            });

        },
        methods: {
            isDisplayed(item){

                if(item.key==='working_time'&&localStorage.getItem('delivery_type')==='on_time' )
                    return false;
                return true;
            },
            search() {
                _.debounce(this.fetch(), 2000)
            },
            deleteSelected() {
                let _this = this;

                _this.__swal({
                    title: _this.__trans('sure_to_delete_selected_items'),
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "danger",
                    confirmButtonText: _this.__trans('delete'),
                    cancelButtonText: _this.__trans('cancel'),
                })
                    .then(result => {

                        if (result.value) {

                            _this.request(
                                _this.route(`${_this.resource}.multi_delete`),
                                {
                                    selected: _this.__selected
                                },
                                function ({data}) {
                                    _this.__successSwal(data.message);

                                    _this.selected = [];
                                    _this.fetch(_this.page);
                                }
                            );
                        }
                    });
            },
            filterResource(hashedFilter) {
                this.filterHash = hashedFilter;
                this.fetch(null)
            },
            __goToSubCategories(item) {
                this.$router.push({name: 'sub-category.all', params: {category_id: item.id}});
            },
            handlePageChange(value) {
                this.page = value;
                this.fetch(value);
            },
            handlePerPageChange(value) {
                this.perPage = value;
                this.fetch(this.page);
            },
            handleAction(action, row, resource) {
                this.$root.$emit(`${action.key}-clicked`, row, action, resource);
            },
            handleActionGroup(action, resource) {


                this.$root.$emit(`${action.key}-group-clicked`, this.__selected, action, resource);
            },
            fetch(page = null) {
                let _this = this;
                _this.loading = true;
                let _hashedFilter = this.filterHash;

                // _this.page = _this.$route.query.page ? parseInt(_this.$route.query.page) : page || 1;
// alert( _this.page)
                this.request(this.EndPoint, {
                        params: {
                            page: _this.$route.query.page ? parseInt(_this.$route.query.page) : page || 1,
                            // page :  page || 1,
                            per_page: _this.$route.query.per_page ? _this.$route.query.per_page : _this.perPage,
                            filter: _hashedFilter,
                            q: _this.q,
                            ...(_this.params),
                            ..._this.extraParams
                        }
                    }, function ({data}) {
                        _this.rows = data.data;
                        _this.paginator = Object.assign({}, data.paginator);
                        if (data.columns) {
                            _this.columns = [];
                            (data.columns).forEach(function (column) {
                                column.text = _this.$t(column.text);
                                _this.columns.push(column);
                            });
                        }
                        _this.filters = data.filters;
                        _this.resource = data.resource;
                        if (data.actions)
                            _this.actions = data.actions;
                        if (data.actions_group)
                            _this.actions_group = data.actions_group;
                        if (data.extra)
                            _this.extra = data.extra;

                        _this.$emit('data-fetched', data);

                    },
                    function (xhr) {

                    },
                    function (data) {
                        _this.loading = false;
                    }
                );
            },
        },

        computed: {
            __columns() {
                // return this.columns && this.columns.length > 0 ? this.columns : this.staticColumns
                return this.staticColumns && this.staticColumns.length > 0 ? this.staticColumns : this.columns
            },
            customComponentColumns() {
                return _.filter(this.columns, function (column) {
                    return column.component;
                })
            },
            __selected: function () {
                return _.map(this.selected, function (object) {
                    if (object && object.id)
                        return object.id;
                });
            },
            __resource() {
                return this.resourceName ? this.resourceName : this.resource;
            },
            pagination: function () {
                if (!this.paginator)
                    return {
                        page: 1,
                        itemsPerPage: 10,
                        pageStart: 1,
                        pageStop: 10,
                        pageCount: 0,
                        itemsLength: 0
                    }

                return {
                    page: this.paginator.current_page,
                    pageStart: this.paginator.from,
                    pageStop: this.paginator.to,
                    itemsPerPage: this.paginator.per_page,
                    pageCount: this.rows.length,
                    itemsLength: this.paginator.total
                }
            }
        }
    }
</script>

<style>
    button.v-pagination__item.v-pagination__item--active.primary {
        background-color: #F64E60 !important;
        font-weight: 600;
    }

    .pagination-container {
        padding: 15px;
    }

    .v-data-table__wrapper {
        min-height: 430px;
    }

    img.no-img-table {
        width: 40%;
        margin: 10%;
    }

    img.no-img-table {
        width: 40%;
        margin: 5% 10% 5% 10%;
    }

    p.no-result {
        font-size: 20px;
        font-weight: 500;
        margin-bottom: 5%;
    }

    .v-progress-circular.v-progress-circular--indeterminate.red--text {
        color: #f44336 !important;
        caret-color: #f44336 !important;
    }

    button.v-icon.notranslate.warning {
        background-color: #ff000000 !important;
        color: orange;
    }

    button.v-icon.notranslate.primary {
        background-color: #ff000000 !important;
        color: #3F51B5;
    }


</style>

import KTCodePreview from "@/view/content/CodePreview.vue";
import {mapActions, mapMutations, mapState} from "vuex";

export default {
    components: {
        KTCodePreview,
    },
    data() {
        return {
            resource: '',
            ref: 'datatable',
            data: null
        }
    },
    created() {
        this.initActions();
        this.initActionsGroup();
        this.onCreate();
    },
    mounted() {
        this.onMounted();
    },
    methods: {
        onFetch(data) {
            this.data = data;
            this.afterReload(data);
        },
        setStatisticByKey(key, value, statisticsAtt = 'statistics') {
            let statistic = _.find(this[statisticsAtt], function (item) {
                return item.key === key;
            })
            if (!statistic)
                return;

            statistic.value = value;
            return statistic
        },
        onActionClick(key, _function) {
            let _this = this;
            _this.$root.$on(`${key}-clicked`, function (row, action, resource) {
                _function(row, action, resource);
            });
        },
        onActionGroupClick(key, _function) {
            let _this = this;

            _this.$root.$on(`${key}-group-clicked`, function (selected, action, resource) {

                _function(selected, action, resource);
            });
        },
        initActions() {
            let _this = this;
            _this.onActionClick('view', function (row, action) {
                _this.$router.push({name: action.route, params: {id: row.id}});
            });
            _this.onActionClick('edit', function (row, action) {
                _this.$router.push({name: action.route, params: {id: row.id}});
            });
            _this.onActionClick('delete', function (row, action, resource) {
                console.log('delete' , resource,_this.route(`${resource}.delete`, row.id))
                _this.__swal({
                    title: _this.__trans('sure_to_delete_single_item'),
                    text: _this.__trans('you_cannot_retrieve_item'),
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "danger",
                    confirmButtonText: _this.__trans('delete'),
                    cancelButtonText: _this.__trans('cancel'),
                }).then(result => {
                    if (result.value) {
                        _this.request(
                            _this.route(`${resource}.delete`, row.id),
                            {},
                            function ({data}) {
                                _this.__successSwal(data.message);
                                _this.__reload(resource);
                            }
                        );
                    }
                });
            });
        },
        __reload(resource) {
            resource = resource || this.resource;
            this.$root.$emit('reload-table', resource);

        },
        __emptySelected(resource) {
            resource = resource || this.resource;
            this.$root.$emit('empty-selected-table', resource);
        },
        initActionsGroup() {
            let _this = this;
            _this.onActionGroupClick('delete', function (selected, action, resource) {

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
                                _this.route(action.route ? action.route : `${resource}.multi_delete`),
                                {
                                    selected
                                },
                                function ({data}) {
                                    _this.__successSwal(data.message);
                                    _this.__reload(resource);
                                    _this.__emptySelected(resource);
                                    // _this.selected = null;
                                    // _this.fetch(_this.page);
                                }
                            );
                        }
                    });
            });

        },
        onCreated(...args) {
            /* @Todo, you can override the method then customize it as you want */
        },
        onMounted(...args) {
            /* @Todo, you can override the method then customize it as you want */
        },
        afterReload(data) {
            /* @Todo, you can override the method then customize it as you want */
        },
        __datatable: function () {
            console.log('this.$refs.datatable  after __datatable', this.$refs);
            return this.$refs && this.$refs[this.ref] ? this.$refs[this.ref] : null;
        },
        __extra: function () {
            return this.__datatable() && this.__datatable().extra ? this.__datatable().extra : {};
        },

    },
    computed: {
        fetchEndPoint: function () {
            return this.route(`${this.resource}.index`);
        },
        pageTitle: function () {
            return this.__trans(`${this.resource}.list`);
        },
        // __datatable: function () {
        //     console.log('this.$refs.datatable  after __datatable', this.$refs);
        //     return this.$refs && this.$refs[this.ref] ? this.$refs[this.ref] : null;
        // },
        // __extra: function () {
        //     return this.__datatable() && this.__datatable().extra ? this.__datatable().extra : {};
        // }
    }
}

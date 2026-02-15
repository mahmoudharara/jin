<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle">
            <template v-slot:preview>
                <div>
                    <draggable-list :items="items" @end="sortItems" resource="category" :loading="loading">
                        <template v-slot:item="{label , item , image}">
                            <div class="row">
                                <div class="col-md-2">
                                    <a href="javascript:;"
                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                        {{ __get(item , 'locale_title') }}
                                    </a>
                                </div>
                                <div class="col-md-2">
                                    <a href="javascript:;"
                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                        {{ typeText( item ) }}
                                    </a>
                                </div>
                                <div class="col-md-2">
                                    <span :class="['label label-lg ', item.is_active ? 'label-light-success' :' label-light-primary', 'label-inline mt-lg-0 mb-lg-0 my-2 font-weight-bold py-4']">
                                        {{ item.is_active ? __trans('active') : __trans('inactive') }}
                                    </span>
                                </div>
                                <div class="col-md-6">
                                    <div class="btn-group">
                                        <status-switch @updated="fetch" :endPoint="`piece.status`" :item="item"
                                                     class="ml-2 mr-2" slug="is_active"/>
                                        <v-btn   class="ml-2 mr-2" color="success" icon x-small @click="editPiece(item)">
                                            <v-icon> fas fa-edit</v-icon>
                                        </v-btn>
                                        <v-btn   class="ml-2 mr-2" color="danger" icon x-small @click="deletePiece(item)">
                                            <v-icon> fas fa-trash</v-icon>
                                        </v-btn>
                                    </div>

                                </div>
                            </div>

                        </template>
                    </draggable-list>
                </div>
            </template>
        </KTCodePreview>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import draggableList from '../../../components/draggable/List'
    import KTCodePreview from "@/view/content/CodePreview.vue";

    export default {
        data() {
            return {
                resource: 'piece',
                items: [],
                loading: false
            }
        },
        components: {
            KTCodePreview,
            'draggable-list': draggableList,
        },
        mounted() {
            this.fetch();
            this.$store.dispatch(SET_BREADCRUMB, [
                {title: "Vue Bootstrap", route: "alert"},
                {title: "Alert"}
            ]);
        },
        methods: {
            fetch() {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route('piece.index'),
                    {
                        params: {no_pagination: true, order_by: 'position' ,sort_by : 'asc'}
                    },
                    function ({data}) {
                        _this.items = data.data;
                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },
            sortItems($event, list, resourse) {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route(`piece.order`),
                    {
                        list
                    },
                    function ({data}) {

                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },
            editPiece(item) {
                this.$router.push({name: 'piece.edit', params: {id: item.id}});
            },
            typeText(item) {
                switch (item.type) {
                    case  9 :
                        return this.__trans('main_slider');
                    case  1 :
                        return this.__trans('categories');
                    case  2 :
                        return this.__trans('brands');
                    case  3 :
                        return this.__trans('favorites');
                    case  4 :
                        return this.__trans('images_slider');
                    case  5 :
                        return this.__trans('images_banners');
                    case  6 :
                        return this.__trans('text_banners');
                    case  7 :
                        return this.__trans('static_images');
                    case  8 :
                        return this.__trans('items');

                    default :
                        return ""
                }
            },
            deletePiece(item) {
                let _this = this;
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
                            _this.route(`piece.delete`, item.id),
                            {},
                            function ({data}) {
                                _this.__successSwal(data.message);
                                _this.fetch();
                            }
                        );
                    }
                });
            },
        },
        computed: {
            pageTitle() {
                return this.__trans(`${this.resource}.list`)
            }
        }
    };
</script>

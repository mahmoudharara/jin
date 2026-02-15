<template>
    <!--<v-card>-->
    <!--<v-card-title class="indigo white&#45;&#45;text headline">-->
    <!--User Directory-->
    <!--</v-card-title>-->
    <!--</v-card>-->
    <!--<KTCodePreview v-bind:title="pageTitle" :hideButtons="true">-->
    <!--<template v-slot:preview>-->
    <!--</template>-->
    <!--</KTCodePreview>-->
    <v-row class="pa-4" justify="space-between">
        <v-col cols="4">
            <b-card>
                <template v-slot:header>
                    <h6 class="mb-0">{{__trans('categories')}}</h6>
                </template>
                <draggable-list :items="items" @end="checkEnd" resource="category"
                                image-key="image_large_url" :selected="selected_category" :loading="is_category_loading"
                                @item-clicked="onSelectCategory">
                    <template v-slot:item="{ item }">
                        <div class="v-treeview-node__prepend">
                            <v-avatar size="36" color="teal">
                                <v-icon dark>mdi-account-circle</v-icon>
                            </v-avatar>
                        </div>
                        <div class="v-treeview-node__label">
                            {{ item.locale_name }}
                        </div>
                        <div class="v-treeview-node__append">
                            <v-icon small @click.stop="__editItem('category',item.id)" :class="['mr-2' , 'success']">
                                fas fa-edit
                            </v-icon>

                            <v-icon small @click.stop="__deleteItem('category',item.id)" :class="['mr-2' , 'danger']">
                                fas fa-trash-alt
                            </v-icon>
                        </div>
                    </template>
                </draggable-list>
            </b-card>
        </v-col>
        <!--<v-divider vertical></v-divider>-->

        <v-col cols="4">
            <b-card>
                <template v-slot:header>
                    <h6 class="mb-0">{{__trans('sub_categories')}}</h6>
                </template>
                <draggable-list v-if="selected_category" :items="subCategoryItems"
                                :selected="selected_sub_category" :loading="is_sub_category_loading" @end="checkEnd"
                                resource="sub_category"

                                @item-clicked="onSelectSubCategory">
                    <template v-slot:item="{ item }">
                        <div class="v-treeview-node__prepend">
                            <v-avatar size="36" color="teal">
                                <v-icon dark>mdi-account-circle</v-icon>
                            </v-avatar>
                        </div>
                        <div class="v-treeview-node__label">
                            {{ item.locale_name }}
                        </div>
                        <div class="v-treeview-node__append">
                            <v-icon small
                                    @click.stop="__editItem('sub-category',item.id , {category_id : item.category_id})"
                                    :class="['mr-2' , 'success']">
                                fas fa-edit
                            </v-icon>

                            <v-icon small @click.stop="__deleteItem('sub_category',item.id)"
                                    :class="['mr-2' , 'danger']">
                                fas fa-trash-alt
                            </v-icon>
                        </div>
                    </template>

                </draggable-list>
            </b-card>

        </v-col>
        <!--<v-divider vertical></v-divider>-->
        <v-col cols="4">
            <b-card>
                <template v-slot:header>
                    <h6 class="mb-0">{{__trans('items')}}</h6>

                </template>
                <draggable-list v-if="selected_sub_category && selected_sub_category.id" :loading="is_item_loading"
                                :items="new_items"
                                image-key="image_url"
                                @end="checkEnd" resource="item">
                    <template v-slot:item="{ item }">
                        <div class="v-treeview-node__prepend">
                            <v-avatar size="36" color="teal">
                                <v-icon dark>mdi-account-circle</v-icon>
                            </v-avatar>
                        </div>
                        <div class="v-treeview-node__label">
                            {{ item.locale_name }}
                        </div>
                        <div class="v-treeview-node__append">
                            <v-icon small @click.stop="__editItem('item',item.id)" :class="['mr-2' , 'success']">
                                fas fa-edit
                            </v-icon>

                            <v-icon small @click.stop="__deleteItem('item',item.id)" :class="['mr-2' , 'danger']">
                                fas fa-trash-alt
                            </v-icon>
                        </div>
                    </template>
                </draggable-list>
            </b-card>


        </v-col>


        <!--<v-col-->
        <!--class="d-flex text-center"-->
        <!--&gt;-->
        <!--<v-scroll-y-transition mode="out-in">-->
        <!--<div-->
        <!--v-if="!selected"-->
        <!--class="title grey&#45;&#45;text text&#45;&#45;lighten-1 font-weight-light"-->
        <!--style="align-self: center;"-->
        <!--&gt;-->
        <!--Select a User-->
        <!--</div>-->
        <!--<v-card-->
        <!--v-else-->
        <!--:key="selected.id"-->
        <!--class="pt-6 mx-auto"-->
        <!--flat-->
        <!--max-width="400"-->
        <!--&gt;-->
        <!--<h1>-->
        <!--hhhh-->
        <!--</h1>-->
        <!--&lt;!&ndash;<v-card-text>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-avatar&ndash;&gt;-->
        <!--&lt;!&ndash;v-if="avatar"&ndash;&gt;-->
        <!--&lt;!&ndash;size="88"&ndash;&gt;-->
        <!--&lt;!&ndash;&gt;&ndash;&gt;-->
        <!--&lt;!&ndash;<v-img&ndash;&gt;-->
        <!--&lt;!&ndash;:src="`https://avataaars.io/${avatar}`"&ndash;&gt;-->
        <!--&lt;!&ndash;class="mb-6"&ndash;&gt;-->
        <!--&lt;!&ndash;&gt;</v-img>&ndash;&gt;-->
        <!--&lt;!&ndash;</v-avatar>&ndash;&gt;-->
        <!--&lt;!&ndash;<h3 class="headline mb-2">&ndash;&gt;-->
        <!--&lt;!&ndash;{{ selected.name }}&ndash;&gt;-->
        <!--&lt;!&ndash;</h3>&ndash;&gt;-->
        <!--&lt;!&ndash;<div class="blue&#45;&#45;text mb-2">{{ selected.email }}</div>&ndash;&gt;-->
        <!--&lt;!&ndash;<div class="blue&#45;&#45;text subheading font-weight-bold">{{ selected.username }}</div>&ndash;&gt;-->
        <!--&lt;!&ndash;</v-card-text>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-divider></v-divider>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-row&ndash;&gt;-->
        <!--&lt;!&ndash;class="text-left"&ndash;&gt;-->
        <!--&lt;!&ndash;tag="v-card-text"&ndash;&gt;-->
        <!--&lt;!&ndash;&gt;&ndash;&gt;-->
        <!--&lt;!&ndash;<v-col class="text-right mr-4 mb-2" tag="strong" cols="5">Company:</v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-col>{{ selected.company.name }}</v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-col class="text-right mr-4 mb-2" tag="strong" cols="5">Website:</v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;<a :href="`//${selected.website}`" target="_blank">{{ selected.website }}</a>&ndash;&gt;-->
        <!--&lt;!&ndash;</v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-col class="text-right mr-4 mb-2" tag="strong" cols="5">Phone:</v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;<v-col>{{ selected.phone }}</v-col>&ndash;&gt;-->
        <!--&lt;!&ndash;</v-row>&ndash;&gt;-->
        <!--</v-card>-->
        <!--</v-scroll-y-transition>-->
        <!--</v-col>-->
    </v-row>


</template>
<style>
    button.v-icon.notranslate.v-icon--link.fas.fa-trash-alt.theme--light.mr-2.danger {
        color: red;
    }
</style>
<script>
    import draggableList from '../../../components/draggable/List'
    import KTCodePreview from "@/view/content/CodePreview.vue";

    export default {
        components: {
            'draggable-list': draggableList,
            KTCodePreview
        },
        data: () => ({
            active: [],
            avatar: null,
            open: [],
            new_items: [],
            categories: [],
            is_category_loading: false,
            is_sub_category_loading: false,
            is_item_loading: false,
            selected_category: null,
            selected_sub_category: null
        }),
        mounted() {
            this.__fetchCategories();
        },
        computed: {
            items() {
                return this.categories;
            },
            subCategoryItems() {
                return this.selected_category && this.selected_category.children ? this.selected_category.children : [];
            },
            // selected() {
            //     if (!this.active.length) return undefined
            //
            //     const id = this.active[0];
            //
            //     return this.categories.find(user => user.id === id)
            // },
            pageTitle() {
                return this.__trans('sort_categories');
            }
        },

        watch: {
            selected: function (newVal) {

            },
        },

        methods: {
            checkStart(...args) {
                console.log('checkkkk start', args);
            },
            onSelectCategory(item, index) {
                let newItem = _.find(this.categories, function (category) {
                    return category.id === item.id;
                });
                if (newItem) {
                    // alert('ff');
                    this.$set(this, 'selected_category', newItem);
                    // this.selected_category = newItem;
                    console.log('newItem', newItem);

                }

                this.new_items = [];
                console.log('onSelect', item, index)
            },
            onSelectSubCategory(item, index) {
                let newItem = _.find(this.selected_category.children, function (subCategory) {
                    return subCategory.id === item.id;
                });
                if (newItem) {
                    this.selected_sub_category = newItem;
                    let _this = this;
                    _this.is_item_loading = true;
                    _this.request(
                        _this.route('item.sub_category', newItem.id),
                        {
                            // params: {
                            //     no_pagination: true,
                            //     order_by: 'ordered',
                            //     sub_category_id: newItem.id,
                            //     sorting: true,
                            //     sort_by: 'asc'
                            // }
                        },
                        function ({data}) {
                            _this.new_items = data.data;
                        },
                        function ({data}) {

                        },
                        function () {
                            _this.is_item_loading = false;

                        }
                    );

                }

                console.log('onSelect', item, index)
            },
            fetchItems() {
                let _this = this;
                _this.is_item_loading = true;
                _this.request(
                    _this.route('item.sub_category', this.selected_sub_category.id),
                    {
                        // params: {
                        //     no_pagination: true,
                        //     order_by: 'ordered',
                        //     sub_category_id: newItem.id,
                        //     sorting: true,
                        //     sort_by: 'asc'
                        // }
                    },
                    function ({data}) {
                        _this.new_items = data.data;
                    },
                    function ({data}) {

                    },
                    function () {
                        _this.is_item_loading = false;

                    }
                );
            },
            checkEnd(event, list, resource) {
                let _this = this;
                _this[`is_${resource}_loading`] = true;
                _this.request(
                    _this.route(`${resource}.order`),
                    {
                        list,
                        sub_category_id: _this.selected_sub_category ? _this.selected_sub_category.id : ''
                    },
                    function ({data}) {

                    },
                    function ({data}) {

                    },
                    function () {
                        _this[`is_${resource}_loading`] = false;
                    }
                );
                console.log('checkkkk end', event.newIndex, event.oldIndex, resource, list);
            },
            __deleteItem(resource, id) {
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
                                _this.route(`${resource}.delete`, id),
                                {},
                                function ({data}) {
                                    switch (resource) {
                                        case "item":
                                            _this.fetchItems();
                                            break;
                                        default :
                                            _this.__fetchCategories();
                                            break;

                                    }

                                }.bind(_this),
                                function (response) {

                                }.bind(_this)
                            );
                        }
                    });

            },
            __editItem(resource, id, params) {
                this.$router.push({name: `${resource}.edit`, params: {id, ...params}})
            },
            __fetchCategories() {
                let _this = this;
                _this.request(
                    _this.route('category.index'),
                    {
                        params: {
                            no_pagination: true,
                            order_by: 'ordered',
                            sort_by: 'asc'
                        }
                    },
                    function ({data}) {
                        _this.categories = data.data;
                        if (_this.selected_category) {
                            _this.selected_category = _.find(_this.categories, function (category) {
                                return category.id === _this.selected_category.id;
                            });
                        }
                        console.log('this.selected_category', _this.selected_category)


                    },
                    function ({data}) {

                    },
                    function () {

                    }
                );
            },
        },
    }
</script>

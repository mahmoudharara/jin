<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle">
                    <template v-slot:preview>
                        <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                            <c-form :submit_loading="is_form_loading" :valid="valid" :inputs="inputs"
                                    @change="updateForm" :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                <template v-slot:[`input.items`]="{properties}">
                                    <div class="btn-group">
                                        <v-btn color="success" icon x-small @click="__addNew">
                                            <v-icon> fas fa-plus</v-icon>
                                        </v-btn>
                                    </div>
                                    <draggable-list :items="items" :loading="loading" @end="sortItems">
                                        <template v-slot:item="{label , item , image}">

                                            <div class="row">
                                                <div class="col-md-2">
                                                    <div class="symbol symbol-60 symbol-2by3 flex-shrink-0">
                                                        <div class="symbol-label"
                                                             :style="`background-image: url('${item.image_url}')`"></div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <a href="javascript:;"
                                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                                        {{__trans('related_to') }}
                                                    </a>
                                                </div>
                                                <div class="col-md-2">
                                                    <a href="javascript:;"
                                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                                        {{ relatedText( item ) }}
                                                    </a>
                                                </div>
                                                <div class="col-md-2">
                                                    <a href="javascript:;"
                                                       class="text-dark-75 font-weight-bold text-hover-primary font-size-lg mb-1">
                                                        {{ __get(item, 'value')}}
                                                    </a>
                                                </div>

                                                <div class="col-md-2">
                                                    <span :class="['label label-lg ', item.is_active ? 'label-light-success' :' label-light-primary', 'label-inline mt-lg-0 mb-lg-0 my-2 font-weight-bold py-4']">
                                                        {{ item.is_active ? __trans('active') : __trans('inactive') }}
                                                    </span>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="btn-group">
                                                        <v-btn color="success" icon x-small
                                                               @click="editPieceItem(item)">
                                                            <v-icon> fas fa-edit</v-icon>
                                                        </v-btn>
                                                        <v-btn color="danger" icon x-small
                                                               @click="deletePieceItem(item)">
                                                            <v-icon> fas fa-trash</v-icon>
                                                        </v-btn>
                                                    </div>

                                                </div>
                                            </div>

                                        </template>
                                    </draggable-list>

                                    <!--<h1> Items </h1>-->
                                </template>
                                <validation-watcher :valid="valid" @validationObserver="validationObserver"
                                                    @onValidChanged="onValidChanged"/>
                            </c-form>
                        </ValidationObserver>
                    </template>
                </KTCodePreview>
                <PieceItemDialog :show="dialog" :data="selected" @close="dialog = false" @updated="updateList"
                                 :type="type"/>

            </div>

        </div>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import inputs from './partials/inputs';
    import {formBuilder} from "../../../mixins";
    import draggableList from '../../../components/draggable/List'
    import PieceItemDialog from "./partials/PieceItemDialog";

    export default {
        mixins: [formBuilder],
        components: {
            PieceItemDialog,
            'draggable-list': draggableList,
        },
        data() {
            return {
                inputs,
                resource: 'piece',
                redirect_to: {name: 'piece.all'},
                title_key: 'name',
                items: [],
                dialog: false,
                loading: false,
                selected: null,
                type: null
            }
        },
        methods: {
            onCreated() {
                let _this = this;
                _this.listenFormChanges(function (model, value) {
                    if (model === 'products_source') {
                        _this.findByModel(_this.inputs, 'category_id').hide = value && value !== 'categories';
                        _this.findByModel(_this.inputs, 'group_id').hide = value && value !== 'groups';
                        return;
                    }

                    if (model !== 'type')
                        return;


                    _this.type = value;
                    _this.findByModel(_this.inputs, 'items').hide = !(value !== 1 &&  value !== 2 && value !== 3 && value !== 6 && value !== 8);
                    // _this.findByModel(_this.inputs, 'image1').hide = value !== 7;
                    // _this.findByModel(_this.inputs, 'image2').hide = value !== 7;
                    // _this.findByModel(_this.inputs, 'image3').hide = value !== 7;
                    _this.findByModel(_this.inputs, 'banner').hide = value !== 6;
                    _this.findByModel(_this.inputs, 'text_color').hide = value !== 6;
                    _this.findByModel(_this.inputs, 'background_color').hide = value !== 6;
                    _this.findByModel(_this.inputs, 'locations').hide = value !== 8;
                    _this.findByModel(_this.inputs, 'products_source').hide = value !== 8;
                    _this.findByModel(_this.inputs, 'category_id').hide = value !== 8 || _this.form.products_source === "groups";
                    _this.findByModel(_this.inputs, 'group_id').hide = value !== 8 ;
                // || _this.form.products_source === "categories"

                });
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);
            },
            __addNew() {
                this.dialog = true;
                this.selected = null;
            },
            afterFetch({data}) {
                this.items = data.data.items;
            },
            passingRequestData() {
                this.form.items = _.map(this.items, function (item) {
                    return {
                        id: item.id,
                        position: item.position
                    };
                });
                return this.form;
            },
            updateList(isEdit, data) {
                let _this = this;
                if (isEdit)
                    _.forEach(this.items, function (item, index) {
                        if (data.id === item.id)
                            _this.$set(_this.items, index, data);
                    });

                else
                    this.items.push(data);

            },
            editPieceItem(item) {
                this.selected = item;
                this.dialog = true;
            },
            deletePieceItem(item) {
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
                            _this.route(`piece_item.delete`, item.id),
                            {},
                            function ({data}) {
                                _this.__successSwal(data.message);
                                _this.fetchItem();
                            }
                        );
                    }
                });
            },
            relatedText(item) {
                switch (item.related_to) {
                    case  9 :
                        return this.__trans('nothing');
                    case  1 :
                        return this.__trans('item.name');
                    case  2 :
                        return this.__trans('category.name');
                    case  3 :
                        return this.__trans('sub_category.name');
                    case  4 :
                        return this.__trans('group.name');
                    case  5 :
                        return this.__trans('external_link');
                    case  6 :
                        return this.__trans('brand.name');

                    default :
                        return ""
                }
            },
            sortItems($event, list, resourse) {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route(`piece_item.order`),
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
        },
    };
</script>

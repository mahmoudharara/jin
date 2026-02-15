<template>
    <KTCodePreview v-bind:title="pageTitle" :buttonRoute="createRoute" hideButtons="true" >
        <template v-slot:preview>
            <div class="upload-button mt-2 mr-5  ">
                <router-link
                    class="btn btn-sm btn-success font-weight-bold py-2 px-3 px-xxl-5 my-1 "
                    :to="{name : 'store.uplodRandomAmount' }">
                    {{ __trans('upload.random.amount') }}
                </router-link>
                <router-link
                    class="btn btn-sm btn-info font-weight-bold py-2 px-3 px-xxl-5 my-1"
                    :to="{name : 'store.uploadItemPrice' }">
                    {{ __trans('upload.item.price') }}
                </router-link>

            </div>
            <div  v-if="!loading"  class="row m-5">
                <div v-for="(item , index) in stores" class="col-lg-3">
                    <store-card :item="item" :key="`item_list_${index}`"/>
                </div>
            </div>
            <div v-if="loading" class="row m-5">
                <div  v-for="i in 8"  class="col-lg-3">
                    <v-card>
                        <v-skeleton-loader :key="`skeleton_${i}`" type="card-heading, list-item-two-line,   actions"/>
                    </v-card>
                </div>
            </div>

        </template>
    </KTCodePreview>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list} from "../../../mixins";
    import ListCard from "./partials/ListCard";

    export default {
        components: {
            'store-card': ListCard
        },
        data() {
            return {
                resource: 'store',
                createRoute: 'store.uplodRandomAmount',
                loading : true,
                stores: []
            }
        },
        mixins: [list],
        methods: {
            fetch() {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route('store.index'),
                    {params: {no_pagination: true}},
                    function ({data}) {
                        _this.stores = data.data;
                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            computed:{
                createRoute: function () {
                    return `${this.resource}.uplodRandomAmount`;
                },
            },
            onCreate() {
                this.fetch();
                let _this = this;
                _this.$root.$on('country-changed', function (resource) {
                    _this.fetch();
                });
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },


    };
</script>
<style>
    .v-list-item .v-list-item__title, .v-list-item .v-list-item__subtitle {
        line-height: 2 !important;
    }
    div.upload-button {
        text-align: right;
    }


</style>

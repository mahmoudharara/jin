<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle">
            <template v-slot:preview>
                <div>
                    <c-data-table :resourceName="resource" :EndPoint="fetchEndPoint"></c-data-table>
                </div>
            </template>
        </KTCodePreview>
        <v-row justify="center">
            <ProductsGroupDialog :show="viewDialog" :data="item" @close="viewDialog = false"></ProductsGroupDialog>
        </v-row>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list} from '../../../mixins'
    import ProductsGroupDialog from "./partials/ProductsGroupDialog";

    export default {
        components: {ProductsGroupDialog},
        data() {
            return {
                resource: 'products_group',
                viewDialog: false
            }
        },
        mixins: [list],
        methods: {
            onCreate() {
                let _this = this;
                _this.onActionClick('products', function (row, action) {
                    _this.item = row;
                    _this.viewDialog = !_this.viewDialog;
                });
                _this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },
    };
</script>

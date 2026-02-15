<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle" :hideButtons="true">
            <template v-slot:preview>
                <div>
                    <c-data-table ref="order_datatable" :resourceName="resource" :EndPoint="fetchEndPoint"/>
                </div>
            </template>
        </KTCodePreview>
        <v-row justify="center">
            <ViewOrder :show="viewDialog" :data="order" @close="viewDialog = false" :isAddItemHidden="true"></ViewOrder>
        </v-row>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list, order} from '../../../mixins'
    import ViewOrder from "./partials/ViewOrder";

    export default {
        data() {
            return {
                resource: 'order'
            }
        },
        mixins: [list, order],
        components: { ViewOrder},

        methods: {
            onCreate() {
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },
        computed: {
            fetchEndPoint() {
                return this.route('order.previous')
            },
            pageTitle() {
                return this.__trans('previous_orders')
            }
        }
    };
</script>

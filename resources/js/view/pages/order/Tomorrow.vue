<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle" :hideButtons="true">
            <template v-slot:preview>
                <div>
                    <c-data-table ref="order_datatable" :resourceName="resource" :EndPoint="fetchEndPoint">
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
                            </b-row>
                        </template>
                    </c-data-table>
                </div>
            </template>
        </KTCodePreview>
        <v-row justify="center">
            <ViewOrder :show="viewDialog" :data="order" @close="viewDialog = false"></ViewOrder>
            <BarcodeOrder :show="barcodeDialog" :data="order" @close="barcodeDialog = false"></BarcodeOrder>
        </v-row>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list, order} from '../../../mixins'
    import BarcodeOrder from "./partials/BarcodeOrder";
    import ViewOrder from "./partials/ViewOrder";
    export default {
        components: {ViewOrder, BarcodeOrder},
        data() {
            return {
                resource: 'order'
            }
        },
        mixins: [list, order],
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
                return this.route('order.tomorrow')
            },
            pageTitle() {
                return this.__trans('tomorrow_orders')
            }
        }
    };

</script>
<style>
    .table-responsive .items-container {
        border: solid 1px;
        border-radius: 10px;
        padding: 5px 40px;
        color: #b9b9b9;
    }
</style>

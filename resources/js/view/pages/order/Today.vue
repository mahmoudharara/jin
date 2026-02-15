<template>
    <div>
        <Statistics :statistics="statistics"/>
        <KTCodePreview v-bind:title="pageTitle" :hideButtons="true">
            <template v-slot:preview>
                <div>
                    <c-data-table ref="order_datatable" :enableSearch="true" :resourceName="resource"
                                  @data-fetched="onFetch" :EndPoint="fetchEndPoint">
                        <template v-slot:filters="props">
                            <b-row class="col-md-12">
                                <b-col md="4" v-for="(filter , index) in computedFilters" :key="index">
                                    <div v-if="hasTimeSearch(filter)" :id="`input-group-${index}`" role="group" class="form-group input">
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
    import Statistics from "@/components/Statistics";
    import statistics from "./partials/statistics";
    import {firestore} from '../../../plugins/firebase'

    export default {
        components: {Statistics, ViewOrder, BarcodeOrder},
        data() {
            return {
                resource: 'order',
                statistics
            }
        },
        mixins: [list, order],
        mounted() {

            this.__firestoreGetNewOrder();
        },

        methods: {
            __firestoreGetNewOrder() {
                let _this = this;
                firestore.collection('apps').doc(localStorage.getItem('app_id')).collection('countries').doc(localStorage.getItem('country')).collection('orders')
                    .onSnapshot(function (snapshot) {
                        console.log(snapshot);
                        // if (_this.$refs.order_datatable)
                            _this.$refs.order_datatable.fetch();

                    });
            },
            onCreate() {
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
            hasTimeSearch(filter){
                return !(this.isDeliveryTypeOnTime && filter.label === 'order_time');
            },
            afterReload(data) {
                let statisticsData = data.extra;
                if (!statisticsData)
                    return;

                this.setStatisticByKey('in_progress', statisticsData.in_progress);
                this.setStatisticByKey('in_delivered', statisticsData.in_delivered);
                this.setStatisticByKey('delivered', statisticsData.delivered);
                this.setStatisticByKey('remaining', statisticsData.remaining);
            },
        },
        computed: {
            fetchEndPoint() {
                return this.route('order.today')
            },

            pageTitle() {
                return this.currentCountryDeliveryType==='on_time'?this.__trans('today_orders_on_time'):this.__trans('today_orders_times')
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

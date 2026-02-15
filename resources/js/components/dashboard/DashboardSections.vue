<template>
    <div class="card card-custom card-shadowless gutter-b card-stretch card-shadowless p-0">
        <!--begin::Nav Tabs-->


        <div class="row mb-2">
            <ul class="dashboard-tabs nav nav-pills nav-danger row row-paddingless m-0 p-0 flex-column flex-sm-row"
                role="tablist">

                <li v-for="(section , index) in sections"
                    class="nav-item d-flex col flex-grow-1 flex-shrink-0 mr-3 mb-3 mb-lg-0">
                    <a v-if="showTomorrowOrders(section)" :class="{ 'nav-link border py-10 d-flex flex-grow-1 rounded flex-column align-items-center' : true, 'active': section.key === tab.key }"
                       data-toggle="pill" @click="changeSection(section)" href="javascript:;">
                    <span class="nav-icon py-2 w-auto">
                        <span class="svg-icon svg-icon-3x">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Home/Library.svg-->
                            <inline-svg :src="section.icon"/>
                            <!--end::Svg Icon-->
                        </span>
                    </span>
                        <span class="nav-text font-size-lg py-2 font-weight-bold text-center"> {{ __trans(section.label)}}</span>
                    </a>
                </li>
            </ul>
        </div>
        <!--end::Nav Tabs-->
        <!--begin::Nav Content-->
        <div class="row">
            <v-tabs-items v-model="tab.key" class="dashboard-items">
                <v-tab-item v-for="(section , index) in sections" :key="`${section.key}_${index}`" :value="section.key">
                    <div class="card card-custom card-stretch gutter-b bg-light">
                        <!--begin::Header-->
                        <div class="card-header border-0 pt-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bolder text-dark"> {{ __trans(tab.label) }} </span>
                                <!--<span class="text-muted mt-3 font-weight-bold font-size-sm">More than 400+ new members</span>-->
                            </h3>
                            <div class="card-toolbar">
                                <!--<ul class="nav nav-pills nav-pills-sm nav-dark-75">-->
                                <!--<li class="nav-item">-->
                                <!--<a-->
                                <!--class="nav-link py-2 px-4"-->
                                <!--data-toggle="tab"-->
                                <!--:class="{ active: show === 'month' }"-->
                                <!--href="#kt_tab_pane_2_1"-->
                                <!--@click="show = 'month'"-->
                                <!--&gt;Month</a-->
                                <!--&gt;-->
                                <!--</li>-->
                                <!--<li class="nav-item">-->
                                <!--<a-->
                                <!--class="nav-link py-2 px-4"-->
                                <!--data-toggle="tab"-->
                                <!--:class="{ active: show === 'week' }"-->
                                <!--href="#kt_tab_pane_2_2"-->
                                <!--@click="show = 'week'"-->
                                <!--&gt;Week</a-->
                                <!--&gt;-->
                                <!--</li>-->
                                <!--<li class="nav-item">-->
                                <!--<a-->
                                <!--class="nav-link py-2 px-4"-->
                                <!--data-toggle="tab"-->
                                <!--:class="{ active: show === 'day' }"-->
                                <!--href="#kt_tab_pane_2_3"-->
                                <!--@click="show = 'day'"-->
                                <!--&gt;Day</a-->
                                <!--&gt;-->
                                <!--</li>-->
                                <!--</ul>-->
                            </div>
                        </div>
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-2 pb-0">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <v-basic-table :show-header="false" :columns="section.columns"
                                               :records="section.records ? section.records : []"
                                               :with-index="false" td-class="custom-td" :loading="loading">
                                </v-basic-table>
                            </div>
                            <!--end::Table-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <v-card flat>
                        <!--<v-card-text>{{ section.label }}</v-card-text>-->
                    </v-card>
                </v-tab-item>
            </v-tabs-items>        <!--end::Nav Content-->
        </div>
    </div>
</template>

<script>
    import BasicTable from '../../components/table/Basic'
    import permissions from "../../view/pages/role/partials/permissions";

    export default {
        name: "DashboardSections",
        props: {
            loading: {
                required: false,
                default: false
            },
            data: {
                required: false,
                default: {}
            }
        },
        components: {
            'v-basic-table':
            BasicTable,
        },
        mounted() {
            if (!this.tab.key)
                this.tab = this.sections[0];
            // if (this.currentCountryDeliveryType!=='on_time'){
            //     this.sections.push(
            //
            //     )



        },
        data() {
            return {
                tab: {
                    key: null
                },
                sections: [
                    {
                        label: 'latest_customers',
                        key: 'customers',
                        icon: '/media/svg/icons/Communication/Group.svg',
                        columns: [
                            {
                                label: 'full_name',
                                key: 'name',
                            },
                            {
                                label: 'mobile',
                                key: 'mobile',
                            },
                            {
                                label: 'device_type',
                                key: 'device_type',
                            },
                            {
                                label: 'created_at',
                                key: 'diff_created_at',
                            },
                        ]
                    },
                    {
                        label: 'online_messages',
                        key: 'messages',
                        icon: '/media/svg/icons/Communication/Mail-opened.svg',
                        columns: [
                            {
                                label: 'id',
                                key: 'id',
                            },
                            {
                                label: 'customer_name',
                                key: 'customer_name',
                            },
                            {
                                label: 'customer_mobile',
                                key: 'customer_mobile',
                            },

                            {
                                label: 'created_at',
                                key: 'updatedAt',
                            },
                        ]
                    },
                    {
                        label:this.isDeliveryTypeOnTime? 'today_orders_on_time':'today_orders_times',
                        key: 'today_orders',
                        icon: '/media/svg/icons/Shopping/Cart1.svg',
                        columns: [
                            {
                                label: 'customer_name',
                                key: 'customer_name',
                            },
                            {
                                label: 'customer_mobile',
                                key: 'customer_mobile',
                            },
                            {
                                label: 'order_time',
                                key: 'order_time',
                            },
                            {
                                label: 'total',
                                key: 'total',
                            },
                            {
                                label: 'delivery_address',
                                key: 'delivery_address',
                            },
                        ]
                    },
                    {
                        label: 'tomorrow_orders',
                        key: 'tomorrow_orders',
                        icon: '/media/svg/icons/Shopping/Bag2.svg',
                        columns: [
                            {
                                label: 'customer_name',
                                key: 'customer_name',
                            },
                            {
                                label: 'customer_mobile',
                                key: 'customer_mobile',
                            },
                            {
                                label: 'order_time',
                                key: 'order_time',
                            },
                            {
                                label: 'total',
                                key: 'total',
                            },
                            {
                                label: 'delivery_address',
                                key: 'delivery_address',
                            },
                        ]
                    },

                ]
            };
        },
        computed: {

        },
        methods: {
            changeSection(section) {
                this.tab = section;
            },
            showTomorrowOrders(section) {


                return !(this.isDeliveryTypeOnTime && section.key === 'tomorrow_orders');

            },
            setRecordsByKey(key, attribute, data) {
                data = data || this.data;
                let section = this.findSectionByKey(key);
                console.log('section', section);
                if (!section)
                    return;
                section.records = _.get(data, attribute);
            },
            findSectionByKey(key) {
                return _.find(this.sections, function (section) {
                    return section.key === key;
                })
            }
        },
        watch: {
            data: function (newVal) {
                this.setRecordsByKey('customers', 'customers', newVal);
                this.setRecordsByKey('today_orders', 'today_orders', newVal);
                this.setRecordsByKey('tomorrow_orders', 'tomorrow_orders', newVal);
                this.setRecordsByKey('messages', 'messages', newVal);
            }
        }
    };
</script>
<style>
    ul.dashboard-tabs.nav.nav-pills.nav-danger.row.row-paddingless.m-0.p-0.flex-column.flex-sm-row {
        max-height: 50% !important;
    }
    .v-window.dashboard-items.v-item-group.theme--light.v-tabs-items {
        width: 100% !important;
    }

    /*.v-window.dashboard-items.v-item-group.theme--light.v-tabs-items {*/
    /*min-height: 70%;*/
    /*}*/
</style>

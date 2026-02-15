<template>
    <div class="topbar-item mr-4">
        <div class="btn btn-icon btn-sm btn-clean btn-text-dark-75" @click="fetch" id="kt_quick_panel_toggle">
            <span class="svg-icon svg-icon-lg">
                <!--<inline-svg src="/media/svg/icons/Media/Equalizer.svg"/>-->
                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2020-12-28-020759/theme/html/demo1/dist/../src/media/svg/icons/General/Notifications1.svg--><svg
                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                        height="24px" viewBox="0 0 24 24" version="1.1">
    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
        <path d="M17,12 L18.5,12 C19.3284271,12 20,12.6715729 20,13.5 C20,14.3284271 19.3284271,15 18.5,15 L5.5,15 C4.67157288,15 4,14.3284271 4,13.5 C4,12.6715729 4.67157288,12 5.5,12 L7,12 L7.5582739,6.97553494 C7.80974924,4.71225688 9.72279394,3 12,3 C14.2772061,3 16.1902508,4.71225688 16.4417261,6.97553494 L17,12 Z"
              fill="#000000"/>
        <rect fill="#000000" opacity="0.3" x="10" y="16" width="4" height="4" rx="2"/>
    </g>
</svg><!--end::Svg Icon--></span>
            </span>
        </div>

        <!-- begin::Quick Panel -->
        <div id="kt_quick_panel" ref="kt_quick_panel" class="offcanvas offcanvas-right pt-5 pb-10"
             style="overflow: hidden;">
            <div v-show="!loading">
                <!--begin::Header-->
                <div class="offcanvas-header offcanvas-header-navs d-flex align-items-center justify-content-between mb-5">
                    <ul class="nav nav-bold nav-tabs nav-tabs-line nav-tabs-line-3x nav-tabs-primary flex-grow-1 px-10"
                        role="tablist">
                        <li class="nav-item  nav-notification">
                            <a class="nav-link active"
                               v-on:click="setActiveTab"
                               data-tab="0"
                               data-toggle="tab"
                               href="#"
                               role="tab"
                               aria-selected="true">
                                {{ __trans('order_notifications') }}
                            </a>
                        </li>
                        <li class="nav-item  nav-notification">
                            <a class="nav-link"
                               v-on:click="setActiveTab"
                               data-tab="1"
                               data-toggle="tab"
                               href="#"
                               role="tab"
                               aria-selected="false">
                                {{ __trans('customer_notifications') }}
                            </a>
                        </li>
                    </ul>
                    <div class="offcanvas-close mt-n1 pr-5">
                        <a href="#"
                           class="btn btn-xs btn-icon btn-light btn-hover-primary"
                           id="kt_quick_panel_close">
                            <i class="ki ki-close icon-xs text-muted"></i>
                        </a>
                    </div>

                </div>
                <!--end::Header-->

                <div class="offcanvas-content px-10">
                    <div class="tab-content">
                        <b-tabs class="hide-tabs" v-model="tabIndex">
                            <b-tab active>
                                <div class="scroll pr-7 mr-n7" id="kt_quick_panel_logs">
                                    <!--begin::Nav-->
                                    <div class="navi navi-icon-circle navi-spacer-x-0">
                                        <template v-for="(item, i) in orderNotifications">
                                            <!--begin::Item-->
                                            <a href="javascript:;" @click="handleNotificationClick(item)"
                                               class="navi-item" v-bind:key="i">
                                                <div class="navi-link rounded">
                                                    <div class="symbol symbol-50 mr-3">
                                                        <div class="symbol-label">
                                                            <i class="icon-lg" v-bind:class="item.icon"/>
                                                        </div>
                                                    </div>
                                                    <div class="navi-text">
                                                        <div class="font-size-lg kt-notification-txt">
                                                            {{ item.title }}
                                                        </div>
                                                        <div class="text-muted">
                                                            {{ item.diff_created_at }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <!--end::Item-->
                                        </template>
                                        <div class="my-2" style="justify-content: center"
                                             @click="$router.push({name : 'notification.all'})">
                                            <v-btn text color="error"> {{ __trans('show_all')}}</v-btn>
                                        </div>
                                    </div>
                                </div>
                            </b-tab>

                            <b-tab>
                                <div class="scroll pr-7 mr-n7" id="kt_quick_panel_notifications">
                                    <!--begin::Nav-->
                                    <div class="navi navi-icon-circle navi-spacer-x-0">
                                        <template v-for="(item, i) in customerNotifications">
                                            <!--begin::Item-->
                                            <a href="javascript:;" @click="handleNotificationClick(item)"
                                               class="navi-item" v-bind:key="i">
                                                <div class="navi-link rounded">
                                                    <div class="symbol symbol-50 mr-3">
                                                        <div class="symbol-label">
                                                            <i class="icon-lg" v-bind:class="item.icon"/>
                                                        </div>
                                                    </div>
                                                    <div class="navi-text">
                                                        <div class="font-size-lg kt-notification-txt">
                                                            {{ item.title }}
                                                        </div>
                                                        <div class="text-muted">
                                                            {{ item.diff_created_at }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                            <!--end::Item-->

                                        </template>
                                        <div class="my-2" @click="$router.push({name : 'notification.all'})">
                                            <v-btn text color="error"> {{ __trans('show_all')}}</v-btn>
                                        </div>
                                    </div>
                                </div>
                            </b-tab>

                        </b-tabs>

                    </div>
                </div>
            </div>
            <div v-show="loading" class="skeleton-container">
                <v-skeleton-loader type="card-heading"></v-skeleton-loader>
                <v-sheet class="pt-3">
                    <v-skeleton-loader v-for="i in 7" v-bind="attrs" :key="`skeleton_${i}`"
                                       type="list-item-avatar-two-line"></v-skeleton-loader>
                </v-sheet>
            </div>

        </div>


        <!-- end::Quick Panel -->
        <ViewOrder :show="viewDialog" :data="item" @close="onCloseDialog"></ViewOrder>
    </div>
</template>

<style lang="scss">
    /* hide default vue-bootstrap tab links */
    .hide-tabs > div:not(.tab-content) {
        display: none;
    }
</style>

<script>
    import KTLayoutQuickPanel from "@/assets/js/layout/extended/quick-panel.js";
    import ViewOrder from '../../../pages/order/partials/ViewOrder'
    import {notification} from "../../../../mixins";

    export default {
        name: "KTQuickPanel",
        components: {
            ViewOrder
        },
        mixins : [notification],
        data() {
            return {
                attrs: {
                    class: 'mb-6',
                    boilerplate: true,
                    elevation: 2,
                },
                tabIndex: 0,
                loading: true,
                list1: [
                    {
                        title: "Top Authors",
                        desc: "Most Successful Fellas",
                        alt: "+82$",
                        svg: "/media/svg/misc/006-plurk.svg"
                    },
                    {
                        title: "Popular Authors",
                        desc: "Most Successful Fellas",
                        alt: "+280$",
                        svg: "/media/svg/misc/006-plurk.svg"
                    },
                    {
                        title: "New Users",
                        desc: "Most Successful Fellas",
                        alt: "+4500$",
                        svg: "/media/svg/misc/015-telegram.svg"
                    },
                    {
                        title: "Active Customers",
                        desc: "Most Successful Fellas",
                        alt: "+4500$",
                        svg: "/media/svg/misc/003-puzzle.svg"
                    }
                ],
                list2: [
                    {
                        title: "Another purpose persuade",
                        desc: "Due in 2 Days",
                        alt: "+28%",
                        svg: "/media/svg/icons/Home/Library.svg",
                        type: "warning"
                    },
                    {
                        title: "Would be to people",
                        desc: "Due in 2 Days",
                        alt: "+50%",
                        svg: "/media/svg/icons/Communication/Write.svg",
                        type: "success"
                    },
                    {
                        title: "Purpose would be to persuade",
                        desc: "Due in 2 Days",
                        alt: "-27%",
                        svg: "/media/svg/icons/Communication/Group-chat.svg",
                        type: "danger"
                    },
                    {
                        title: "The best product",
                        desc: "Due in 2 Days",
                        alt: "+8%",
                        svg: "/media/svg/icons/General/Attachment2.svg",
                        type: "info"
                    }
                ],
                list3: [
                    {
                        title: "5 new user generated report",
                        desc: "Reports based on sales",
                        icon: "flaticon-bell text-success"
                    },
                    {
                        title: "2 new items submited",
                        desc: "by Grog John",
                        icon: "flaticon2-box text-danger"
                    },
                    {
                        title: "79 PSD files generated",
                        desc: "Reports based on sales",
                        icon: "flaticon-psd text-primary"
                    },
                    {
                        title: "$2900 worth producucts sold",
                        desc: "Total 234 items",
                        icon: "flaticon2-supermarket text-warning"
                    },
                    {
                        title: "4.5h-avarage response time",
                        desc: "Fostest is Barry",
                        icon: "flaticon-paper-plane-1 text-success"
                    },
                    {
                        title: "3 Defence alerts",
                        desc: "40% less alerts thar last week",
                        icon: "flaticon-safe-shield-protection text-danger"
                    },
                    {
                        title: "Avarage 4 blog posts per author",
                        desc: "Most posted 12 time",
                        icon: "flaticon-notepad text-primary"
                    },
                    {
                        title: "16 authors joined last week",
                        desc: "9 photodrapehrs, 7 designer",
                        icon: "flaticon-users-1 text-warning"
                    },
                    {
                        title: "2 new items have been submited",
                        desc: "by Grog John",
                        icon: "flaticon2-box text-info"
                    },
                    {
                        title: "2.8 GB-total downloads size",
                        desc: "Mostly PSD end  AL concepts",
                        icon: "flaticon2-download text-success"
                    },
                    {
                        title: "$2900 worth producucts sold",
                        desc: "Total 234 items",
                        icon: "flaticon2-supermarket text-danger"
                    },
                    {
                        title: "7 new user generated report",
                        desc: "Reports based on sales",
                        icon: "flaticon-bell text-primary"
                    },
                    {
                        title: "4.5h-avarage response time",
                        desc: "Fostest is Barry",
                        icon: "flaticon-paper-plane-1 text-success"
                    }
                ],
                orderNotifications: [],
                customerNotifications: []
            };
        },
        mounted() {
            // Init Quick Offcanvas Panel
            KTLayoutQuickPanel.init(this.$refs["kt_quick_panel"]);
        },
        methods: {
            /**
             * Set current active on click
             * @param event
             */
            setActiveTab(event) {
                const tab = event.target.closest('[role="tablist"]');
                const links = tab.querySelectorAll(".nav-link");
                // remove active tab links
                for (let i = 0; i < links.length; i++) {
                    links[i].classList.remove("active");
                }

                // set clicked tab index to bootstrap tab
                this.tabIndex = parseInt(event.target.getAttribute("data-tab"));

                // set current active tab
                event.target.classList.add("active");
            },
            fetch() {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route('notification.latest'),
                    {},
                    function ({data}) {
                        _this.orderNotifications = _.map(data.data.orders, function (notification, index) {
                            notification.icon = `flaticon2-supermarket ${notification.read_at ? 'text-success' : 'text-danger'} `;
                            return notification;
                        });
                        _this.customerNotifications = _.map(data.data.customers, function (notification, index) {
                            notification.icon = `flaticon-users-1 ${notification.read_at ? 'text-warning' : 'text-danger'} `;
                            return notification;
                        });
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
<style>
    .skeleton-container {
        padding: 0 3% 0 3%;
    }

    .nav-notification a.nav-link {
        font-size: 14px;
        font-weight: 600 !important;
    }

    li.nav-item.nav-notification {
        margin: 0 10px 0 10px !important;
    }

    .kt-notification-txt {
        font-size: 14px;
        font-weight: 600 !important;
        text-align: right;
        margin-right: 15px;
    }
</style>
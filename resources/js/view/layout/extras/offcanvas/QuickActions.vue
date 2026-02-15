<template>
    <div class="topbar-item mr-4">
        <div id="kt_quick_actions_toggle">
            <a href="#" class="btn btn-icon btn-sm btn-clean btn-text-dark-75">
        <span class="svg-icon svg-icon-lg">
          <inline-svg src="/media/svg/icons/Layout/Layout-4-blocks.svg"/>
        </span>
            </a>
        </div>

        <div
                id="kt_quick_actions"
                ref="kt_quick_actions"
                class="offcanvas offcanvas-right p-10"
        >
            <!--begin::Header-->
            <div
                    class="offcanvas-header d-flex align-items-center justify-content-between pb-10"
            >
                <h3 class="font-weight-bold m-0">
                    {{ __trans('quick_actions') }}
                    <!--<small class="text-muted font-size-sm ml-2">{{  }}</small>-->
                </h3>
                <a
                        href="#"
                        class="btn btn-xs btn-icon btn-light btn-hover-primary"
                        id="kt_quick_actions_close"
                >
                    <i class="ki ki-close icon-xs text-muted"></i>
                </a>
            </div>
            <!--end::Header-->
            <!--begin::Content-->
            <div class="offcanvas-content pr-5 mr-n5">
                <div class="row gutter-b">
                    <!--begin::Item-->
                    <div v-for="quickAction in quickActions" class="col-6">
                        <router-link :to="quickAction.route"  v-if="hasPermission(quickAction)"
                                     class="btn btn-block btn-light btn-hover-primary quick-action text-dark-50 text-center py-10 px-5">
                            <span class="svg-icon svg-icon-3x svg-icon-primary m-0">
                                <inline-svg :src="quickAction.icon"/>
                            </span>
                            <span class="d-block font-weight-bold font-size-h6 mt-2">{{ __trans(quickAction.label)}}</span>
                        </router-link>
                        <a href="#"
                           style=""
                        >

                        </a>
                    </div>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <!--<div class="col-6">-->
                    <!--<a-->
                    <!--href="#"-->
                    <!--class="btn btn-block btn-light btn-hover-primary text-dark-50 text-center py-10 px-5"-->
                    <!--&gt;-->
                    <!--<span class="svg-icon svg-icon-3x svg-icon-primary m-0">-->
                    <!--&lt;!&ndash;begin::Svg Icon | path:assets/media/svg/icons/Communication/Mail-attachment.svg&ndash;&gt;-->
                    <!--<inline-svg-->
                    <!--src="/media/svg/icons/Communication/Mail-attachment.svg"-->
                    <!--/>-->
                    <!--&lt;!&ndash;end::Svg Icon&ndash;&gt;-->
                    <!--</span>-->
                    <!--<span class="d-block font-weight-bold font-size-h6 mt-2">Members</span>-->
                    <!--</a>-->
                    <!--</div>-->
                    <!--end::Item-->
                </div>
                <!--<div class="row gutter-b">-->
                <!--&lt;!&ndash;begin::Item&ndash;&gt;-->
                <!--<div class="col-6">-->
                <!--<a-->
                <!--href="#"-->
                <!--class="btn btn-block btn-light btn-hover-primary text-dark-50 text-center py-10 px-5"-->
                <!--&gt;-->
                <!--<span class="svg-icon svg-icon-3x svg-icon-primary m-0">-->
                <!--&lt;!&ndash;begin::Svg Icon | path:assets/media/svg/icons/Shopping/Box2.svg&ndash;&gt;-->
                <!--<inline-svg src="/media/svg/icons/Shopping/Box2.svg"/>-->
                <!--&lt;!&ndash;end::Svg Icon&ndash;&gt;-->
                <!--</span>-->
                <!--<span class="d-block font-weight-bold font-size-h6 mt-2"-->
                <!--&gt;Projects</span-->
                <!--&gt;-->
                <!--</a>-->
                <!--</div>-->
                <!--&lt;!&ndash;end::Item&ndash;&gt;-->
                <!--&lt;!&ndash;begin::Item&ndash;&gt;-->
                <!--<div class="col-6">-->
                <!--<a-->
                <!--href="#"-->
                <!--class="btn btn-block btn-light btn-hover-primary text-dark-50 text-center py-10 px-5"-->
                <!--&gt;-->
                <!--<span class="svg-icon svg-icon-3x svg-icon-primary m-0">-->
                <!--&lt;!&ndash;begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg&ndash;&gt;-->
                <!--<inline-svg src="/media/svg/icons/Communication/Group.svg"/>-->
                <!--&lt;!&ndash;end::Svg Icon&ndash;&gt;-->
                <!--</span>-->
                <!--<span class="d-block font-weight-bold font-size-h6 mt-2"-->
                <!--&gt;Customers</span-->
                <!--&gt;-->
                <!--</a>-->
                <!--</div>-->
                <!--&lt;!&ndash;end::Item&ndash;&gt;-->
                <!--</div>-->
                <!--<div class="row gutter-b">-->
                <!--&lt;!&ndash;begin::Item&ndash;&gt;-->
                <!--<div class="col-6">-->
                <!--<a-->
                <!--href="#"-->
                <!--class="btn btn-block btn-light btn-hover-primary text-dark-50 text-center py-10 px-5"-->
                <!--&gt;-->
                <!--<span class="svg-icon svg-icon-3x svg-icon-primary m-0">-->
                <!--&lt;!&ndash;begin::Svg Icon | path:assets/media/svg/icons/Shopping/Chart-bar1.svg&ndash;&gt;-->
                <!--<inline-svg src="/media/svg/icons/Shopping/Chart-bar1.svg"/>-->
                <!--&lt;!&ndash;end::Svg Icon&ndash;&gt;-->
                <!--</span>-->
                <!--<span class="d-block font-weight-bold font-size-h6 mt-2"-->
                <!--&gt;Email</span-->
                <!--&gt;-->
                <!--</a>-->
                <!--</div>-->
                <!--&lt;!&ndash;end::Item&ndash;&gt;-->
                <!--&lt;!&ndash;begin::Item&ndash;&gt;-->
                <!--<div class="col-6">-->
                <!--<a-->
                <!--href="#"-->
                <!--class="btn btn-block btn-light btn-hover-primary text-dark-50 text-center py-10 px-5"-->
                <!--&gt;-->
                <!--<span class="svg-icon svg-icon-3x svg-icon-primary m-0">-->
                <!--&lt;!&ndash;begin::Svg Icon | path:assets/media/svg/icons/Design/Color-profile.svg&ndash;&gt;-->
                <!--<inline-svg src="/media/svg/icons/Design/Color-profile.svg"/>-->
                <!--&lt;!&ndash;end::Svg Icon&ndash;&gt;-->
                <!--</span>-->
                <!--<span class="d-block font-weight-bold font-size-h6 mt-2"-->
                <!--&gt;Settings</span-->
                <!--&gt;-->
                <!--</a>-->
                <!--</div>-->
                <!--&lt;!&ndash;end::Item&ndash;&gt;-->
                <!--</div>-->
                <!--<div class="row">-->
                <!--&lt;!&ndash;begin::Item&ndash;&gt;-->
                <!--<div class="col-6">-->
                <!--<a-->
                <!--href="#"-->
                <!--class="btn btn-block btn-light btn-hover-primary text-dark-50 text-center py-10 px-5"-->
                <!--&gt;-->
                <!--<span class="svg-icon svg-icon-3x svg-icon-primary m-0">-->
                <!--&lt;!&ndash;begin::Svg Icon | path:assets/media/svg/icons/Shopping/Euro.svg&ndash;&gt;-->
                <!--<inline-svg src="/media/svg/icons/Shopping/Euro.svg"/>-->
                <!--&lt;!&ndash;end::Svg Icon&ndash;&gt;-->
                <!--</span>-->
                <!--<span class="d-block font-weight-bold font-size-h6 mt-2"-->
                <!--&gt;Orders</span-->
                <!--&gt;-->
                <!--</a>-->
                <!--</div>-->
                <!--&lt;!&ndash;end::Item&ndash;&gt;-->
                <!--</div>-->
            </div>
            <!--end::Content-->
        </div>
    </div>
</template>

<script>
    import KTLayoutQuickUser from "@/assets/js/layout/extended/quick-actions.js";

    import quickActions from '@/config/quickActions';
    import {getScopes} from "../../../../core/services/jwt.service";

    export default {
        name: "KTQuickActions",
        data() {
            return {
                quickActions
            }
        },
        mounted() {
            // Init Quick User Panel
            KTLayoutQuickUser.init(this.$refs["kt_quick_actions"]);
        },
        methods: {
            hasPermission(item) {
                let scopes = getScopes();

                let route = item.route && item.route.name ? item.route.name : "";
                return (scopes && route && scopes.length > 0 && scopes.includes(route))  ;
                // return true;
            }
        },
        computed: {}
    };
</script>
<style>
    .quick-action {
        min-height: 174px;
    }
</style>

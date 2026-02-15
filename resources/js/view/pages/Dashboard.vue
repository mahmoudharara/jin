\<template>
    <div>
        <!--begin::Dashboard-->
        <div class="row">
            <div class="col-xl-8">
                <DashboardSections :data="data" :loading="loading"></DashboardSections>
            </div>
            <div class="col-xl-4">
                <DashboardStatistics :data="data" :loading="loading"></DashboardStatistics>
            </div>
        </div>

        <!--<div class="row">-->
            <!--<Map></Map>-->
        <!--</div>-->
        <!--<div class="row">-->
        <!--<div class="col-xl-8">-->
        <!--<ListWidget5></ListWidget5>-->
        <!--</div>-->
        <!--<div class="col-xl-4">-->
        <!--<AdvancedTableWidget2></AdvancedTableWidget2>-->
        <!--</div>-->
        <!--</div>-->

        <!--<div class="row">-->
        <!--<div class="col-xl-8">-->
        <!--<ListWidget3></ListWidget3>-->
        <!--</div>-->
        <!--<div class="col-xl-4">-->
        <!--<ListWidget10></ListWidget10>-->
        <!--</div>-->
        <!--</div>-->

        <!--<div class="row">-->
        <!--<div class="col-xl-4">-->
        <!--<ListWidget11></ListWidget11>-->
        <!--</div>-->
        <!--<div class="col-xl-8">-->
        <!--<ListWidget12></ListWidget12>-->
        <!--</div>-->
        <!--</div>-->

        <!--<div class="row">-->
        <!--<div class="col-lg-8">-->
        <!--<ListWidget8></ListWidget8>-->
        <!--</div>-->
        <!--<div class="col-lg-4">-->
        <!--<ListWidget2></ListWidget2>-->
        <!--</div>-->
        <!--</div>-->
        <!--end::Dashboard-->
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import DashboardSections from "@/components/dashboard/DashboardSections";
    import DashboardStatistics from "@/components/dashboard/DashboardStatistics";
    import Map from "@/components/Map";

    export default {
        name: "dashboard",
        data() {
            return {
                loading: true,
                data: null
            }
        },
        components: {
            Map,
            DashboardSections,
            DashboardStatistics,
            // AdvancedTableWidget2,
            // EngageWidget1,
            // ListWidget1,
            // ListWidget2,
            // ListWidget3,
            // ListWidget5,
            // ListWidget8,
            // ListWidget10,
            // ListWidget11,
            // ListWidget12
        },
        mounted() {
            this.$store.dispatch(SET_BREADCRUMB, [{title: "Dashboard"}]);
            this.fetch();
            let _this = this;
            _this.$root.$on('country-changed', function (resource) {
                if( this.$route.name==='dashboard')
                this.$router.go(0);
                // _this.fetch();
            });
        },
        methods: {
            fetch() {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route('dashboard.fetch'),
                    {},
                    function ({data}) {
                        _this.data = data.data;
                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },

            setActiveTab1(event) {
                this.tabIndex = this.setActiveTab(event);
            },
            setActiveTab2(event) {
                this.tabIndex2 = this.setActiveTab(event);
            },
            /**
             * Set current active on click
             * @param event
             */
            setActiveTab(event) {
                // get all tab links
                const tab = event.target.closest('[role="tablist"]');
                const links = tab.querySelectorAll(".nav-link");
                // remove active tab links
                for (let i = 0; i < links.length; i++) {
                    links[i].classList.remove("active");
                }

                // set current active tab
                event.target.classList.add("active");

                // set clicked tab index to bootstrap tab
                return parseInt(event.target.getAttribute("data-tab"));
            }
        }
    };
</script>

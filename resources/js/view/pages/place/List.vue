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
            <CategoryPlaceOrder :show="categoryPlaceDialog" :data="item" @close="categoryPlaceDialog = false"></CategoryPlaceOrder>
            <WorkingTimes  :show="workingTimesDialog" :data="item" @close="workingTimesDialog = false"></WorkingTimes>
            <MapDialog :show="mapDialog" :data="item" @close="mapDialog = false"></MapDialog>
        </v-row>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list} from '../../../mixins'
    import CategoryPlaceOrder from './partials/CategoryPlaceOrder';
    import WorkingTimes from './partials/WorkingTimes';
    import MapDialog from './partials/MapDialog';
    export default {
        components: {
            CategoryPlaceOrder,
            WorkingTimes,
            MapDialog
        },
        data() {
            return {
                resource: 'location',
                categoryPlaceDialog : false,
                workingTimesDialog : false,
                mapDialog : false,
                item: null,

            }
        },
        mixins: [list],
        computed:{

        },
        methods: {
            onCreate() {
                let _this = this;


                _this.onActionClick('delivery', function (row, action) {
                    _this.item = row;
                    _this.categoryPlaceDialog = !_this.categoryPlaceDialog;
                });
                _this.onActionClick('location', function (row, action) {
                    _this.item = row;
                    _this.mapDialog = !_this.mapDialog;
                });
                _this.onActionClick('working_time', function (row, action) {
                    _this.item = row;
                    _this.workingTimesDialog = !_this.workingTimesDialog;
                });
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },

    };
</script>

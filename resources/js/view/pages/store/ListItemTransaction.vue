<template>
    <div>

        <TransactionMainData :total="total" :amount="amount" :unit_name="unit_name" :item_name="item_name"
                             :location_name="location_name" :item_image="item_image"></TransactionMainData>

        <KTCodePreview v-bind:title="pageTitle" :hideButtons="true">
            <template v-slot:preview>
                <div>

                    <c-data-table ref="datatable" :resourceName="resource" :EndPoint="fetchEndPoint"
                                  @data-fetched="onFetch"/>
                </div>
            </template>
        </KTCodePreview>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list} from "../../../mixins";
    import TransactionMainData from "./partials/TransactionMainData";
    import TransactionsDialog from "./partials/TransactionsDialog";

    export default {
        data() {
            return {
                resource: 'storeItemTransaction',
                item_name: '',
                item_image: '',
                location_name: '',
                unit_name: '',
                extra: '',
                total: '',
                amount: '',
            }
        },
        components: {TransactionsDialog, TransactionMainData},
        mixins: [list],
        methods: {
            onCreate() {

                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"},
                ]);


            },
            afterReload(data) {
                this.item_name = this.data && this.data.extra && this.data.extra.item ? this.data.extra.item['locale_name'] : '';
                this.item_image = this.data && this.data.extra && this.data.extra.item ? this.data.extra.item['image_url'] : '';
                this.location_name = this.data && this.data.extra && this.data.extra.location ? this.data.extra.location['locale_name'] : '';
                this.unit_name = this.data && this.data.extra && this.data.extra.item ? this.data.extra.item['locale_unit'] : '';
                this.total = this.data && this.data.paginator && this.data.paginator.total ? this.data.paginator.total : 0;
                this.amount = this.data && this.data.extra && this.data.extra.item_store ? this.data.extra.item_store['amount'] : 0;
                this.extra = this.data && this.data.extra ? this.data.extra : '';


            },
        },
        computed: {
            __getLocationId: function () {
                return this.$route && this.$route.params && this.$route.params['location_id'] ? this.$route.params['location_id'] : 0;
            },
            __getId: function () {
                return this.$route && this.$route.params && this.$route.params['item_id'] ? this.$route.params['item_id'] : 0;
            },

            fetchEndPoint: function () {
                return this.route(`${this.resource}.transactions`, this.__getId, this.__getLocationId);
            },

        },


        watch: {
            data: function (newVal) {
                // this.$set(this.statistics[0], 'value', newVal.extra ? newVal.extra.name_ar : '');
                // this.$set(this.statistics[1], 'value', newVal.extra ? newVal.extra.price : '');

            }

        }
    };
</script>

<template>

    <div class="card card-custom gutter-b">
        <TransactionsDialog></TransactionsDialog>
        <div class="card-body">
            <div class="d-flex  ">
                <div class="flex-shrink-0 mr-7 mt-lg-0 mt-3">
                    <div v-if="item_image" class="symbol symbol-50 symbol-lg-120"><img :src=item_image alt="image">
                    </div>
                    <v-list-item-avatar v-else tile size="80" color="grey"></v-list-item-avatar>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between flex-wrap mt-1">
                        <div class="d-flex mr-3"><a href="#"
                                                    class="text-dark-75 text-hover-primary font-size-h5 font-weight-bold mr-3">{{item_name}}</a><a
                            href="#"> </a>
                        </div>
                        <div class="my-lg-0 my-3"><a @click="openModal"
                            href="#" class="btn btn-sm btn-info font-weight-bolder text-uppercase">{{__trans('add_transaction')}}</a></div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between mt-1">

                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                <!--begin::Item-->
                                <tr>
                                    <td class="font-size-lg font-weight-bolder text-dark-75 align-middle w-150px pb-6">
                                        {{__trans('unit')}}
                                    </td>
                                    <td class="font-weight-bold text-muted text-right align-middle pb-6">{{unit_name}}
                                    </td>


                                    <td class="font-size-lg font-weight-bolder text-dark-75 align-middle w-150px pb-6">
                                        {{__trans('store.name')}}
                                    </td>
                                    <td class="font-weight-bold text-muted text-right align-middle pb-6">
                                        {{location_name}}
                                    </td>


                                    <td class="font-size-lg font-weight-bolder text-dark-75 align-middle w-150px pb-6">

                                        {{__trans('transactions_number')}}
                                    </td>
                                    <td class="font-weight-bold text-muted text-right align-middle pb-6">{{total}}</td>


                                </tr>
                                <tr>


                                    <!--                                    <td class="font-size-lg font-weight-bolder text-dark-75 align-middle w-150px pb-6">-->
                                    <!--                                        {{__trans('average_prices')}}-->
                                    <!--                                    </td>-->
                                    <!--                                    <td class="font-weight-bold text-muted text-right align-middle pb-6">4600 Users</td>-->
                                    <td class="font-size-lg font-weight-bolder text-dark-75 align-middle w-150px pb-6">
                                        {{__trans('remaining_quantity')}}
                                    </td>
                                    <td class="font-weight-bold text-muted text-right align-middle pb-6">{{amount}}</td>

                                </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</template>

<script>
    import {formBuilder} from '@/mixins'
    import TransactionsDialog from "./TransactionsDialog";

    export default {
        components: {TransactionsDialog},
        mixins: [formBuilder],
        props: {
            item_name: {
                required: true,
            },
            location_name: {
                required: true,
            },

            item_image: {
                required: true,
            },
            unit_name: {
                required: true,
            },
            total: {
                required: true,
            },
            amount: {
                required: true,
            },


        },
        methods: {
            openModal() {
                this.$root.$emit('item-transaction-dialog', this.item)
            }
        },
        data() {
            return {
                item: null,


            }
        },


    };
</script>


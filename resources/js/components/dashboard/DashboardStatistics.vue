<template>
    <div class="card card-custom gutter-b card-stretch card-shadowless">
        <div class="card-body p-0 d-flex">
            <div class="card-body-custom d-flex align-items-start justify-content-start flex-grow-1 bg-light-primary p-8 card-rounded flex-grow-1 position-relative">
                <div class="card-background"></div>

                <!--<div class="position-absolute right-0 bottom-0 mr-5 overflow-hidden">-->
                <!--<img src="/media/svg/illustrations/data-points.svg"-->
                <!--class="max-h-100px max-h-xl-275px mb-n20"-->
                <!--alt=""-->
                <!--/>-->
                <!--</div>-->
                <div class="d-flex flex-column align-items-start flex-grow-1 h-100">
                    <div class="p-1 flex-grow-1">
                        <h4 class="text-primary font-weight-bolder"> {{ __trans('customers_count')}}</h4>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __get(data,'customer_count') }}
                        </p>
                    </div>
                    <div class="p-1 flex-grow-1">
                        <h4 class="text-primary font-weight-bolder"> {{ this.isDeliveryTypeOnTime? __trans('today_orders_on_time'):__trans('today_orders_times')}}</h4>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('count')}} : {{ __get(data,'order_today.count') }}
                        </p>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('total')}} : {{ __get(data,'order_today.total') }}
                        </p>
                    </div>
                    <div class="p-1 flex-grow-1" v-if="!this.isDeliveryTypeOnTime">
                        <h4 class="text-primary font-weight-bolder"> {{ __trans('tomorrow_orders')}}</h4>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('count')}} : {{ __get(data,'order_tomorrow.count') }}
                        </p>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('total')}} : {{ __get(data,'order_tomorrow.total') }}
                        </p>
                    </div>

                    <div class="p-1 flex-grow-1">
                        <h4 class="text-primary font-weight-bolder"> {{ __trans('order_last_week')}}</h4>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('count')}} : {{ __get(data,'order_last_week.count') }}
                        </p>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('total')}} : {{ __get(data,'order_last_week.total') }}
                        </p>
                    </div>

                    <div class="p-1 flex-grow-1">
                        <h4 class="text-primary font-weight-bolder"> {{ __trans('order_last_month')}}</h4>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('count')}} : {{ __get(data,'order_last_month.count') }}
                        </p>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('total')}} : {{ __get(data,'order_last_month.total') }}
                        </p>
                    </div>
                    <div class="p-1 flex-grow-1">
                        <h4 class="text-primary font-weight-bolder"> {{ __trans('order_last_year')}}</h4>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('count')}} : {{ __get(data,'order_last_year.count') }}
                        </p>
                        <p class="text-dark-50 font-weight-bold mt-3">
                            {{ __trans('total')}} : {{ __get(data,'order_last_year.total') }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "DashboardStatistics",
        props: {
            data: {
                required: false
            }
        }
    }
</script>

<style>
    img.max-h-100px.max-h-xl-275px.mb-n20 {
        height: 180px !important;
        margin: 0 20px 0 0 !important;
    }

    .card-background {
        background-size: cover;
        position: absolute;
        z-index: -1;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        background-image: url(/media/svg/illustrations/data-points.svg);
        opacity: .15;
        width: 100%;
        height: 100%;
    }

    .card-body-custom {
        position: relative;
        z-index: 1;
    }

</style>

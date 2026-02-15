<template>
    <div class="row order-status">
        <div class="avatar-container mt-2" v-for="index in 3">
            <v-avatar @click="updateStatus(index)" :color="__isChecked(index) ? 'success' : 'warning'" size="28">
                <v-icon dark>{{__isChecked(index) ? 'fas fa-check' : 'la la-close'}}</v-icon>
            </v-avatar>
            <span class="delivery-status-text"> {{__trans(`delivery_status_${index}`)}}</span>
        </div>
    </div>
</template>

<script>
    export default {
        name: "OrderStatus",
        props: {
            item: {
                required: true
            }
        },
        data() {
            return {
                loading: false
            }
        },
        methods: {
            updateStatus(index) {
                let _this = this;
                // if (_this.__isChecked(index))
                //     return;

                _this.loading = true;
                _this.request(
                    _this.route('order.update_status', _this.__getId),
                    {
                        delivery_status: index
                    },
                    function () {
                        _this.$emit('updated', _this.item);

                        _this.$root.$emit('reload-table', 'todayorder');
                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                );

            },
            __isChecked(index) {
                console.log('__isChecked', index, this.deliveryStatus);
                switch (index) {
                    case 1 :
                        return this.deliveryStatus === 1 || this.deliveryStatus === 2 || this.deliveryStatus === 3;
                    case 2 :
                        return this.deliveryStatus === 2 || this.deliveryStatus === 3;
                    case 3 :
                        return this.deliveryStatus === 3;
                    default :
                        return false;
                }
            }
        },
        computed: {
            __getId() {
                return this.item.id;
            },
            deliveryStatus() {
                return parseInt(this.item.delivery_status);
            }
        },
    }
</script>

<style>
    .order-status {
        min-width: 100px;
    }
    .order-status .v-avatar i {
        font-size: 15px !important;
    }
    .order-status .v-avatar {
        cursor: pointer !important;
    }
    .delivery-status-text {
        font-size: 11px !important;
        margin-left: 10px;
        margin-right: 0;
        text-align: center;
    }
    span.delivery-status-text {
        display: block;
    }
</style>

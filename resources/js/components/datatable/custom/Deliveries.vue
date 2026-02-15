<template>
    <div :class="{'spinner spinner-success spinner-left select2-spinner': loading}">
        <select2 :id="`deliveries_${__getId}`" v-model="input" :options="computedOptions"></select2>
    </div>
</template>

<script>
    export default {
        name: "Preparators",
        props: {
            item: {
                required: true
            }
        },
        data() {
            return {
                input: null,
                loading: false,
                is_created: false
            }
        },
        created() {
            this.input = this.item.delivery_id;
        },
        mounted() {
            let _this = this;
            setTimeout(function () {
                _this.is_created = true;
            }, 300);
        },
        methods: {
            __updateOrder(newVal) {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route('order.update', _this.__getId),
                    {
                        delivery_id: newVal
                    },
                    function () {

                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            }
        },
        computed: {
            __getId() {
                return this.item.id;
            },
            computedOptions() {
                return (this.item && this.item.deliveries) ?
                    _.map(this.item.deliveries, function (option) {
                        option.text = option.full_name;
                        return option;
                    }) : [];
            }
        },
        watch: {
            input: function (newVal) {
                if (this.is_created)
                    this.__updateOrder(newVal);
            }
        }
    }
</script>

<style>
    .spinner.select2-spinner:before {
        z-index: 9;
        width: 15px;
        height: 15px;
        top: 15px;
        left: 10px;
    }
</style>
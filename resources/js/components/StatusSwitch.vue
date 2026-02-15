<template>
    <v-switch v-model="input" color="success" :loading="loading ? 'success' : false" hide-details></v-switch>
</template>

<script>
    export default {
        name: "StatusSwitch",
        props: {
            slug: {
                required: false,
                default: 'active'
            },
            item: {
                required: false,
                default: {}
            },
            endPoint: {
                required: false,
                default: null
            },
            idKey: {
                required: false,
                default: 'id'
            }
        },
        data() {
            return {
                input: 0,
                resource: '',
                loading: false,
                is_mounted: false
            }
        },
        mounted() {
            let _this = this;
            this.input = this.item[this.slug] == 1;
            setTimeout(function () {
                _this.is_mounted = true
            }, 200)
        },
        methods: {
            update(newVal) {
                let _this = this;
                let params = {};
                params[_this.slug] = newVal || _this.input;
                _this.loading = true;
                _this.request(
                    _this.updateEndPoint,
                    params,
                    function ({data}) {
                        _this.$emit('updated',data)
                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            }
        },
        computed: {
            updateEndPoint() {
                console.log('updateEndPoint', this.updateEndPointRoute, this.__getId)
                return this.route(this.updateEndPointRoute, this.__getId);
            },
            __getId() {
                return this.item ? this.item[this.idKey] : 0;
            },
            updateEndPointRoute() {
                return this.endPoint ? this.endPoint : `${this.resource}.status`;
            }
        },
        watch: {
            input: function (newVal) {
                if (this.is_mounted)
                    this.update(newVal);
            }
        }
    }
</script>

<style scoped>

</style>
<template>
    <div class="editable-input">
        <b-form-input :style="`width: ${width};`" @input="onInput" v-model="input"></b-form-input>
        <v-btn icon v-if="hasEdit" color="success" class="editable-input-btn" x-small :loading="loading" @click="save">
            <v-icon> fas fa-edit</v-icon>
        </v-btn>
    </div>
</template>

<script>
    export default {
        name: "EditableInput",
        props: {
            item: {
                required: false,
                default: {}
            },
            column: {
                required: false,
                default: {}
            },
            slug: {
                required: true,
                default: 'default'
            },
            width: {
                required: false,
                default: 'auto'
            },

        },
        data() {
            return {
                input: null,
                hasEdit: false,
                loading: false
            }
        },
        mounted() {
            this.input = this.item[this.slug]
        },
        watch: {
            item: function (newVal) {
                this.input = newVal[this.slug];
            }
        },
        methods: {
            onInput() {
                this.hasEdit = true;
            },
            save() {
                let _this = this;
                _this.loading = true;
                let data = {};
                data[_this.slug] = _this.input;
                _this.request(
                    _this.saveEndPoint,
                    data,
                    function ({data}) {
                        _this.__showToast('success', data.message);
                        _this.$emit('success', _this.item, _this.input);
                        _this.hasEdit = false;

                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },

        },
        computed: {
            saveEndPoint() {
                return this.column && this.column.route ? this.route(this.column.route, this.__getId) : {}
            },
            __getId() {
                return this.item && this.item.id ? this.item.id : 0;
            },

        }
    }
</script>

<style scoped>

    .editable-input {
        display: flex;
    }

    .editable-input button {
        position: relative;
    }

    button.editable-input-btn {
        left: 30px;
        top: 9px;
    }

    .editable-input input {
        width: 165px;
    }
</style>
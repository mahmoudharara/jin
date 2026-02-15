<template>
    <v-switch :name="properties.model" v-model="input" :color="properties.color ? properties.color : 'success'"
              value="1" hide-details></v-switch>
</template>

<script>
    import {input} from "../../../mixins/fields";

    export default {
        name: "SwitchField",
        mixins: [input],
        props: {
            properties: {
                required: true,
            },
            validation: {
                required: false,
            },
            oldValue: {
                required: true,
            }
        },
        watch: {
            'oldValue': {
                handler: function (val, oldVal) {
                    this.input = val[this.field];
                    this.emitChanges();
                },
                deep: true
            },
            'input': {
                handler: function (val, oldVal) {
                    this.input = val ? val.toString() : 0;
                    this.emitChanges();
                },
                deep: true
            }
        },
        mounted() {
            /**
             *  get the default value
             * @type {*|*|boolean}
             */
            let defaultValue = this.__getTheDefaultValue();
            console.log('__getTheDefaultValue', defaultValue);
            /**
             *  set the default value
             *    @author WeSSaM
             */
            this.__setDefaultValue(defaultValue);
            this.emitChanges();

        },
        // beforeDestroy(){
        //     this.$off('change', (this.input !== undefined) ? this.input : 1)
        // },
        data() {
            return {
                input: false,
            }
        },
        methods: {
            onChange() {
                // this.emitChanges();
                this.$emit('change', (this.input !== undefined) ? this.input : 1);

            },
            emitChanges() {
                // this.$emit('change', (this.input !== undefined) ? this.input : 1);
                this.$commit((this.input !== undefined) ? this.input : 1);
            },
            /**
             * get the default value
             * may is be passed by:
             * 1. properties.value.
             * 2. old value.
             *
             * @author WeSSaM
             */

            __getTheDefaultValue() {
                if (this.oldValue.hasOwnProperty(this.properties.model))
                    return this.oldValue[this.properties.model];
                else if (this.properties.hasOwnProperty('value'))
                    return this.properties.value;
                else
                    return true;
            },
            /**
             * set the default value for the switchField
             * @param value
             * @private
             * @author WeSSaM
             */
            __setDefaultValue(value) {
                this.input = value ? "1" : null;
            }
        },
    }
</script>

<style scoped>

</style>

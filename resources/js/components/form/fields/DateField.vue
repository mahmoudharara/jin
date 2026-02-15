<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">
        <date-picker :class="['form-control', invalid && validated  ? 'is-invalid' :'']" v-model="input"
                     :name="properties.model" v-bind="properties" :config="datePickerOptions"></date-picker>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'
    // Import this component
    import datePicker from 'vue-bootstrap-datetimepicker';
    import 'pc-bootstrap4-datetimepicker/build/css/bootstrap-datetimepicker.css';

    export default {
        name: "DateField",
        mixins: [input],
        components: {
            datePicker
        },
        data() {
            return {
                input: null,
            }
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated', this.properties, this.datePickerOptions)
            }
        },
        computed: {
            datePickerOptions: function () {
                return this.properties && this.properties.options ? this.properties.options : {
                    format: 'YYYY-MM-DD',
                };
            }
        }
    }
</script>

<style scoped>

</style>
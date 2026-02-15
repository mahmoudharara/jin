<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">
        <b-form-input :class="{'form-control' :true , 'is-invalid' : invalid && validated  }" v-model="input"
                      :name="properties.model" :type="properties.inputType" v-bind="properties"
                      :placeholder="placeholder"></b-form-input>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'

    export default {
        name: "Input",
        mixins: [input],
        data() {
            return {
                input: null,

        }
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated', this.properties);
                console.log('condition', this.condition)
            }
        }
    }
</script>

<style scoped>

</style>

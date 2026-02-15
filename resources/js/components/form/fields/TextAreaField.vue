<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">
        <b-form-textarea :class="{'form-control' :true , 'is-invalid' : invalid && validated  }" v-model="input"
                         id="textarea-rows"   v-bind="properties"
                         :placeholder="placeholder"
                         :rows="rows"
        ></b-form-textarea>

        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'

    export default {
        name: "TextArea",
        mixins: [input],
        data() {
            return {
                input: null,

            }
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated',this.properties)
            }
        }
    }
</script>

<style scoped>

</style>

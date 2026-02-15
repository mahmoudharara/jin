<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">

        <b-form-tags input-id="tags-basic" :class="{'form-control' :true , 'is-invalid' : invalid && validated  }" v-model="input"
                     :name="properties.model" v-bind="properties"
                     :placeholder="placeholder"></b-form-tags>

        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'

    export default {
        name: "TagsField",
        mixins: [input],
        data() {
            return {
                input: null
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
<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="validation"
                        v-slot="{ invalid , errors , validated}">
        <b-form-radio-group v-model="input" :value-field="optionValue" :text-field="optionName" :name="properties.model"
                            class="radio-form-custom" :options="optionsData"></b-form-radio-group>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>

    import {input, vuex} from "../../../mixins/fields";

    export default {
        name: "RadioButtonField",
        mixins: [input, vuex],
        methods: {
            onInputCreated() {
                this.input = null;
            },
        },
    }

</script>

<style scoped>

</style>
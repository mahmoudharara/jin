<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">

        <b-form-select v-model="input"
                       :options="optionsData"
                       :class="{'form-control' :true , 'is-invalid' : invalid && validated  }"
                       :name="properties.model"
                       :value-field="optionValue"
                       :text-field="optionName"
                       v-bind="properties" :placeholder="placeholder">
            <template #first>
                <b-form-select-option :value="null"  >
                    --
                </b-form-select-option>
            </template>


        </b-form-select>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input, vuex} from '../../../mixins/fields'

    export default {
        name: "Input",
        mixins: [input, vuex],
        data() {
            return {
                input: null
            }
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated', this.properties)
            },
        }
    }
</script>

<style scoped>

</style>

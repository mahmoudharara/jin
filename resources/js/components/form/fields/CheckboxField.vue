<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="validation"
                        v-slot="{ invalid , errors , validated}">
        <div class="checkbox-list">
            <label v-if="!properties.single" v-for="option in optionsData" class="checkbox"
                   :for="option[optionValue]">
                <input :id="option[optionValue]" v-model="input" :name="properties.model" :value="option[optionValue]"
                       type="checkbox">{{$tn(option[optionName],option[optionName])}}
                <span></span>
            </label>

            <label v-if="properties.single" class="checkbox" :for="`check_box_${field}`">
                <input :id="`check_box_${field}`" v-model="input" :name="properties.model"
                       :value="properties.value"
                       type="checkbox">{{__trans(properties.label)}}
                <span></span>
            </label>

        </div>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>

    import * as _ from "lodash";
    import {input, vuex} from "../../../mixins/fields";

    export default {
        name: "CheckboxField",
        mixins: [input, vuex],
        methods: {
            onInputCreated() {
                this.input = !this.properties.single ? [] : null;
            },
            parsingOldValue(val) {
                let array = [];
                let _this = this;
                _.forEach(val[_this.field], function (object) {
                    if (object[_this.optionValue])
                        array.push(object[_this.optionValue])
                });
                if (!this.properties.single)
                    return array;

                return val[_this.field];
            },
        },
    }

</script>

<style scoped>

</style>
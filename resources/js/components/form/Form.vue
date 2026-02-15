<template>
    <div>
        <b-form @submit.prevent="formSubmit" @reset="onReset">
            <slot></slot>
            <div class="tabs-content-form" v-if="languagesInputs && languagesInputs.length >0">
                <v-tabs vertical>
                    <v-tab v-for="(language , index) in languages" :key="`tab_${language.locale}`">
                        <span class="tab-locale-span"> {{language.name}}</span>
                        <v-img :src="language.icon" class="flag-icon"/>
                    </v-tab>
                    <v-tab-item v-for="(language , i) in languages" :key="`tab_item_${language.locale}`">
                        <keep-alive>
                            <div class="tab-form-container">
                                <b-form-group v-for="(input ,index) in languagesInputs" :label="__trans(input.label)"
                                              v-if="!isHidden(input)" :label-for="`form_group_${index}`"
                                              :key="`form_group_${index}_${i}`"
                                              :type="input.form_group_type"
                                              :label-cols="input.labelColumns ? input.labelColumns : 4"
                                              :label-cols-lg="input.labelColumnsLg ? input.labelColumnsLg : 2">
                                    <component :is="`${input.component}-field`"
                                               :properties="__parseLanguageInput(input,language)"
                                               :oldValue="oldValue" :key="`input_${index}_${i}`"></component>
                                </b-form-group>
                            </div>
                        </keep-alive>
                    </v-tab-item>

                </v-tabs>
            </div>

            <div :class="[inputsContainerClass , 'row']">
                <b-form-group v-for="(input ,index) in basicInputs" :label="__trans(input.label)"
                              v-if="!isHidden(input)" :label-for="`form_group_${index}`" :key="`form_group_${index}`"
                              :class="input.class ? input.class : 'col-md-12'"
                              :label-cols="input.labelColumns ? input.labelColumns : 4"
                              :label-cols-lg="input.labelColumnsLg ? input.labelColumnsLg : 2">
                    <slot :name="`input.${input.model}`" v-bind:properties="input" :index="index" :oldValue="oldValue">
                        <component :is="`${input.component}-field`" :properties="input" :oldValue="oldValue"
                                   :key="`input_${index}`"></component>
                    </slot>
                </b-form-group>

                <slot name="after_inputs" :valid="valid" :old-value="oldValue" :is-edit="is_edit">

                </slot>
            </div>
            <v-btn v-if="!hideButtons" :loading="submit_loading" :disabled="submit_loading" type="submit"
                   color="success"
                   class="ma-2 white--text ">
                {{__trans('submit') }}
                <v-icon left dark> flaticon-file-1</v-icon>
            </v-btn>
        </b-form>
    </div>
</template>

<script>
    import languages from '../../core/config/languages';

    export default {
        name: "Form",
        props: {
            inputsContainerClass: {
                required: false,
                default: 'basic-form-container'
            },
            hideButtons: {
                required: false,
                default: false
            },
            actionsClass: {
                required: false,
                default: ''
            },
            submitBtnText: {
                required: false,
                default: 'submit',
            },
            valid: {
                required: false,
                default: true
            },
            deleteBtn: {
                required: false,
            },
            resetBtn: {
                required: false,
                default: true
            },
            formClass: {
                default: 'row'
            },
            inputs: {
                required: false,
                default: []
            },
            oldValue: {
                required: false,
                default: {}
            },
            submit_loading: {
                required: false,
                default: false,
            },
            showActions: {
                required: false,
                default: true,
            },
            is_edit: {
                required: false,
                default: false,
            },
            isModal: {
                required: false,
                default: false,
            },
            hasMultiLang: true,
        },
        data() {
            return {
                languages,
                form: {},
                modalKey: 1,
                component: {},

            }
        },
        mounted() {

        },
        watch: {
            'oldValue': {
                handler: function (val, oldVal) {
                    // console.log('form group ', val)
                },
                deep: true
            },
            'inputs': {
                handler: function (val, oldVal) {
                    // this.update(val)
                    // console.error('formupdatesValue', val)
                    this.filterForm(val);
                },
                deep: true
            }

        },
        computed: {
            languagesInputs: function () {
                let _this = this;
                return _.filter(this.inputs, function (input) {
                    return input.multiLang && !input.hide;
                })
            },
            basicInputs: function () {
                return _.filter(this.inputs, function (input) {
                    return !input.multiLang;
                })
            }
        },
        methods: {

            __parseLanguageInput(input, language) {
                let newInput = Object.assign({}, input);
                newInput.model = `${newInput.model}_${language.locale}`;
                newInput.locale = language.locale;
                console.log('__parseLanguageInput', input, newInput, language, newInput.model);
                return newInput;
            },
            onReset() {

            },
            formSubmit() {
                this.$emit('submit', this.form);
            },
            update(object) {
                if (object.value !== undefined)
                    this.form[object.name] = object.value;

                this.$emit('change', this.form);
            },
            filterForm(val) {
                // console.error('formupdatesValue', val)
                // let _this = this;
                // console.clear()
                // console.error('inputsVAl', val)
                // let _form = {}
                //
                //
                // val.forEach((item) => {
                //     let tempForm = {};
                //     _form[item.model] = _this.form[item.model];
                //     console.error('formData', item.model, _form)
                //     // tempForm[item.model] = _this.form[item.model]
                //     // return tempForm;
                // })
                // console.log('Object.keys(this.form)', this.form, _form)
            },
            onDelete() {
                this.$emit('delete', this.form);
            },
            checkCondition(input) {
                return input.hide_condition && !this[input.hide_condition];
            },
            isHidden(input) {
                let type = input?.hide;
                console.log('typeof type',typeof type)
                switch (typeof type) {
                    case  "boolean" :
                        return type ;
                    case  "string" :
                        return eval(type);
                    case "function" :
                   console.log('sdasdsad',type.bind(this).call())
                        return type.bind(this).call() ;
                    default :
                        return false;
                }

            }
        },
    }
</script>

<style>
    .tab-form-container {
        padding: 0 50px;
    }

    .basic-form-container {
        padding-right: 160px;
        padding-left: 50px;
        padding-top: 20px;
    }

    span.tab-locale-span {
        min-width: 60% !important;
    }

    .theme--light.v-btn:not(.v-btn--flat):not(.v-btn--text):not(.v-btn--outlined) {
        background-color: #1BC5BD !important;
        color: white !important;
    }

    .form-group {
        margin-bottom: 0;
        padding-bottom: 0;
    }
</style>

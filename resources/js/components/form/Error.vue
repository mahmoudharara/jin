<template>
    <div class="invalid-feedback kt-list-timeline" v-if="invalid && validated">
        <div class="kt-list-timeline__items">
            <div v-for="(error,index) in computedErrors" class="kt-list-timeline__item">
                <span class="kt-list-timeline__badge kt-list-timeline__badge--danger"></span>
                <span class="kt-list-timeline__text">
                    {{errorText(error ,index)}}
                </span>
            </div>
        </div>
    </div>
</template>

<script>
    import languages from '../../core/config/languages'
    import * as _ from "lodash";

    export default {
        name: "Error",
        props: {
            invalid: {
                required: false,
                default: false
            },
            validated: {
                required: false,
                default: false
            },
            errors: {
                required: false,
                default: []
            },
            properties: {
                required: true,
            },
            data: {
                required: false
            }
        },
        data() {
            return {}
        },
        computed: {
            computedErrors: function () {
                let _this = this;
                return _.filter(this.errors, function (error) {
                    return _this.hasError(error);
                });
            }
        },
        methods: {
            errorText(error, index) {
                return this.replaceAttributeName(error, index);
            },
            hasError(error) {
                if (error instanceof Array)
                    return error.length > 0 && !this.isEmpty(error[0]);
                return error && !this.isEmpty(error);
            },
            replaceAttributeName(error, index) {
                let _this = this;
                switch (this.properties.component) {
                    case 'locale':
                        error = ((error instanceof Array && error.length > 0) ? error[0] : error);
                        if (this.data && this.data[index] && this.data[index].locale) {
                            let language = _.find(languages, function (language) {
                                return language.locale === _this.data[index].locale
                            });
                            let matches = error.match(/\[(.*?)\]/);
                            index = matches.length > 0 ? matches[1] : index;
                            error = error.replace(`[${index}]`, ` ( ${(language.name) ? language.name : this.data[index].locale} ) `);
                            console.error('test', this.data[index].locale, language, index);
                        }
                        return this.replace(error, 'locale_value');
                    default :
                        return this.replace(error, this.properties.model);
                }
            },
            replace(error, model) {
                model = model || this.properties.model;
                return error ? error.replace(model, this.$tn(`attributes.${this.properties.model}`),
                    this.$t(this.properties.model)) : '';
            }


        }
    }
</script>

<style>
    span.kt-list-timeline__text {
        color: #fd3a7b !important;
        font-size: 12px !important;
    }
</style>
<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle" :hideButtons="true">
                    <template v-slot:preview>
                        <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                            <c-form :submit_loading="is_form_loading" :valid="valid" :inputs="inputs"
                                    @change="updateForm" :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                <validation-watcher :valid="valid" @validationObserver="validationObserver"
                                                    @onValidChanged="onValidChanged"/>
                            </c-form>
                        </ValidationObserver>
                    </template>
                </KTCodePreview>
            </div>
        </div>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {formBuilder} from "../../mixins";

    export default {
        mixins: [formBuilder],
        data() {
            return {
                inputs: [
                    {
                        component: 'input',
                        model: 'fb',
                        label: 'social.facebook',
                        // inputType : 'url',
                        rules: {
                            required: false,
                        },
                    },
                    {
                        component: 'input',
                        model: 'tw',
                        label: 'social.twitter',
                        // inputType : 'url',
                        rules: {
                            required: false,
                        },
                    },
                    {
                        component: 'input',
                        model: 'yt',
                        label: 'social.instagram',
                        // inputType : 'url',
                        rules: {
                            required: false,
                        },
                    },
                    {
                        component: 'input',
                        model: 'wt',
                        label: 'social.whatsapp',
                        rules: {
                            required: false,
                        },
                    },
                    {
                        component: 'input',
                        model: 'how_to',
                        label: 'social.how_to',
                    },
                ],
            }
        },
        methods: {
            onCreated() {
                this.is_edit = true;
                this.endPoint = this.route('config.update');
                this.editEndPoint = this.route('config.fetch');

                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);
            },
        },
        computed: {
            pageTitle() {
                return this.__trans('social_media')
            }
        }
    };
</script>

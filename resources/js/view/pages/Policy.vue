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
                        component: 'editor',
                        model: 'details',
                        label: 'description',
                        rules: {
                            required: true,
                        },
                        multiLang: true,
                    },
                ],
                title_key: 'name_ar'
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
                return this.__trans('usage_policy')
            }
        }
    };
</script>

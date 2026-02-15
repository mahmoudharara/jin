<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle">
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

            <!--<div class="col-md-3">-->
            <!--<b-button type="submit" variant="primary" >Submit</b-button>-->
            <!--<b-button type="reset" variant="danger">Reset</b-button>-->
            <!--</div>-->
        </div>
    </div>
</template>

<script>
    import KTCodePreview from "@/view/content/CodePreview.vue";
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import inputs from './partials/inputs';
    import {formBuilder} from "../../../mixins";

    export default {
        mixins: [formBuilder],
        data() {
            return {
                inputs,
                redirect_to: {name: 'sub-category.all' , params : this.$route.params},
                resource: 'sub_category',
                title_key: 'name_ar'
            }
        },
        components: {
            KTCodePreview
        },
        methods: {
            onCreated() {
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);
            },
            passingRequestData() {
                return {
                    ...this.form,
                    category_id: this.$route.params.category_id
                }
            }
        },
    };
</script>

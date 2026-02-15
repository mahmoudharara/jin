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
        </div>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import inputs from './partials/inputs';
    import {formBuilder} from "../../../mixins";

    export default {
        mixins: [formBuilder],
        data() {
            return {
                inputs,
                redirect_to: {name: 'offer-slider.all'},
                resource: 'offer_slider',
            }
        },
        methods: {
            onCreated() {
                let _this = this;
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);

                _this.listenFormChanges(function (model, value) {
                    if (model !== 'type')
                        return;

                    _this.findByModel(_this.inputs, 'item_ids').hide = parseInt(value) !== 3 || parseInt(value) ===4 ;
                    _this.findByModel(_this.inputs, 'section_id').hide = parseInt(value) !== 2 || parseInt(value) ===4 ;
                    _this.findByModel(_this.inputs, 'url').hide = parseInt(value) !== 1  || parseInt(value) ===4 ;

                });
            },

        },
    };
</script>
<style>

</style>
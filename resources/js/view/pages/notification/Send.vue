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
    import inputs from './partials/inputs';
    import {formBuilder} from "../../../mixins";

    export default {
        name: 'Send',
        mixins: [formBuilder],
        data() {
            return {
                inputs,
                redirect_to: {name: 'dashboard'},
                resource: 'item',
                title_key: 'name_locale'
            }
        },
        methods: {
            onCreated() {
                let _this = this;
                this.endPoint = this.route('notification.send_notify');
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);

                _this.findByModel(_this.inputs, 'url').hide = true;
                _this.findByModel(_this.inputs, 'category_id').hide = true;
                _this.findByModel(_this.inputs, 'item_id').hide = true;
                this.listenFormChanges(function (model, value) {
                    if (model !== 'type')
                        return;

                    _this.findByModel(_this.inputs, 'url').hide = parseInt(value) !== 4;
                    _this.findByModel(_this.inputs, 'category_id').hide = parseInt(value) !== 6;
                    _this.findByModel(_this.inputs, 'item_id').hide = parseInt(value) !== 5;

                });
            },

        },
        computed: {
            pageTitle() {
                return this.__trans('notification.send');
            }
        }
    };
</script>

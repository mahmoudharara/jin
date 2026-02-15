<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle">
                    <template v-slot:preview>
                        <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                            <c-form :submit_loading="is_form_loading" :valid="valid" :inputs="inputs"
                                    @change="updateForm" :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                <!--<template v-slot:[`input.locations`]="{properties}">-->
                                    <!--<h1> location </h1>-->
                                <!--</template>-->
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
                redirect_to: {name: 'item.all'},
                resource: 'item',
                title_key: 'locale_name'
            }
        },
        methods: {
            onCreated() {
                let _this = this;



                let hint_note =  this.findInput(this.inputs, 'hint_note');
                this.$set(hint_note , 'hide' ,true )
                _this.listenFormChanges(function (model, value) {

                    if (model !== 'has_note')
                        return;

                    let object =  this.findInput(this.inputs, 'hint_note');
                    this.$set(object , 'hide' ,parseInt(value) !== 1 )





                }.bind(this));
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);

            },


        },
    };
</script>

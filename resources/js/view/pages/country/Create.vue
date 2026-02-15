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
    import KTCodePreview from "@/view/content/CodePreview.vue";
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import inputs from './partials/inputs';
    import {formBuilder} from "../../../mixins";
    import {mapActions} from "vuex";

    export default {
        mixins: [formBuilder],
        data() {
            return {
                inputs,
                redirect_to: {name: 'country.all'},
                resource: 'country',
                title_key: 'local_name'
            }
        },
        components: {
            KTCodePreview
        },
        methods: {

            successSubmit(response) {
               if (this.current_country===response.data.data.id){
                   localStorage.setItem('delivery_type',response.data.data.delivery_type)
               }
            },
            onCreated() {


                let _this = this;

                let delivery_time =  this.findInput(this.inputs, 'delivery_time');
                this.$set(delivery_time , 'hide' ,true )
                _this.listenFormChanges(function (model, value) {

                    if (model !== 'is_delivery_on_time')
                        return;
                    console.log("submit111", model,value);
                    let object =  this.findInput(this.inputs, 'delivery_time');
                    this.$set(object , 'hide' ,parseInt(value) !== 1 )





                }.bind(this));
                this.getLanguages();
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);
            },
            ...mapActions('setting', ['getLanguages']),
        },
    };
</script>

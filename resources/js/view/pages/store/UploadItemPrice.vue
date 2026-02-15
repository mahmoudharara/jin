<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle" :hideButtons="true" >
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
// import inputs from './partials/inputs';
import {formBuilder} from "../../../mixins";

export default {

    mixins: [formBuilder],
    data() {
        return {
            file: null,
            redirect_to: {name: 'store.all'},
            resource: 'store',
            is_form_data : true,
            title_key : 'local_name',
            inputs: [
                {
                    component: 'tree',
                    model: 'location_id',
                    label: 'location.name',
                    option_name: 'locale_name',
                    option_value: 'id',
                    "search-nested": true,
                    multiple: false,
                    endPoint: {route: 'location.index', params: {no_pagination: true}},
                    rules: {
                        required: true,
                    },
                },
                {
                    component: 'file',
                    model: 'file',
                    label: 'file',
                    rules: [],
                },
                {
                    component: "switch",
                    model: "store_default",
                    label: "store_default",
                    value: 1,
                },

            ],
        }
    },
    components: {
        KTCodePreview
    },

    methods: {
        onCreated() {
            this.endPoint = this.route('store.upload_item_price');

        },

    },
    computed: {

        pageTitle: function () {
            return this.__trans(`${this.resource}.UploadItemPrice`);
        },

    },
};
</script>

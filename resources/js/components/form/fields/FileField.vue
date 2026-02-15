<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">


        <b-form-group calss="form-row form-group col-md-12" >
            <b-form-file class="form-control" id="file-default" v-model="input"></b-form-file>
        </b-form-group>


        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'

    export default {
        name: "File",
        mixins: [input],
        data() {
            return {
                input: null,


            }


        },

        props: {

            properties: {
                required: true,
            },
            validation: {
                required: false,
            },
            oldValue: {
                required: true,
            }
        },
        mounted() {
            console.log(this.properties)
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated',this.properties)
            },
            change(file){
              this.commit(file)

            },

        }
    }
</script>

<style  >
    [dir=rtl]  .custom-file label {
        text-align: left;

    }
</style>

<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">

        <!--<b-form-input :class="{'form-control' :true , 'is-invalid' : invalid && validated  }" v-model="input"-->
                      <!--:name="properties.model" :type="properties.inputType" v-bind="properties"-->
                      <!--:placeholder="placeholder"></b-form-input>-->
        <ckeditor :editor="editor" v-model="input" :config="editorConfig"></ckeditor>

        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'
    import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

    export default {
        name: "Input",
        mixins: [input],
        data() {
            return {
                input: null,
                editor: ClassicEditor,
                editorData: '<p>Content of the editor.</p>',
                editorConfig: {
                    // The configuration of the editor.
                }
            }
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated',this.properties)
            }
        }
    }
</script>

<style scoped>

</style>
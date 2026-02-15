<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">

        <v-dialog
                ref="dialog"
                v-model="modal2"
                :return-value.sync="input"
                persistent
                width="290px"
        >
            <template v-slot:activator="{ on, attrs }">
                <!--<v-text-field-->
                <!--v-model="input"-->
                <!--:label="placeholder"-->
                <!--prepend-icon="mdi-clock-time-four-outline"-->
                <!--readonly-->
                <!--v-bind="properties"-->
                <!--v-on="on"-->
                <!--:name="properties.model"-->
                <!--&gt;</v-text-field>-->

                <b-form-input :class="{'form-control' :true , 'is-invalid' : invalid && validated  }" v-model="input"
                              :name="properties.model" :type="properties.inputType" v-bind="properties"
                              :placeholder="placeholder"
                              v-on="on"
                ></b-form-input>


            </template>
            <v-time-picker
                    v-if="modal2"
                    v-model="input"
                    full-width
                    format="24hr"

            >
                <v-spacer></v-spacer>
                <v-btn
                        text
                        color="primary"
                        @click="modal2 = false"
                >
                    {{ __trans('cancel') }}

                </v-btn>
                <v-btn
                        text
                        color="primary"
                        @click="$refs.dialog.save(input)"
                >
                    {{ __trans('ok') }}
                </v-btn>
            </v-time-picker>
        </v-dialog>
        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../mixins/fields'

    export default {
        name: "Input",
        mixins: [input],
        data() {
            return {
                input: null,
                time: null,
                menu2: false,
                modal2: false,
            }
        },
        methods: {
            onInputCreated() {
                console.log('onInputCreated', this.properties);
                console.log('condition', this.condition)
            }
        }
    }
</script>

<style scoped>

</style>

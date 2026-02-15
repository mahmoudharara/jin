<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">


        <v-row>
            <v-col
                cols="11"
                sm="5"
            >
                <v-menu
                    ref="menu"
                    v-model="menu2"
                    :close-on-content-click="false"
                    :nudge-right="40"
                    :return-value.sync="input.from"
                    transition="scale-transition"
                    offset-y
                    max-width="290px"
                    min-width="290px"
                >
                    <template v-slot:activator="{ on, attrs }">
                        <v-text-field
                            v-model="input.from"
                            label="Picker in menu"
                            prepend-icon="mdi-clock-time-four-outline"
                            readonly
                            v-bind="attrs"
                            v-on="on"
                        ></v-text-field>
                    </template>
                    <v-time-picker
                        v-if="menu2"
                        v-model="input.from"
                        full-width
                        @click:minute="$refs.menu.save(input.from)"
                    ></v-time-picker>
                </v-menu>
            </v-col>
            <v-spacer></v-spacer>
            <v-col
                cols="11"
                sm="5"
            >
                <v-dialog
                    ref="dialog"
                    v-model="modal2"
                    :return-value.sync="input.to"
                    persistent
                    width="290px"
                >
                    <template v-slot:activator="{ on, attrs }">
                        <v-text-field
                            v-model="input.to"
                            label="Picker in dialog"
                            prepend-icon="mdi-clock-time-four-outline"
                            readonly
                            v-bind="attrs"
                            v-on="on"
                        ></v-text-field>
                    </template>
                    <v-time-picker
                        v-if="modal2"
                        v-model="input.to"
                        full-width
                    >
                        <v-spacer></v-spacer>
                        <v-btn
                            text
                            color="primary"
                            @click="modal2 = false"
                        >
                            Cancel
                        </v-btn>
                        <v-btn
                            text
                            color="primary"
                            @click="$refs.dialog.save(input.to)"
                        >
                            OK
                        </v-btn>
                    </v-time-picker>
                </v-dialog>
            </v-col>
        </v-row>

        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
import {input} from "../../../mixins/fields";

    export default {
        name: "Input",
        mixins: [input],
        data() {
            return {

               input:{
                 from:null,
                 to:null
               },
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

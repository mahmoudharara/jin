<template>
    <v-tooltip top>
        <template v-slot:activator="{ on }">
<!--            <v-btn color="primary" v-on="on" fab small dark>-->
<!--                <v-icon>mdi-pencil</v-icon>-->
<!--            </v-btn>-->
            <v-col cols="6" sm="1" v-on="on"  v-if="item.note">
                <v-btn text icon color="indigo">
                    <v-icon>mdi-star</v-icon>
                </v-btn>
            </v-col>
<!--            <v-btn color="primary" dark  v-if="item.note"> </v-btn>-->

        </template>
        <span>{{item.note}}</span>
    </v-tooltip>
</template>

<script>
    export default {
        name: "OrderNote",
        props: {
            item: {
                required: true
            }
        },
        data() {
            return {
                input: null,
                loading: false,
                is_created: false
            }
        },
        created() {
            this.input = this.item.delivery_id;
        },
        mounted() {

        },
        methods: {

        },
        computed: {

        },
        watch: {

        }
    }
</script>

<style>

</style>

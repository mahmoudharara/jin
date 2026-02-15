<template>

    <div>
        <v-chip   v-if="item.amount == null" @click="openModal"
            class="ma-2"
            color="orange"
            text-color="white"
        >
            <v-avatar left>
                <v-icon>flaticon-plus</v-icon>
            </v-avatar>
            {{$t('add_to_store')}}
        </v-chip>

        <v-chip  v-else @click="goToStore"
                  class="ma-2"
                  color="teal"
                  text-color="white"
        >
            <v-avatar left>
                <v-icon>flaticon-eye</v-icon>
            </v-avatar>
            {{$t('show_store_transaction')}}
        </v-chip>


    </div>
</template>

<script>
    import datatableRow from "../../../mixins/datatableRow";

    export default {
        name: "StoreAction",
        data() {
            return {
                resource: 'storeItemTransaction',
            }
        },
        mixins: [datatableRow],
        methods: {
            goToStore() {
                if (this.$route.query.location_id)
                this.$router.push({name: 'store.transaction',params:{item_id: this.item.id,location_id:this.$route.query.location_id} });

            },
            openModal() {

                this.$root.$emit('transaction-dialog', this.item)
            }
        },
        computed: {}
    }
</script>

<style scoped>

</style>

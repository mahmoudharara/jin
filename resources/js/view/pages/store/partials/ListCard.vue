<template>
    <v-card class="mx-auto" max-width="344" outlined>
        <v-list-item three-line>
            <v-list-item-content>
                <v-list-item-title class="headline card-title mb-3">  {{item.locale_name}} </v-list-item-title>
                <div class="row mr-5  mt-1">
                    <span class="card-text">{{$t('store_type')}}
                        <b-badge  class="success text-white">{{item.store_type + '' + item.parent }}</b-badge>
                    </span>
                </div>
                <div class="row mr-5 mt-1">
                    <span class="card-text">{{$t('number_of_item')}}
                        <b-badge class="success text-white">{{item.count_items}}</b-badge>
                    </span>
                </div>
            </v-list-item-content>
        </v-list-item>
        <v-card-actions class="store-actions">
            <v-btn text color="error" @click="__goToStoreItem(item)">{{$t('show_item')}}
                <v-icon small class="btn-icon">
                    fas fa-eye
                </v-icon>
            </v-btn>
            <!--<b-button pill variant="info" ></b-button>-->
        </v-card-actions>
    </v-card>
</template>

<script>

    export default {
        props: {
            item: {
                required: true,
            },
        },
        methods: {
            __goToStoreItem(item) {
                this.$router.push({name: 'store.items', query: {location_id: item.id}});
            },
        }
    };
</script>

<style>
    .v-card__actions.store-actions {
        justify-content: flex-end;
    }

    i.v-icon.notranslate.btn-icon.fas.fa-eye.theme--light {
        margin: 0 5px 0 5px;
    }
</style>

<template>
    <div class="v-treeview-node v-treeview-node--leaf v-treeview-node--click" @click="$emit('click',item,index)">
        <div :class="['v-treeview-node__root',isSelected && 'v-treeview-node--active success--text']">
            <div class="v-treeview-node__level"></div>
            <div class="v-treeview-node__content">
                <slot name="item" v-bind:item="item" :label="__label" :image="image$">
                    <div class="v-treeview-node__prepend">
                        <v-avatar size="36" color="teal">
                            <img v-if="image$" :src="`${image$}`" alt="Sean">
                            <v-icon v-else dark>mdi-account-circle</v-icon>
                        </v-avatar>
                    </div>
                    <div class="v-treeview-node__label">
                        {{ __label }}
                    </div>

                </slot>

            </div>
        </div><!---->
    </div>
</template>

<script>
    export default {
        name: "Item",
        props: {
            item: {
                required: true
            },
            index: {
                required: false,
                default: 0
            },
            resource: {
                required: false,
                default: 'default'
            },
            nameKey: {
                required: false,
                default: 'locale_name'
            },
            imageKey: {
                required: false,
                default: 'image'
            },
            isSelected: {
                required: false,
                default: false
            }
        },

        computed: {
            __label() {
                return this.item[this.nameKey];
            },
            image$() {
                return  this.item  && this.imageKey && this.item[this.imageKey] ? this.item[this.imageKey] : "";
            }
        }


    }
</script>

<style>
    .v-treeview-node.v-treeview-node--leaf.v-treeview-node--click {
        padding: 5px 0;
    }
</style>

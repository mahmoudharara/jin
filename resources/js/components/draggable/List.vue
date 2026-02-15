<template>
    <div class="v-treeview theme--light">
        <v-overlay :value="loading" opacity="0.1" :absolute="true">
            <v-progress-circular
                    indeterminate
                    :width="3"
                    color="red"
            ></v-progress-circular>
        </v-overlay>

        <draggable group="node" :list="list" @start="checkStart($event)"
                   @end="checkEnd($event)">
            <draggable-list-item v-for="(item , index) in list" :key="`drag_${resource}_${index}`"
                                 :name-key="nameKey"
                                 :image-key="imageKey"
                                 :is-selected="selected && selected.id === item.id " @click="selectItem"
                                 :index="index"
                                 :item="item" :resource="resource">
                <template v-slot:item="props">
                    <slot name="item" v-bind="props"> </slot>
                </template>

            </draggable-list-item>
        </draggable>
        <!--<h3 v-else>-->
        <!--{{__trans(noItemsKey)}}-->
        <!--</h3>-->
    </div>
</template>

<script>
    import vueDraggable from "vuedraggable";
    import Item from './Item'

    export default {
        name: "List",
        components: {
            'draggable': vueDraggable,
            'draggable-list-item': Item
        },
        props: {
            items: {
                required: true
            },
            resource: {
                required: false,
                default: 'default'
            },
            noItemsKey: {
                required: false,
                default: 'no_items'
            },
            nameKey: {
                required: false,
                default: 'locale_name'
            },
            imageKey: {
                required: false,
                default: 'image'
            },
            selected: {
                required: false,
                default: null
            },
            loading: {
                required: false,
                default: false
            },
            title: {
                required: false,
                default: ''
            },
        },
        data() {
            return {
                list: []
            }
        },
        created() {
            // this.list = this.items;
        },
        methods: {
            checkStart($event) {
                this.$emit('start', $event, this.list, this.resource);
            },
            checkEnd($event) {
                this.$emit('end', $event, this.list, this.resource);
            },
            selectItem(item, index) {
                this.$emit('item-clicked', item, index);
                console.log('selectItem', item, index);
            }
        },
        watch: {
            items(newVal) {
                console.log('end', newVal);
                this.list = JSON.parse(JSON.stringify(newVal));
            },
            list(newVal) {
                // this.$emit('end', {}, newVal, this.resource);
            }
        },
        computed: {
            translatedTitle() {
                return this.__trans(this.title);
            }
            // computedItems: {
            //     get() {
            //         return this.$store.state.myList
            //     },
            //     set(value) {
            //         this.$store.commit('updateList', value)
            //     }
            // }
        }
    }
</script>

<style scoped>

</style>

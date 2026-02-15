<template>
    <content-placeholders :rounded="true">
        <div class="table-responsive items-container">
            <table :class="['table table-hover' , tableClass ]">
                <thead>
                <tr v-if="showHeader" class="item-tr">
                    <th scope="col" v-if="withIndex" style="width: 5% !important;"> #</th>
                    <th scope="col" v-for="(column , index) in __columns">
                        <slot v-if="!loading" name="column" v-bind:column="column" :index="index">
                            {{ column.label}}
                        </slot>
                        <slot v-if="loading" name="column_loading" v-bind:column="column" :index="index">
                            <content-placeholders-text :lines="1"/>
                        </slot>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr v-if="!loading" v-for="(record ,index) in records">
                    <th :class="tdClass" scope="row" style="width: 5% !important;" v-if="withIndex"> {{index+1}}</th>
                    <td :class="tdClass" v-for="column  in __columns">
                        <slot :name="`item.${column.key}`" v-bind:column="column" :index="index" :record="record">
                            {{record[column.key]}}
                        </slot>
                    </td>
                </tr>
                <tr v-if="loading" v-for="(record ,index) in 5">
                    <th :class="tdClass" scope="row" style="width: 5% !important;" v-if="withIndex">
                        <content-placeholders-text :lines="1" style="width: 50px;"/>
                    </th>
                    <td :class="tdClass" v-for="column  in __columns">
                        <slot :name="`item_loading.${column.key}`" v-bind:column="column" :index="index"
                              :record="record">
                            <content-placeholders-text :lines="1"/>
                        </slot>
                    </td>
                </tr>
                </tbody>
            </table>

        </div>
    </content-placeholders>
</template>

<script>
    export default {
        name: "Basic",
        props: {
            columns: {
                required: true,
                default: []
            },
            withIndex: {
                required: false,
                default: true
            },
            records: {
                required: false,
                default: []
            },
            loading: {
                required: false,
                default: false
            },
            tableClass: {
                required: false,
                default: ''
            },
            tdClass: {
                required : false,
                default: 'item-td'
            },
            showHeader: {
                required: false,
                default: true
            }
        },
        computed: {
            __columns() {
                let _this = this;
                return _.map(this.columns, function (column) {
                    column.label = _this.__trans(column.label);
                    return column;
                })
            }
        }
    }
</script>

<style scoped>

</style>
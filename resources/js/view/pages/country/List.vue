<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle">
            <template v-slot:preview>
                <div>
                    <c-data-table @data-fetched="onFetch" :resourceName="resource" :EndPoint="fetchEndPoint"></c-data-table>
                </div>
            </template>
        </KTCodePreview>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list} from '../../../mixins'
    import {mapActions, mapMutations, mapState} from "vuex";

    export default {
        data() {
            return {
                resource: 'country'
            }
        },
        mixins: [list],
        mounted() {


        },
        methods: {
            afterReload(data) {

                this.$store.dispatch('setting/getCountries');
            },

            onCreate() {
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },
    };
</script>

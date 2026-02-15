<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle"  buttonRoute="admin.createUser">
            <template v-slot:preview>
                <div>
                    <c-data-table :resourceName="resource" :EndPoint="fetchEndPoint"></c-data-table>
                </div>
            </template>
        </KTCodePreview>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import {list} from '../../../mixins'
    export default {
        data() {

            return {
                resource: 'admin',

            }
        },
        mixins: [list],
        methods: {
            onCreate() {
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },
        computed: {
            fetchEndPoint() {
                return this.route('admin.user')
            },
            pageTitle() {
                return this.__trans('admin_user')
            },

        }
    };
</script>

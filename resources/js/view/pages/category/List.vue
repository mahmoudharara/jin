<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle">
            <template v-slot:preview>

                <div>
<!--                    <router-link-->
<!--                        class="btn btn-sm btn-info font-weight-bold py-2 px-3 px-xxl-5 my-1"-->
<!--                        :to="{name : 'category.sub_category_upload' }">-->
<!--                        {{ __trans('sub_category_upload') }}-->
<!--                    </router-link>-->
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
                resource: 'category'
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
    };
</script>

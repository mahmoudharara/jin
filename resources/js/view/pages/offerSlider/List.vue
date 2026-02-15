<template>
    <div>
        <KTCodePreview v-bind:title="pageTitle">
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
                resource: 'offer_slider',
            }
        },
        mixins: [list],
        methods: {
            onCreate() {
                let _this = this;
                _this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vue Bootstrap", route: "alert"},
                    {title: "Alert"}
                ]);
            },
        },
        computed: {
            fetchEndPoint() {
                return this.route('offer_slider.index');
            }
        }

    };
</script>

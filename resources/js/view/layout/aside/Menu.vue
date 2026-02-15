<template>
    <ul class="menu-nav">
        <component v-for="(item , index) in menu" :is="item.component" :key="`menu_index_${index}`"
                   v-if="hasPermission(item) && isDisplayed(item) " v-bind="item"></component>
    </ul>
</template>

<script>
    import AsideHeader from './AsideHeader';
    import AsideItem from './AsideItem';
    import menu from "../../../config/menu";
    import {getScopes} from "../../../core/services/jwt.service";

    export default {
        name: "KTMenu",
        components: {
            'aside-header': AsideHeader,
            'aside-item': AsideItem
        },
        data() {
            return {
                menu,

            }
        },
        props:{
            show: {
                default: null
            },
        },

        methods: {
            hasActiveChildren(match) {
                return this.$route["path"].indexOf(match) !== -1;
            },
            hasPermission(item) {
                let scopes = getScopes();
                let route = item.to && item.to.name ? item.to.name : "";
                return (scopes && route && scopes.length > 0 && scopes.includes(route)) || item.component === 'aside-header';
            },
            isDisplayed(item) {
                let type = item?.show;
                switch (typeof type) {
                    case  "string" :
                        return eval(type);
                    case "function" :
                        return type.bind(this).call();
                    default :
                        return true;
                }
            }
        },
        watch:{
            'is_show':{
            handler: function (val, oldVal) {



            },
            deep: true,
            immediate: true
        },
        }
    };
</script>

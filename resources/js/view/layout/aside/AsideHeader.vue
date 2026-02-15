<template>
    <li class="menu-section">
        <h4 class="menu-text">{{__translatedLabel}}</h4>
        <i :class="['menu-icon' ,icon ]"></i>
    </li>
</template>
<script>
    export default {
        name: "AsideHeader",
        props: {
            icon: {
                required: false
            },
            label: {
                required: true
            }
        },
        computed: {
            __translatedLabel: function () {
                return this.label ? this.__trans(this.label) : '';
            }
        }

    }
</script>
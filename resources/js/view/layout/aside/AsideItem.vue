<template>
    <router-link :to="to" v-slot="{ href, navigate, isActive, isExactActive }">
        <li
                aria-haspopup="true"
                data-menu-toggle="hover"
                class="menu-item"
                :class="[
          isActive && 'menu-item-active',
          isExactActive && 'menu-item-active'
        ]"
        >
            <a :href="href" class="menu-link" @click="navigate">
                <i :class="['menu-icon' ,icon ]"></i>
                <span class="menu-text">{{__translatedLabel}}</span>
            </a>
        </li>
    </router-link>
</template>
<script>
    export default {
        name: "AsideItem",
        props: {
            icon: {
                required: true
            },
            label: {
                required: true
            },
            to: {
                required: true
            }
        },
        computed: {
            __translatedLabel: function () {
                return this.label ? this.__trans(this.label) : '';
            }
        },
        methods: {
            navigate() {

            }
        }

    }
</script>
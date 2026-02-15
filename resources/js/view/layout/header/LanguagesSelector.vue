<template>
    <!--begin::Languages-->
    <div class="dropdown">
        <!--begin::Toggle-->
        <div class="topbar-item" data-toggle="dropdown" data-offset="10px,0px">
            <div class="btn btn-icon btn-clean btn-dropdown btn-lg mr-1" @click="is_opened = !is_opened">
                <img class="h-20px w-20px rounded-sm" :src="activeLanguage ? activeLanguage.icon : ''" alt=""/>
            </div>
        </div>
        <!--end::Toggle-->
        <!--begin::Dropdown-->
        <div :class="['dropdown-menu p-0 m-0 dropdown-menu-anim-up dropdown-menu-sm dropdown-menu-right', is_opened && 'show']">
            <!--begin::Nav-->
            <ul class="navi navi-hover py-4">
                <!--begin::Item-->
                <li v-for="language in languages" class="navi-item">
                    <a href="javascript:;" class="navi-link" @click="changeLanguage(language)">
                        <span class="symbol symbol-20 mr-3">
                            <img :src="language.icon" alt=""/>
                        </span>
                        <span class="navi-text">{{(language.value) ? language.value : language.name}}</span>
                    </a>
                </li>
                <!--end::Item-->
            </ul>
            <!--end::Nav-->
        </div>
        <!--end::Dropdown-->
    </div>
    <!--end::Languages-->
</template>

<script>
    import {mapState} from "vuex";
    import jsonLanguages from "../../../core/config/languages"
    import i18n from '../../../core/plugins/vue-i18n'

    export default {
        name: "LanguagesSelector",
        data() {
            return {
                is_opened: false,
                current_locale: localStorage.getItem("language") || "ar"
            }
        },
        mounted() {
            console.log('lagnuage', this.languages);
        },
        methods: {
            changeLanguage(language) {
                this.is_opened = !this.is_opened;
                this.current_locale = language.locale;
                localStorage.setItem('language', language.locale);
                i18n.locale = language.locale;
                this.$root.$emit('language-changed', language);
                if (this.current_locale.direction === language.direction)
                    return;
                document.querySelector('body').setAttribute("dir", language.direction);
            }
        },
        computed: {
            activeLanguage: function () {
                let _this = this;
                return _.find(_this.languages, function (language) {
                    return language.locale === _this.current_locale;
                });
            },
            ...mapState({
                languages: state => (state.setting.languages && state.setting.languages.length > 0) ? state.setting.languages : jsonLanguages,
            }),

        }
    }
</script>

<style scoped>

</style>

<template>
    <router-view></router-view>
</template>

<style lang="scss">
    // 3rd party plugins css
    @import "~bootstrap-vue/dist/bootstrap-vue.css";
    @import "~perfect-scrollbar/css/perfect-scrollbar.css";
    @import "~socicon/css/socicon.css";
    @import "~animate.css";
    @import "~@fortawesome/fontawesome-free/css/all.css";
    @import "~line-awesome/dist/line-awesome/css/line-awesome.css";
    @import "assets/plugins/flaticon/flaticon.css";
    @import "assets/plugins/flaticon2/flaticon.css";
    @import "assets/plugins/keenthemes-icons/font/ki.css";
    // Main demo style scss
    @import "assets/sass/style.vue";

    .offcanvas-close.mt-n1.pr-5 {
        right: 10px;
    }

    [dir="rtl"] {
        @import url('https://fonts.googleapis.com/css2?family=Almarai:wght@300;400&display=swap');

        .custom-radio .custom-control-input:checked ~ .custom-control-label::after {
            right: 0 !important;
        }

        .custom-control-input:checked ~ .custom-control-label::before {
            right: 0 !important;
        }

        .custom-radio .custom-control-label::before {
            right: 0 !important;
        }

        .custom-control-label::after {
            right: 0 !important;
        }

        label.custom-control-label span {
            margin-right: 20px;
        }

        p.text-dark-50.font-weight-bold.mt-3 {
            text-align: right;
            margin-top: 5px !important;
            margin-bottom: 5px !important;
        }

        h4.text-primary.font-weight-bolder {
            text-align: right;
        }

        td.custom-td {
            font-family: 'Almarai', serif !important;
            text-align: center;
        }

        .v-skeleton-loader__actions.v-skeleton-loader__bone {
            float: left;
        }

        .v-skeleton-loader__button.v-skeleton-loader__bone {
            margin-left: 5px;
        }

        .v-list-item__title.headline.card-title.mb-3 {
            font-family: 'Almarai', sans-serif !important;
        }

        body {
            float: right !important;
            font-family: 'Almarai', sans-serif !important;
            text-align: right;
        }

        p span h1 h2 h3 h4 h5 {
            font-family: 'Almarai', sans-serif !important;
            text-align: right;
        }

        span.text-dark.font-weight-bold.mb-4 {
            text-align: right;
        }

        span.text-muted.font-weight-bolder.font-size-lg {
            text-align: right;
        }

        td.text-start {
            font-family: 'Almarai', sans-serif !important;
            font-size: 14px !important;
            text-align: center;
        }

        th.text-start {
            font-family: 'Almarai', sans-serif !important;
            font-size: 14px !important;
            text-align: center;
        }

        .v-list-item__content {
            margin-right: 10px;
        }

        .form-group label {
            text-align: right;
            font-family: 'Almarai', sans-serif !important;
            font-size: 15px;
        }

        .image-input {
            float: right !important;
        }

        .v-list-item__subtitle {
            font-family: 'Almarai', sans-serif !important;
        }

        .v-subheader.theme--light {
            font-family: 'Almarai', sans-serif !important;
            font-weight: 800;
            font-size: 15px;
        }

        input {
            font-family: 'Almarai', sans-serif !important;
        }

        h5.modal-title.--swaltext {
            font-family: 'Almarai', sans-serif !important;
            margin-bottom: 20px !important;
            margin-left: 10px !important;
            margin-right: 10px !important;
        }

        span.kt-list-timeline__text {
            font-family: 'Almarai', sans-serif !important;
        }

        span.v-btn__content {
            font-family: 'Almarai', sans-serif !important;
            font-weight: 700;
        }

        h3.card-label {
            font-family: 'Almarai', sans-serif !important;
        }

        .v-tab {
            font-family: 'Almarai', sans-serif !important;
            text-align: right !important;
        }


        .was-validated .form-control:invalid, .form-control.is-invalid {
            background-position: left calc(0.375em + 0.325rem) center;
            padding-right: 10px !important;
        }

        i.v-icon.notranslate.mdi.mdi-chevron-right.theme--light {
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);
        }

        i.v-icon.notranslate.mdi.mdi-chevron-left.theme--light {
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);
        }

        a {
            font-family: 'Almarai', sans-serif !important;
        }

        h1, h2, h3, h4, h5, p, span {
            font-family: 'Almarai', sans-serif !important;
        }


        button.btn.btn-info.btn-icon {
            -webkit-transform: scaleX(-1);
            transform: scaleX(-1);
        }


        button.swal2-confirm.swal2-styled {
            font-family: 'Almarai', sans-serif !important;
        }

        button.swal2-cancel.swal2-styled {
            font-family: 'Almarai', sans-serif !important;
        }


        div#swal2-content {
            font-family: 'Almarai', sans-serif !important;
        }

        .btn.btn-icon .svg-icon {
            margin: 0;
            padding: 0;
            transform: rotateY(190deg);
        }

        .header .container .aside-toggle {
            position: absolute;
            margin-right: -95px !important;
            margin-left: 0 !important;
        }

        .aside {
            left: auto;
            right: -295px;
        }

        .aside.aside-on {
            -webkit-transition: right 0.3s ease, right 0.3s ease, bottom 0.3s ease, top 0.3s ease;
            transition: right 0.3s ease, right 0.3s ease, bottom 0.3s ease, top 0.3s ease;
            right: 0;
            left: auto;
        }

        label.v-label.theme--light {
            font-family: 'Almarai', sans-serif !important;
            margin-left: 10px !important;
            margin-right: 10px !important;
        }

        .v-card__title {
            font-family: 'Almarai', sans-serif !important;
        }

        .topbar-item {
            font-family: 'Almarai', sans-serif !important;
        }

        .v-application--is-ltr .v-input--switch.v-input--is-dirty .v-input--switch__thumb {
            transform: translate(-20px, 0) !important;
        }

        .font-size-lg.font-weight-bolder.text-dark-75.mb-1 {
            font-family: 'Almarai', serif !important;
        }

        .v-toolbar__title {
            font-family: 'Almarai', serif !important;
        }

        .v-list-item__title {
            font-family: 'Almarai', serif !important;
        }

        .font-size-lg.font-weight-bolder.text-dark-75.mb-1 {
            text-align: right;
        }

        label.v-label.theme--light {
            left: auto !important;
        }

        td.item-td {
            font-family: 'Almarai', serif !important;
        }

        .symbol.symbol-50.symbol-light-success.item-img {
            float: right;
            margin-right: 30px;
        }

        .item-tr th {
            font-family: 'Almarai', serif !important;
        }

        .v-treeview-node__label {
            text-align: right;
            font-family: 'Almarai', serif !important;
            margin-right: 10px;
        }

        .card-header {
            text-align: right;
            font-family: 'Almarai', serif !important;
        }

        span#select2--container {
            text-align: right;
            font-family: 'Almarai', serif !important;
        }

        .select2-results__option {
            text-align: right;
        }

        .btn-group-sm {
            direction: ltr !important;
        }

        button.v-expansion-panel-header {
            font-family: 'Almarai', serif !important;
        }

        .radio-form-custom {
            float: right;
        }

        th.tabular-th {
            font-family: 'Almarai', serif !important;
            text-align: center;
        }

        span.text-muted.font-weight-bold.place-details {
            text-align: right !important;
            margin-right: 20px;
        }

        .offcanvas-close.mt-n1.pr-5 {
            left: 10px;
        }

        .kt-notification-txt.font-weight-bold.font-size-lg {
            text-align: right !important;
            margin-right: 10px !important;
        }

        .row.add_another_line {
            float: left;
            margin-left: 1px;
            margin-right: 0 !important;
        }

        i.v-icon.notranslate.fa.fa.fa.fa-plus.theme--light {
            margin-left: 5px !important;
        }

        a.font-weight-bold.font-size-h5.text-dark-75.text-hover-primary {
            text-align: right;
        }

        .text-muted.mt-1 {
            text-align: right;
        }

        .navi.mt-2 {
            float: right;
            direction: ltr;
        }

        h3.font-weight-bolder.text-dark.font-size-h4.font-size-h1-lg {
            text-align: right;
        }

        label.font-size-h6.font-weight-bolder.text-dark {
            float: right;
        }

        button.btn.btn-primary.font-weight-bolder.font-size-h6.px-15.py-4.my-3.mr-3 {
            font-family: 'Almarai', serif !important;
        }

        td.font-size-lg.font-weight-bolder.text-dark-75.align-middle.w-150px.pb-6 {
            text-align: right;
            font-family: 'Almarai', serif !important;
        }
    }

    i.v-icon.notranslate.fa.fa.fa.fa-plus.theme--light {
        margin-right: 5px;
    }

    .item-tr th {
        font-size: 15px !important;
        text-align: center;
    }

    td.item-td {
        font-size: 15px;
        font-weight: 600;
        text-align: center;
    }

    button.v-icon.success {
        color: #1BC5BD;
        background-color: #ffffff00 !important;
    }

    button.swal2-confirm.swal2-styled.danger {
        background-color: #F64E60;
    }

    .v-progress-circular.v-progress-circular--indeterminate.red--text {
        color: #F64E60;
        caret-color: #F64E60;
    }

    button.v-btn.v-btn--flat.v-btn--icon.v-btn--round.v-btn--text.theme--light.v-size--default.success--text {
        color: #1BC5BD;
    }

    button.v-btn.v-btn--flat.v-btn--icon.v-btn--round.v-btn--text.theme--light.v-size--default.danger--text {
        color: #F64E60;
    }

    button.v-icon.notranslate.v-icon--link.mdi.mdi-delete.theme--light.mr-2.danger {
        color: #F64E60;
    }

    .v-image.v-responsive.flag-icon.theme--light {
        max-width: 20px;
        max-height: 20px;
        border-radius: 35px;
        float: right !important;
        margin-left: 10px;
        margin-right: 10px;
    }

    .p-0 .card-body {
        padding: 0 0 !important;
    }

    button.v-icon.notranslate.v-icon--link.fas.fa-print.theme--light.mr-2.info {
        background-color: #ffffff08 !important;
    }

    span.select2.select2-container.select2-container--default {
        width: 100% !important;
    }

    span#select2--container {
        top: -10px !important;
    }

    .v-list-item .v-list-item__title, .v-list-item .v-list-item__subtitle {

        text-align: right !important;
    }

    .v-chip__content {
        direction: ltr !important;
    }

    button.v-icon.notranslate.v-icon--link.fa.fa.fa.fa-map-marker-alt.fa-fw.theme--light.mr-2.secondary {
        color: #03a9f4;
        background-color: #3f51b500 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #444;
        line-height: 10px;
    }

    // Check documentation for RTL css
    // Update HTML with RTL attribute at public/index.html
    /*@import "assets/css/style.vue.rtl";*/
</style>

<script>
    import {OVERRIDE_LAYOUT_CONFIG} from "@/core/services/store/config.module";
    import {mapActions} from "vuex";
    import { fcm} from "@/plugins/firebase.js";
    import api from "./mixins/request";
    import endPoints from "./mixins/endPoints";
    import request from "./mixins/endPoints";
    import {SET_AUTH, SET_ERROR} from "./core/services/store/auth.module";
    import JwtService from "@/core/services/jwt.service";

    export default {
        name: "MetronicVue",
        mounted() {
            /**
             * this is to override the layout config using saved data from localStorage
             * remove this to use config only from static json (@/core/config/layout.config.json)
             */

            this.$store.dispatch(OVERRIDE_LAYOUT_CONFIG);
            this.getLanguages();
            fcm.getToken({
                    vapidKey:
                    // should this be securly hidden?
                        "BPxX8Upk-1tfdnMpf6I6Bnv4MUX1SYOHUgDtfZp355CmdMhuNKW99NE1NQWWeD_xsCpcXAK34oFyDocWHGnDMWw",
                })
                .then((currentToken) => {
                    if (currentToken) {
                        let _this = this;


                        _this.request(
                            _this.route('admin.update', JwtService.getUser().id),
                            {
                           'fcm_token':currentToken
                            },
                            function ({data}) {

                            },
                            function ({data}) {

                            },
                            function () {


                            }
                        );

                        localStorage.setItem('fcm_token' , currentToken);

                    } else {
                        console.log("no fcm token received");
                    }
                });

        },
        methods: {
            ...mapActions('setting', ['getLanguages']),
        },


    };
</script>

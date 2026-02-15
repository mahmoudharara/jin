import Vue from "vue";
import App from "./App.vue";
import router from "./router/index.js";
import store from "@/core/services/store";
import ApiService from "@/core/services/api.service";
import MockService from "@/core/mock/mock.service";
import {VERIFY_AUTH} from "@/core/services/store/auth.module";
import {RESET_LAYOUT_CONFIG} from "@/core/services/store/config.module";
// Global 3rd party plugins
import "popper.js";
// import "tooltip.js";
import PerfectScrollbar from "perfect-scrollbar";
import ClipboardJS from "clipboard";
// Vue 3rd party plugins
import i18n from "@/core/plugins/vue-i18n";
import vuetify from "@/core/plugins/vuetify";
import "@/core/plugins/portal-vue";
import "@/core/plugins/bootstrap-vue";
import "@/core/plugins/perfect-scrollbar";
import "@/core/plugins/highlight-js";
import "@/core/plugins/inline-svg";
import "@/core/plugins/apexcharts";
import "@/core/plugins/metronic";
import "@/core/plugins/treeselect";
import "@mdi/font/css/materialdesignicons.css";
import CKEditor from '@ckeditor/ckeditor5-vue2';
Vue.use(CKEditor);

import VueContentPlaceholders from 'vue-content-placeholders'
Vue.use(VueContentPlaceholders);

Vue.config.productionTip = false;

window.PerfectScrollbar = PerfectScrollbar;
window.ClipboardJS = ClipboardJS;

// API service init
ApiService.init();

// Remove this to disable mock API
MockService.init();

require('./components');
require('./mixins/index');
require('./plugins/map');
require('./plugins/lodash');
import './core/plugins/validate'

import vuePicturePreview from 'vue-picture-preview';

Vue.component('Previewer', vuePicturePreview);

// jQuery.extend(true, jQuery.fn.datetimepicker.defaults, {
//     icons: {
//         time: 'far fa-clock',
//         date: 'far fa-calendar',
//         up: 'fas fa-arrow-up',
//         down: 'fas fa-arrow-down',
//         previous: 'fas fa-chevron-left',
//         next: 'fas fa-chevron-right',
//         today: 'fas fa-calendar-check',
//         clear: 'far fa-trash-alt',
//         close: 'far fa-times-circle'
//     }
// });
import Select2 from 'v-select2-component';

Vue.component('select2', Select2);
window.$vm = new Vue({
    router,
    store,
    i18n,
    vuetify,
    render: h => h(App)
}).$mount("#app");

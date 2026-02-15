import Vue from "vue";
import Router from "vue-router";
import routes from "@/router/routes";
import store from "@/core/services/store";
import {RESET_LAYOUT_CONFIG} from "@/core/services/store/config.module";
import {VERIFY_AUTH} from "@/core/services/store/auth.module";
import {getScopes} from "../core/services/jwt.service";

Vue.use(Router);


const router = new Router({
    base: '/admin-vue',
    mode: "history",
    linkActiveClass: "open",
    routes
});

const originalPush = router.push;
router.push = function push(location) {
    return originalPush.call(this, location).catch(err => err)
};


router.beforeEach((to, from, next) => {
    // Ensure we checked auth before each page load.
    Promise.all([store.dispatch(VERIFY_AUTH)]).then(next);

    // reset config to initial state
    store.dispatch(RESET_LAYOUT_CONFIG);

    let scopes = getScopes();
    if (to.name && to.name !== '404' && to.name !== '401' && to.name !== 'login') {

        if (!scopes.includes(to.name) && to.name!=='item.excel_create' && to.name!=='app.all'&&to.name!=='app.create'&&to.name!=='app.edit'&&to.name!=='store.sulala_items_create'&&to.name!=='item.import'&&to.name!=='category.sub_category_upload') {
            next({path: '/401'});
        }
    }
    // Scroll page to top on every route change
    // setTimeout(() => {
    //     window.scrollTo(0, 0);
    // }, 100);
});

export default router;

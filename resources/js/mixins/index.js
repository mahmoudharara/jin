import request from './request'
import endPoints from './endPoints'
import  validateMixins from './validate'
import common from './common'
import list from './list'
import route from './route'
import hash from './hash'
import model from './model'
import notification from './notification'
import order from './order'
import formBuilder from './form'
import datatableRow from './datatableRow'
import {vuex , input} from './fields'
import Vue from 'vue'

Vue.mixin(endPoints);
Vue.mixin(model);
Vue.mixin(request);
Vue.mixin(common);
Vue.mixin(validateMixins);


export {
    request,
    endPoints,
    hash,
    notification,
    route,
    input,
    order,
    datatableRow,
    vuex ,
    list ,
    formBuilder
    // formBuilder,
    // tabFormBuilder
}
(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[258],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/sort/Sort.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/sort/Sort.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _components_draggable_List__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../components/draggable/List */ "./resources/js/components/draggable/List.vue");
/* harmony import */ var _view_content_CodePreview_vue__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @/view/content/CodePreview.vue */ "./resources/js/view/content/CodePreview.vue");
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//


/* harmony default export */ __webpack_exports__["default"] = ({
  components: {
    'draggable-list': _components_draggable_List__WEBPACK_IMPORTED_MODULE_0__["default"],
    KTCodePreview: _view_content_CodePreview_vue__WEBPACK_IMPORTED_MODULE_1__["default"]
  },
  data: function data() {
    return {
      active: [],
      avatar: null,
      open: [],
      new_items: [],
      categories: [],
      is_category_loading: false,
      is_sub_category_loading: false,
      is_item_loading: false,
      selected_category: null,
      selected_sub_category: null
    };
  },
  mounted: function mounted() {
    this.__fetchCategories();
  },
  computed: {
    items: function items() {
      return this.categories;
    },
    subCategoryItems: function subCategoryItems() {
      return this.selected_category && this.selected_category.children ? this.selected_category.children : [];
    },
    // selected() {
    //     if (!this.active.length) return undefined
    //
    //     const id = this.active[0];
    //
    //     return this.categories.find(user => user.id === id)
    // },
    pageTitle: function pageTitle() {
      return this.__trans('sort_categories');
    }
  },
  watch: {
    selected: function selected(newVal) {}
  },
  methods: {
    checkStart: function checkStart() {
      for (var _len = arguments.length, args = new Array(_len), _key = 0; _key < _len; _key++) {
        args[_key] = arguments[_key];
      }

      console.log('checkkkk start', args);
    },
    onSelectCategory: function onSelectCategory(item, index) {
      var newItem = _.find(this.categories, function (category) {
        return category.id === item.id;
      });

      if (newItem) {
        // alert('ff');
        this.$set(this, 'selected_category', newItem); // this.selected_category = newItem;

        console.log('newItem', newItem);
      }

      this.new_items = [];
      console.log('onSelect', item, index);
    },
    onSelectSubCategory: function onSelectSubCategory(item, index) {
      var newItem = _.find(this.selected_category.children, function (subCategory) {
        return subCategory.id === item.id;
      });

      if (newItem) {
        this.selected_sub_category = newItem;

        var _this = this;

        _this.is_item_loading = true;

        _this.request(_this.route('item.index'), {
          params: {
            no_pagination: true,
            order_by: 'ordered',
            sub_category_id: newItem.id,
            sorting: true,
            sort_by: 'asc'
          }
        }, function (_ref) {
          var data = _ref.data;
          _this.new_items = data.data;
        }, function (_ref2) {
          var data = _ref2.data;
        }, function () {
          _this.is_item_loading = false;
        });
      }

      console.log('onSelect', item, index);
    },
    checkEnd: function checkEnd(event, list, resource) {
      var _this = this;

      _this["is_".concat(resource, "_loading")] = true;

      _this.request(_this.route("".concat(resource, ".order")), {
        list: list
      }, function (_ref3) {
        var data = _ref3.data;
      }, function (_ref4) {
        var data = _ref4.data;
      }, function () {
        _this["is_".concat(resource, "_loading")] = false;
      });

      console.log('checkkkk end', event.newIndex, event.oldIndex, resource, list);
    },
    __fetchCategories: function __fetchCategories() {
      var _this = this;

      _this.request(_this.route('category.index'), {
        params: {
          no_pagination: true,
          order_by: 'ordered',
          sort_by: 'asc'
        }
      }, function (_ref5) {
        var data = _ref5.data;
        _this.categories = data.data;
      }, function (_ref6) {
        var data = _ref6.data;
      }, function () {});
    }
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/sort/Sort.vue?vue&type=template&id=66f12818&":
/*!*******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/sort/Sort.vue?vue&type=template&id=66f12818& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function() {
  var _vm = this
  var _h = _vm.$createElement
  var _c = _vm._self._c || _h
  return _c(
    "v-row",
    { staticClass: "pa-4", attrs: { justify: "space-between" } },
    [
      _c(
        "v-col",
        { attrs: { cols: "4" } },
        [
          _c(
            "b-card",
            {
              scopedSlots: _vm._u([
                {
                  key: "header",
                  fn: function() {
                    return [
                      _c("h6", { staticClass: "mb-0" }, [
                        _vm._v(_vm._s(_vm.__trans("categories")))
                      ])
                    ]
                  },
                  proxy: true
                }
              ])
            },
            [
              _vm._v(" "),
              _c("draggable-list", {
                attrs: {
                  items: _vm.items,
                  resource: "category",
                  "image-key": "image_small",
                  selected: _vm.selected_category,
                  loading: _vm.is_category_loading
                },
                on: { end: _vm.checkEnd, "item-clicked": _vm.onSelectCategory }
              })
            ],
            1
          )
        ],
        1
      ),
      _vm._v(" "),
      _c(
        "v-col",
        { attrs: { cols: "4" } },
        [
          _c(
            "b-card",
            {
              scopedSlots: _vm._u([
                {
                  key: "header",
                  fn: function() {
                    return [
                      _c("h6", { staticClass: "mb-0" }, [
                        _vm._v(_vm._s(_vm.__trans("sub_categories")))
                      ])
                    ]
                  },
                  proxy: true
                }
              ])
            },
            [
              _vm._v(" "),
              _vm.selected_category
                ? _c("draggable-list", {
                    attrs: {
                      items: _vm.subCategoryItems,
                      selected: _vm.selected_sub_category,
                      loading: _vm.is_sub_category_loading,
                      resource: "sub_category"
                    },
                    on: {
                      end: _vm.checkEnd,
                      "item-clicked": _vm.onSelectSubCategory
                    }
                  })
                : _vm._e()
            ],
            1
          )
        ],
        1
      ),
      _vm._v(" "),
      _c(
        "v-col",
        { attrs: { cols: "4" } },
        [
          _c(
            "b-card",
            {
              scopedSlots: _vm._u([
                {
                  key: "header",
                  fn: function() {
                    return [
                      _c("h6", { staticClass: "mb-0" }, [
                        _vm._v(_vm._s(_vm.__trans("items")))
                      ])
                    ]
                  },
                  proxy: true
                }
              ])
            },
            [
              _vm._v(" "),
              _vm.selected_sub_category && _vm.selected_sub_category.id
                ? _c("draggable-list", {
                    attrs: {
                      loading: _vm.is_item_loading,
                      items: _vm.new_items,
                      resource: "item"
                    },
                    on: { end: _vm.checkEnd }
                  })
                : _vm._e()
            ],
            1
          )
        ],
        1
      )
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/view/pages/sort/Sort.vue":
/*!***********************************************!*\
  !*** ./resources/js/view/pages/sort/Sort.vue ***!
  \***********************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Sort_vue_vue_type_template_id_66f12818___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Sort.vue?vue&type=template&id=66f12818& */ "./resources/js/view/pages/sort/Sort.vue?vue&type=template&id=66f12818&");
/* harmony import */ var _Sort_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Sort.vue?vue&type=script&lang=js& */ "./resources/js/view/pages/sort/Sort.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vuetify-loader/lib/runtime/installComponents.js */ "./node_modules/vuetify-loader/lib/runtime/installComponents.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! vuetify/lib/components/VGrid */ "./node_modules/vuetify/lib/components/VGrid/index.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Sort_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Sort_vue_vue_type_template_id_66f12818___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Sort_vue_vue_type_template_id_66f12818___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* vuetify-loader */



_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3___default()(component, {VCol: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_4__["VCol"],VRow: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_4__["VRow"]})


/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/view/pages/sort/Sort.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/view/pages/sort/Sort.vue?vue&type=script&lang=js&":
/*!************************************************************************!*\
  !*** ./resources/js/view/pages/sort/Sort.vue?vue&type=script&lang=js& ***!
  \************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Sort_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./Sort.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/sort/Sort.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Sort_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/view/pages/sort/Sort.vue?vue&type=template&id=66f12818&":
/*!******************************************************************************!*\
  !*** ./resources/js/view/pages/sort/Sort.vue?vue&type=template&id=66f12818& ***!
  \******************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Sort_vue_vue_type_template_id_66f12818___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./Sort.vue?vue&type=template&id=66f12818& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/sort/Sort.vue?vue&type=template&id=66f12818&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Sort_vue_vue_type_template_id_66f12818___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Sort_vue_vue_type_template_id_66f12818___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
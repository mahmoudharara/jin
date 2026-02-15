(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[272],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=script&lang=js&":
/*!*************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _view_content_CodePreview_vue__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @/view/content/CodePreview.vue */ "./resources/js/view/content/CodePreview.vue");
/* harmony import */ var _core_services_store_breadcrumbs_module__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @/core/services/store/breadcrumbs.module */ "./resources/js/core/services/store/breadcrumbs.module.js");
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
  data: function data() {
    return {
      code1: {
        html: "<v-container fluid>\n  <v-checkbox v-model=\"code1.checkbox1\" :label=\"`Checkbox 1: ${code1.checkbox1.toString()}`\"></v-checkbox>\n  <v-checkbox v-model=\"code1.checkbox2\" :label=\"`Checkbox 2: ${code1.checkbox2.toString()}`\"></v-checkbox>\n</v-container>",
        js: "export default {\n    data () {\n      return {\n        checkbox1: true,\n        checkbox2: false,\n      }\n    },\n  }",
        checkbox1: true,
        checkbox2: false
      },
      code2: {
        html: "<v-container fluid>\n  <p>{{ selected }}</p>\n  <v-checkbox v-model=\"selected\" label=\"John\" value=\"John\"></v-checkbox>\n  <v-checkbox v-model=\"selected\" label=\"Jacob\" value=\"Jacob\"></v-checkbox>\n</v-container>",
        js: "export default {\n  data () {\n    return {\n      selected: ['John'],\n    }\n  },\n}",
        selected: ["John"]
      },
      code3: {
        html: "<v-container fluid>\n  <p>{{ radios || 'null' }}</p>\n  <v-radio-group v-model=\"radios\" :mandatory=\"false\">\n    <v-radio label=\"Radio 1\" value=\"radio-1\"></v-radio>\n    <v-radio label=\"Radio 2\" value=\"radio-2\"></v-radio>\n  </v-radio-group>\n</v-container>",
        js: "export default {\n    data () {\n      return {\n        radios: 'radio-1',\n      }\n    },\n  }",
        radios: "radio-1"
      },
      code4: {
        html: "<v-container fluid>\n  <v-switch v-model=\"switch1\" :label=\"`Switch 1: ${switch1.toString()}`\"></v-switch>\n  <v-switch v-model=\"switch2\" :label=\"`Switch 2: ${switch2.toString()}`\"></v-switch>\n</v-container>",
        js: "export default {\n  data () {\n    return {\n      switch1: true,\n      switch2: false,\n    }\n  },\n}",
        switch1: true,
        switch2: false
      },
      code5: {
        html: "<v-card flat>\n  <v-card-text>\n    <v-container fluid>\n      <v-row>\n        <v-col cols=\"12\" sm=\"6\" md=\"6\">\n          <v-radio-group v-model=\"ex7\" column>\n            <v-radio\n              label=\"red\"\n              color=\"red\"\n              value=\"red\"\n            ></v-radio>\n            <v-radio\n              label=\"red darken-3\"\n              color=\"red darken-3\"\n              value=\"red darken-3\"\n            ></v-radio>\n            <v-radio\n              label=\"indigo\"\n              color=\"indigo\"\n              value=\"indigo\"\n            ></v-radio>\n            <v-radio\n              label=\"indigo darken-3\"\n              color=\"indigo darken-3\"\n              value=\"indigo darken-3\"\n            ></v-radio>\n            <v-radio\n              label=\"orange\"\n              color=\"orange\"\n              value=\"orange\"\n            ></v-radio>\n            <v-radio\n              label=\"orange darken-3\"\n              color=\"orange darken-3\"\n              value=\"orange darken-3\"\n            ></v-radio>\n          </v-radio-group>\n        </v-col>\n        <v-col cols=\"12\" sm=\"6\" md=\"6\">\n          <v-radio-group v-model=\"ex8\" column>\n            <v-radio\n              label=\"primary\"\n              color=\"primary\"\n              value=\"primary\"\n            ></v-radio>\n            <v-radio\n              label=\"secondary\"\n              color=\"secondary\"\n              value=\"secondary\"\n            ></v-radio>\n            <v-radio\n              label=\"success\"\n              color=\"success\"\n              value=\"success\"\n            ></v-radio>\n            <v-radio\n              label=\"info\"\n              color=\"info\"\n              value=\"info\"\n            ></v-radio>\n            <v-radio\n              label=\"warning\"\n              color=\"warning\"\n              value=\"warning\"\n            ></v-radio>\n            <v-radio\n              label=\"error\"\n              color=\"error\"\n              value=\"error\"\n            ></v-radio>\n          </v-radio-group>\n        </v-col>\n      </v-row>\n    </v-container>\n  </v-card-text>",
        js: "export default {\n  data () {\n    return {\n      ex7: 'red',\n      ex8: 'primary',\n    }\n  },\n}"
      },
      code6: {
        html: "<v-container fluid>\n  <v-row class=\"dark--text\">\n    <v-col cols=\"6\">on</v-col>\n    <v-col cols=\"6\">off</v-col>\n  </v-row>\n  <v-row>\n    <v-col cols=\"6\">\n      <v-switch value input-value=\"true\"></v-switch>\n    </v-col>\n    <v-col cols=\"6\">\n      <v-switch></v-switch>\n    </v-col>\n  </v-row>\n  <v-row class=\"dark--text\">\n    <v-col cols=\"6\">on disabled</v-col>\n    <v-col cols=\"6\">off disabled</v-col>\n  </v-row>\n  <v-row>\n    <v-col cols=\"6\">\n      <v-switch value input-value=\"true\" disabled></v-switch>\n    </v-col>\n    <v-col cols=\"6\">\n      <v-switch disabled></v-switch>\n    </v-col>\n  </v-row>\n  <v-row class=\"dark--text\">\n    <v-col cols=\"6\">on loading</v-col>\n    <v-col cols=\"6\">off loading</v-col>\n  </v-row>\n  <v-row>\n    <v-col cols=\"6\">\n      <v-switch loading=\"warning\" value input-value=\"true\"></v-switch>\n    </v-col>\n    <v-col cols=\"6\">\n      <v-switch loading=\"warning\"></v-switch>\n    </v-col>\n  </v-row>\n</v-container>"
      },
      code7: {
        html: "<v-container fluid>\n  <v-checkbox v-model=\"checkbox\">\n    <template v-slot:label>\n      <div>\n        I agree that\n        <v-tooltip bottom>\n          <template v-slot:activator=\"{ on }\">\n            <a\n              target=\"_blank\"\n              href=\"http://vuetifyjs.com\"\n              @click.stop\n              v-on=\"on\"\n            >\n              Vuetify\n            </a>\n          </template>\n          Opens in new window\n        </v-tooltip>\n        is awesome\n      </div>\n    </template>\n  </v-checkbox>\n\n  <v-radio-group v-model=\"radios\">\n    <template v-slot:label>\n      <div>Your favourite <strong>search engine</strong></div>\n    </template>\n    <v-radio value=\"Google\">\n      <template v-slot:label>\n        <div>Of course it's <strong class=\"success--text\">Google</strong></div>\n      </template>\n    </v-radio>\n    <v-radio value=\"Duckduckgo\">\n      <template v-slot:label>\n        <div>Definitely <strong class=\"primary--text\">Duckduckgo</strong></div>\n      </template>\n    </v-radio>\n  </v-radio-group>\n\n  <v-switch v-model=\"switchMe\">\n    <template v-slot:label>\n      Turn on the progress: <v-progress-circular :indeterminate=\"switchMe\" :value=\"0\" size=\"24\" class=\"ml-2\"></v-progress-circular>\n    </template>\n  </v-switch>\n</v-container>",
        js: "export default {\n  data () {\n    return {\n      checkbox: false,\n      radios: 'Duckduckgo',\n      switchMe: false,\n    }\n  },\n}",
        checkbox: false,
        radios: "Duckduckgo",
        switchMe: false
      },
      code8: {
        html: "<v-card flat>\n  <v-card-text>\n    <v-container fluid>\n      <v-row>\n        <v-col cols=\"12\" sm=\"4\" md=\"4\">\n          <v-switch\n            v-model=\"ex11\"\n            label=\"red\"\n            color=\"red\"\n            value=\"red\"\n            hide-details\n          ></v-switch>\n          <v-switch\n            v-model=\"ex11\"\n            label=\"red darken-3\"\n            color=\"red darken-3\"\n            value=\"red darken-3\"\n            hide-details\n          ></v-switch>\n        </v-col>\n        <v-col cols=\"12\" sm=\"4\" md=\"4\">\n          <v-switch\n            v-model=\"ex11\"\n            label=\"indigo\"\n            color=\"indigo\"\n            value=\"indigo\"\n            hide-details\n          ></v-switch>\n          <v-switch\n            v-model=\"ex11\"\n            label=\"indigo darken-3\"\n            color=\"indigo darken-3\"\n            value=\"indigo darken-3\"\n            hide-details\n          ></v-switch>\n        </v-col>\n        <v-col cols=\"12\" sm=\"4\" md=\"4\">\n          <v-switch\n            v-model=\"ex11\"\n            label=\"orange\"\n            color=\"orange\"\n            value=\"orange\"\n            hide-details\n          ></v-switch>\n          <v-switch\n            v-model=\"ex11\"\n            label=\"orange darken-3\"\n            color=\"orange darken-3\"\n            value=\"orange darken-3\"\n            hide-details\n          ></v-switch>\n        </v-col>\n      </v-row>\n\n      <v-row class=\"mt-12\">\n        <v-col cols=\"12\" sm=\"4\" md=\"4\">\n          <v-switch\n            v-model=\"ex11\"\n            label=\"primary\"\n            color=\"primary\"\n            value=\"primary\"\n            hide-details\n          ></v-switch>\n          <v-switch\n            v-model=\"ex11\"\n            label=\"secondary\"\n            color=\"secondary\"\n            value=\"secondary\"\n            hide-details\n          ></v-switch>\n        </v-col>\n        <v-col cols=\"12\" sm=\"4\" md=\"4\">\n          <v-switch\n            v-model=\"ex11\"\n            label=\"success\"\n            color=\"success\"\n            value=\"success\"\n            hide-details\n          ></v-switch>\n          <v-switch\n            v-model=\"ex11\"\n            label=\"info\"\n            color=\"info\"\n            value=\"info\"\n            hide-details\n          ></v-switch>\n        </v-col>\n        <v-col cols=\"12\" sm=\"4\" md=\"4\">\n          <v-switch\n            v-model=\"ex11\"\n            label=\"warning\"\n            color=\"warning\"\n            value=\"warning\"\n            hide-details\n          ></v-switch>\n          <v-switch\n            v-model=\"ex11\"\n            label=\"error\"\n            color=\"error\"\n            value=\"error\"\n            hide-details\n          ></v-switch>\n        </v-col>\n      </v-row>\n    </v-container>\n  </v-card-text>\n</v-card>",
        js: "export default {\n  data () {\n    return {\n      ex11: ['red', 'indigo', 'orange', 'primary', 'secondary', 'success', 'info', 'warning', 'error', 'red darken-3', 'indigo darken-3', 'orange darken-3'],\n    }\n  },\n}",
        ex11: ["red", "indigo", "orange", "primary", "secondary", "success", "info", "warning", "error", "red darken-3", "indigo darken-3", "orange darken-3"]
      }
    };
  },
  components: {
    KTCodePreview: _view_content_CodePreview_vue__WEBPACK_IMPORTED_MODULE_0__["default"]
  },
  mounted: function mounted() {
    this.$store.dispatch(_core_services_store_breadcrumbs_module__WEBPACK_IMPORTED_MODULE_1__["SET_BREADCRUMB"], [{
      title: "Vuetify",
      route: "alerts"
    }, {
      title: "Form Inputs & Control",
      route: "autocompletes"
    }, {
      title: "Selection Controls"
    }]);
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=template&id=6f182eac&":
/*!*****************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=template&id=6f182eac& ***!
  \*****************************************************************************************************************************************************************************************************************************************************************************************/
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
    "div",
    [
      _c(
        "b-alert",
        {
          staticClass:
            "alert alert-custom alert-white alert-shadow fade show gutter-b",
          attrs: { show: "", variant: "light" }
        },
        [
          _c("div", { staticClass: "alert-icon" }, [
            _c(
              "span",
              { staticClass: "svg-icon svg-icon-lg" },
              [
                _c("inline-svg", {
                  attrs: { src: "/media/svg/icons/Tools/Compass.svg" }
                })
              ],
              1
            )
          ]),
          _vm._v(" "),
          _c("div", { staticClass: "alert-text" }, [
            _c("b", [_vm._v("Selection controls")]),
            _vm._v(
              " Selection control components allow a user to\n      select options. These components "
            ),
            _c("strong", [_vm._v("must")]),
            _vm._v(" be used with the\n      "),
            _c("code", [_vm._v("v-model")]),
            _vm._v(" prop as they do not maintain their own state.\n      "),
            _c(
              "a",
              {
                staticClass: "font-weight-bold",
                attrs: {
                  href:
                    "https://vuetifyjs.com/en/components/selection-controls",
                  target: "_blank"
                }
              },
              [_vm._v("\n        See documentation.\n      ")]
            )
          ])
        ]
      ),
      _vm._v(" "),
      _c("div", { staticClass: "row" }, [
        _c(
          "div",
          { staticClass: "col-md-6" },
          [
            _c("KTCodePreview", {
              attrs: { title: "Checkboxes - Boolean" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c(
                        "v-container",
                        { attrs: { fluid: "" } },
                        [
                          _c("v-checkbox", {
                            attrs: {
                              label:
                                "Checkbox 1: " + _vm.code1.checkbox1.toString()
                            },
                            model: {
                              value: _vm.code1.checkbox1,
                              callback: function($$v) {
                                _vm.$set(_vm.code1, "checkbox1", $$v)
                              },
                              expression: "code1.checkbox1"
                            }
                          }),
                          _vm._v(" "),
                          _c("v-checkbox", {
                            attrs: {
                              label:
                                "Checkbox 2: " + _vm.code1.checkbox2.toString()
                            },
                            model: {
                              value: _vm.code1.checkbox2,
                              callback: function($$v) {
                                _vm.$set(_vm.code1, "checkbox2", $$v)
                              },
                              expression: "code1.checkbox2"
                            }
                          })
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code1.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code1.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Radios - Default" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c(
                        "v-container",
                        { attrs: { fluid: "" } },
                        [
                          _c("p", [_vm._v(_vm._s(_vm.code3.radios || "null"))]),
                          _vm._v(" "),
                          _c(
                            "v-radio-group",
                            {
                              attrs: { mandatory: false },
                              model: {
                                value: _vm.code3.radios,
                                callback: function($$v) {
                                  _vm.$set(_vm.code3, "radios", $$v)
                                },
                                expression: "code3.radios"
                              }
                            },
                            [
                              _c("v-radio", {
                                attrs: { label: "Radio 1", value: "radio-1" }
                              }),
                              _vm._v(" "),
                              _c("v-radio", {
                                attrs: { label: "Radio 2", value: "radio-2" }
                              })
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code3.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code3.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Radios - Colors" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v(
                          "\n            Radios can be colored by using any of the builtin colors and\n            contextual names using the "
                        ),
                        _c("code", [_vm._v("color")]),
                        _vm._v(" prop.\n          ")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        { attrs: { flat: "" } },
                        [
                          _c(
                            "v-card-text",
                            [
                              _c(
                                "v-container",
                                { attrs: { fluid: "" } },
                                [
                                  _c(
                                    "v-row",
                                    [
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "6",
                                            md: "6"
                                          }
                                        },
                                        [
                                          _c(
                                            "v-radio-group",
                                            {
                                              attrs: { column: "" },
                                              model: {
                                                value: _vm.code5.ex7,
                                                callback: function($$v) {
                                                  _vm.$set(
                                                    _vm.code5,
                                                    "ex7",
                                                    $$v
                                                  )
                                                },
                                                expression: "code5.ex7"
                                              }
                                            },
                                            [
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "red",
                                                  color: "red",
                                                  value: "red"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "red darken-3",
                                                  color: "red darken-3",
                                                  value: "red darken-3"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "indigo",
                                                  color: "indigo",
                                                  value: "indigo"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "indigo darken-3",
                                                  color: "indigo darken-3",
                                                  value: "indigo darken-3"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "orange",
                                                  color: "orange",
                                                  value: "orange"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "orange darken-3",
                                                  color: "orange darken-3",
                                                  value: "orange darken-3"
                                                }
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
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "6",
                                            md: "6"
                                          }
                                        },
                                        [
                                          _c(
                                            "v-radio-group",
                                            {
                                              attrs: { column: "" },
                                              model: {
                                                value: _vm.code5.ex8,
                                                callback: function($$v) {
                                                  _vm.$set(
                                                    _vm.code5,
                                                    "ex8",
                                                    $$v
                                                  )
                                                },
                                                expression: "code5.ex8"
                                              }
                                            },
                                            [
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "primary",
                                                  color: "primary",
                                                  value: "primary"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "secondary",
                                                  color: "secondary",
                                                  value: "secondary"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "success",
                                                  color: "success",
                                                  value: "success"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "info",
                                                  color: "info",
                                                  value: "info"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "warning",
                                                  color: "warning",
                                                  value: "warning"
                                                }
                                              }),
                                              _vm._v(" "),
                                              _c("v-radio", {
                                                attrs: {
                                                  label: "error",
                                                  color: "error",
                                                  value: "error"
                                                }
                                              })
                                            ],
                                            1
                                          )
                                        ],
                                        1
                                      )
                                    ],
                                    1
                                  )
                                ],
                                1
                              )
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code5.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code5.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Switches - Colors" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v(
                          "\n            Switches can be colored by using any of the builtin colors and\n            contextual names using the "
                        ),
                        _c("code", [_vm._v("color")]),
                        _vm._v(" prop.\n          ")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        { attrs: { flat: "" } },
                        [
                          _c(
                            "v-card-text",
                            [
                              _c(
                                "v-container",
                                { attrs: { fluid: "" } },
                                [
                                  _c(
                                    "v-row",
                                    [
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "4",
                                            md: "4"
                                          }
                                        },
                                        [
                                          _c("v-switch", {
                                            attrs: {
                                              label: "red",
                                              color: "red",
                                              value: "red",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          }),
                                          _vm._v(" "),
                                          _c("v-switch", {
                                            attrs: {
                                              label: "red darken-3",
                                              color: "red darken-3",
                                              value: "red darken-3",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          })
                                        ],
                                        1
                                      ),
                                      _vm._v(" "),
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "4",
                                            md: "4"
                                          }
                                        },
                                        [
                                          _c("v-switch", {
                                            attrs: {
                                              label: "indigo",
                                              color: "indigo",
                                              value: "indigo",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          }),
                                          _vm._v(" "),
                                          _c("v-switch", {
                                            attrs: {
                                              label: "indigo darken-3",
                                              color: "indigo darken-3",
                                              value: "indigo darken-3",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          })
                                        ],
                                        1
                                      ),
                                      _vm._v(" "),
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "4",
                                            md: "4"
                                          }
                                        },
                                        [
                                          _c("v-switch", {
                                            attrs: {
                                              label: "orange",
                                              color: "orange",
                                              value: "orange",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          }),
                                          _vm._v(" "),
                                          _c("v-switch", {
                                            attrs: {
                                              label: "orange darken-3",
                                              color: "orange darken-3",
                                              value: "orange darken-3",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          })
                                        ],
                                        1
                                      )
                                    ],
                                    1
                                  ),
                                  _vm._v(" "),
                                  _c(
                                    "v-row",
                                    { staticClass: "mt-12" },
                                    [
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "4",
                                            md: "4"
                                          }
                                        },
                                        [
                                          _c("v-switch", {
                                            attrs: {
                                              label: "primary",
                                              color: "primary",
                                              value: "primary",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          }),
                                          _vm._v(" "),
                                          _c("v-switch", {
                                            attrs: {
                                              label: "secondary",
                                              color: "secondary",
                                              value: "secondary",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          })
                                        ],
                                        1
                                      ),
                                      _vm._v(" "),
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "4",
                                            md: "4"
                                          }
                                        },
                                        [
                                          _c("v-switch", {
                                            attrs: {
                                              label: "success",
                                              color: "success",
                                              value: "success",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          }),
                                          _vm._v(" "),
                                          _c("v-switch", {
                                            attrs: {
                                              label: "info",
                                              color: "info",
                                              value: "info",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          })
                                        ],
                                        1
                                      ),
                                      _vm._v(" "),
                                      _c(
                                        "v-col",
                                        {
                                          attrs: {
                                            cols: "12",
                                            sm: "4",
                                            md: "4"
                                          }
                                        },
                                        [
                                          _c("v-switch", {
                                            attrs: {
                                              label: "warning",
                                              color: "warning",
                                              value: "warning",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          }),
                                          _vm._v(" "),
                                          _c("v-switch", {
                                            attrs: {
                                              label: "error",
                                              color: "error",
                                              value: "error",
                                              "hide-details": ""
                                            },
                                            model: {
                                              value: _vm.code8.ex11,
                                              callback: function($$v) {
                                                _vm.$set(_vm.code8, "ex11", $$v)
                                              },
                                              expression: "code8.ex11"
                                            }
                                          })
                                        ],
                                        1
                                      )
                                    ],
                                    1
                                  )
                                ],
                                1
                              )
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code8.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code8.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            })
          ],
          1
        ),
        _vm._v(" "),
        _c(
          "div",
          { staticClass: "col-md-6" },
          [
            _c("KTCodePreview", {
              attrs: { title: "Checkboxes - Array" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c(
                        "v-container",
                        { attrs: { fluid: "" } },
                        [
                          _c("p", [_vm._v(_vm._s(_vm.code2.selected))]),
                          _vm._v(" "),
                          _c("v-checkbox", {
                            attrs: { label: "John", value: "John" },
                            model: {
                              value: _vm.code2.selected,
                              callback: function($$v) {
                                _vm.$set(_vm.code2, "selected", $$v)
                              },
                              expression: "code2.selected"
                            }
                          }),
                          _vm._v(" "),
                          _c("v-checkbox", {
                            attrs: { label: "Jacob", value: "Jacob" },
                            model: {
                              value: _vm.code2.selected,
                              callback: function($$v) {
                                _vm.$set(_vm.code2, "selected", $$v)
                              },
                              expression: "code2.selected"
                            }
                          })
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code2.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code2.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Switches - Boolean" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c(
                        "v-container",
                        { attrs: { fluid: "" } },
                        [
                          _c("v-switch", {
                            attrs: {
                              label: "Switch 1: " + _vm.code4.switch1.toString()
                            },
                            model: {
                              value: _vm.code4.switch1,
                              callback: function($$v) {
                                _vm.$set(_vm.code4, "switch1", $$v)
                              },
                              expression: "code4.switch1"
                            }
                          }),
                          _vm._v(" "),
                          _c("v-switch", {
                            attrs: {
                              label: "Switch 2: " + _vm.code4.switch2.toString()
                            },
                            model: {
                              value: _vm.code4.switch2,
                              callback: function($$v) {
                                _vm.$set(_vm.code4, "switch2", $$v)
                              },
                              expression: "code4.switch2"
                            }
                          })
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code4.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code4.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Switches - States" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c(
                        "v-container",
                        { attrs: { fluid: "" } },
                        [
                          _c(
                            "v-row",
                            { staticClass: "dark--text" },
                            [
                              _c("v-col", { attrs: { cols: "6" } }, [
                                _vm._v("on")
                              ]),
                              _vm._v(" "),
                              _c("v-col", { attrs: { cols: "6" } }, [
                                _vm._v("off")
                              ])
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-row",
                            [
                              _c(
                                "v-col",
                                { attrs: { cols: "6" } },
                                [
                                  _c("v-switch", {
                                    attrs: { value: "", "input-value": "true" }
                                  })
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-col",
                                { attrs: { cols: "6" } },
                                [_c("v-switch")],
                                1
                              )
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-row",
                            { staticClass: "dark--text" },
                            [
                              _c("v-col", { attrs: { cols: "6" } }, [
                                _vm._v("on disabled")
                              ]),
                              _vm._v(" "),
                              _c("v-col", { attrs: { cols: "6" } }, [
                                _vm._v("off disabled")
                              ])
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-row",
                            [
                              _c(
                                "v-col",
                                { attrs: { cols: "6" } },
                                [
                                  _c("v-switch", {
                                    attrs: {
                                      value: "",
                                      "input-value": "true",
                                      disabled: ""
                                    }
                                  })
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-col",
                                { attrs: { cols: "6" } },
                                [_c("v-switch", { attrs: { disabled: "" } })],
                                1
                              )
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-row",
                            { staticClass: "dark--text" },
                            [
                              _c("v-col", { attrs: { cols: "6" } }, [
                                _vm._v("on loading")
                              ]),
                              _vm._v(" "),
                              _c("v-col", { attrs: { cols: "6" } }, [
                                _vm._v("off loading")
                              ])
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-row",
                            [
                              _c(
                                "v-col",
                                { attrs: { cols: "6" } },
                                [
                                  _c("v-switch", {
                                    attrs: {
                                      loading: "warning",
                                      value: "",
                                      "input-value": "true"
                                    }
                                  })
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-col",
                                { attrs: { cols: "6" } },
                                [
                                  _c("v-switch", {
                                    attrs: { loading: "warning" }
                                  })
                                ],
                                1
                              )
                            ],
                            1
                          )
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code6.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Label slot" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v(
                          "\n            Selection controls' labels can be defined in\n            "
                        ),
                        _c("code", [_vm._v("label")]),
                        _vm._v(
                          " slot - that will allow to use HTML content\n          "
                        )
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-container",
                        { attrs: { fluid: "" } },
                        [
                          _c("v-checkbox", {
                            scopedSlots: _vm._u([
                              {
                                key: "label",
                                fn: function() {
                                  return [
                                    _c(
                                      "div",
                                      [
                                        _vm._v(
                                          "\n                  I agree that\n                  "
                                        ),
                                        _c(
                                          "v-tooltip",
                                          {
                                            attrs: { bottom: "" },
                                            scopedSlots: _vm._u([
                                              {
                                                key: "activator",
                                                fn: function(ref) {
                                                  var on = ref.on
                                                  return [
                                                    _c(
                                                      "a",
                                                      _vm._g(
                                                        {
                                                          attrs: {
                                                            target: "_blank",
                                                            href:
                                                              "http://vuetifyjs.com"
                                                          },
                                                          on: {
                                                            click: function(
                                                              $event
                                                            ) {
                                                              $event.stopPropagation()
                                                            }
                                                          }
                                                        },
                                                        on
                                                      ),
                                                      [
                                                        _vm._v(
                                                          "\n                        Vuetify\n                      "
                                                        )
                                                      ]
                                                    )
                                                  ]
                                                }
                                              }
                                            ])
                                          },
                                          [
                                            _vm._v(
                                              "\n                    Opens in new window\n                  "
                                            )
                                          ]
                                        ),
                                        _vm._v(
                                          "\n                  is awesome\n                "
                                        )
                                      ],
                                      1
                                    )
                                  ]
                                },
                                proxy: true
                              }
                            ]),
                            model: {
                              value: _vm.code7.checkbox,
                              callback: function($$v) {
                                _vm.$set(_vm.code7, "checkbox", $$v)
                              },
                              expression: "code7.checkbox"
                            }
                          }),
                          _vm._v(" "),
                          _c(
                            "v-radio-group",
                            {
                              scopedSlots: _vm._u([
                                {
                                  key: "label",
                                  fn: function() {
                                    return [
                                      _c("div", [
                                        _vm._v("Your favourite "),
                                        _c("strong", [_vm._v("search engine")])
                                      ])
                                    ]
                                  },
                                  proxy: true
                                }
                              ]),
                              model: {
                                value: _vm.code7.radios,
                                callback: function($$v) {
                                  _vm.$set(_vm.code7, "radios", $$v)
                                },
                                expression: "code7.radios"
                              }
                            },
                            [
                              _vm._v(" "),
                              _c("v-radio", {
                                attrs: { value: "Google" },
                                scopedSlots: _vm._u([
                                  {
                                    key: "label",
                                    fn: function() {
                                      return [
                                        _c("div", [
                                          _vm._v(
                                            "\n                    Of course it's\n                    "
                                          ),
                                          _c(
                                            "strong",
                                            { staticClass: "success--text" },
                                            [_vm._v("Google")]
                                          )
                                        ])
                                      ]
                                    },
                                    proxy: true
                                  }
                                ])
                              }),
                              _vm._v(" "),
                              _c("v-radio", {
                                attrs: { value: "Duckduckgo" },
                                scopedSlots: _vm._u([
                                  {
                                    key: "label",
                                    fn: function() {
                                      return [
                                        _c("div", [
                                          _vm._v(
                                            "\n                    Definitely\n                    "
                                          ),
                                          _c(
                                            "strong",
                                            { staticClass: "primary--text" },
                                            [_vm._v("Duckduckgo")]
                                          )
                                        ])
                                      ]
                                    },
                                    proxy: true
                                  }
                                ])
                              })
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c("v-switch", {
                            scopedSlots: _vm._u([
                              {
                                key: "label",
                                fn: function() {
                                  return [
                                    _vm._v(
                                      "\n                Turn on the progress:\n                "
                                    ),
                                    _c("v-progress-circular", {
                                      staticClass: "ml-2",
                                      attrs: {
                                        indeterminate: _vm.code7.switchMe,
                                        value: 0,
                                        size: "24"
                                      }
                                    })
                                  ]
                                },
                                proxy: true
                              }
                            ]),
                            model: {
                              value: _vm.code7.switchMe,
                              callback: function($$v) {
                                _vm.$set(_vm.code7, "switchMe", $$v)
                              },
                              expression: "code7.switchMe"
                            }
                          })
                        ],
                        1
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "html",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code7.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code7.js) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            })
          ],
          1
        )
      ])
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/view/pages/vuetify/forms/SelectionControls.vue":
/*!*********************************************************************!*\
  !*** ./resources/js/view/pages/vuetify/forms/SelectionControls.vue ***!
  \*********************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _SelectionControls_vue_vue_type_template_id_6f182eac___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./SelectionControls.vue?vue&type=template&id=6f182eac& */ "./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=template&id=6f182eac&");
/* harmony import */ var _SelectionControls_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./SelectionControls.vue?vue&type=script&lang=js& */ "./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../../node_modules/vuetify-loader/lib/runtime/installComponents.js */ "./node_modules/vuetify-loader/lib/runtime/installComponents.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! vuetify/lib/components/VCard */ "./node_modules/vuetify/lib/components/VCard/index.js");
/* harmony import */ var vuetify_lib_components_VCheckbox__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! vuetify/lib/components/VCheckbox */ "./node_modules/vuetify/lib/components/VCheckbox/index.js");
/* harmony import */ var vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! vuetify/lib/components/VGrid */ "./node_modules/vuetify/lib/components/VGrid/index.js");
/* harmony import */ var vuetify_lib_components_VProgressCircular__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! vuetify/lib/components/VProgressCircular */ "./node_modules/vuetify/lib/components/VProgressCircular/index.js");
/* harmony import */ var vuetify_lib_components_VRadioGroup__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! vuetify/lib/components/VRadioGroup */ "./node_modules/vuetify/lib/components/VRadioGroup/index.js");
/* harmony import */ var vuetify_lib_components_VSwitch__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! vuetify/lib/components/VSwitch */ "./node_modules/vuetify/lib/components/VSwitch/index.js");
/* harmony import */ var vuetify_lib_components_VTooltip__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! vuetify/lib/components/VTooltip */ "./node_modules/vuetify/lib/components/VTooltip/index.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _SelectionControls_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _SelectionControls_vue_vue_type_template_id_6f182eac___WEBPACK_IMPORTED_MODULE_0__["render"],
  _SelectionControls_vue_vue_type_template_id_6f182eac___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* vuetify-loader */












_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3___default()(component, {VCard: vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_4__["VCard"],VCardText: vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_4__["VCardText"],VCheckbox: vuetify_lib_components_VCheckbox__WEBPACK_IMPORTED_MODULE_5__["VCheckbox"],VCol: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_6__["VCol"],VContainer: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_6__["VContainer"],VProgressCircular: vuetify_lib_components_VProgressCircular__WEBPACK_IMPORTED_MODULE_7__["VProgressCircular"],VRadio: vuetify_lib_components_VRadioGroup__WEBPACK_IMPORTED_MODULE_8__["VRadio"],VRadioGroup: vuetify_lib_components_VRadioGroup__WEBPACK_IMPORTED_MODULE_8__["VRadioGroup"],VRow: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_6__["VRow"],VSwitch: vuetify_lib_components_VSwitch__WEBPACK_IMPORTED_MODULE_9__["VSwitch"],VTooltip: vuetify_lib_components_VTooltip__WEBPACK_IMPORTED_MODULE_10__["VTooltip"]})


/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/view/pages/vuetify/forms/SelectionControls.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=script&lang=js&":
/*!**********************************************************************************************!*\
  !*** ./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=script&lang=js& ***!
  \**********************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SelectionControls_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./SelectionControls.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SelectionControls_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=template&id=6f182eac&":
/*!****************************************************************************************************!*\
  !*** ./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=template&id=6f182eac& ***!
  \****************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SelectionControls_vue_vue_type_template_id_6f182eac___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../../node_modules/vue-loader/lib??vue-loader-options!./SelectionControls.vue?vue&type=template&id=6f182eac& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/forms/SelectionControls.vue?vue&type=template&id=6f182eac&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SelectionControls_vue_vue_type_template_id_6f182eac___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_SelectionControls_vue_vue_type_template_id_6f182eac___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
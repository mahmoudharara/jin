(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[241],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/Tabs.vue?vue&type=script&lang=js&":
/*!******************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/vuetify/Tabs.vue?vue&type=script&lang=js& ***!
  \******************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _view_content_CodePreview_vue__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @/view/content/CodePreview.vue */ "./resources/js/view/content/CodePreview.vue");
/* harmony import */ var _core_services_store_breadcrumbs_module__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! @/core/services/store/breadcrumbs.module */ "./resources/js/core/services/store/breadcrumbs.module.js");
function _toConsumableArray(arr) { return _arrayWithoutHoles(arr) || _iterableToArray(arr) || _unsupportedIterableToArray(arr) || _nonIterableSpread(); }

function _nonIterableSpread() { throw new TypeError("Invalid attempt to spread non-iterable instance.\nIn order to be iterable, non-array objects must have a [Symbol.iterator]() method."); }

function _unsupportedIterableToArray(o, minLen) { if (!o) return; if (typeof o === "string") return _arrayLikeToArray(o, minLen); var n = Object.prototype.toString.call(o).slice(8, -1); if (n === "Object" && o.constructor) n = o.constructor.name; if (n === "Map" || n === "Set") return Array.from(o); if (n === "Arguments" || /^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(n)) return _arrayLikeToArray(o, minLen); }

function _iterableToArray(iter) { if (typeof Symbol !== "undefined" && Symbol.iterator in Object(iter)) return Array.from(iter); }

function _arrayWithoutHoles(arr) { if (Array.isArray(arr)) return _arrayLikeToArray(arr); }

function _arrayLikeToArray(arr, len) { if (len == null || len > arr.length) len = arr.length; for (var i = 0, arr2 = new Array(len); i < len; i++) { arr2[i] = arr[i]; } return arr2; }

//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
//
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
        html: "<v-card>\n  <v-toolbar flat color=\"primary\" dark>\n    <v-toolbar-title>User Profile</v-toolbar-title>\n  </v-toolbar>\n  <v-tabs vertical>\n    <v-tab>\n      <v-icon left>mdi-account</v-icon>\n      Option 1\n    </v-tab>\n    <v-tab>\n      <v-icon left>mdi-lock</v-icon>\n      Option 2\n    </v-tab>\n    <v-tab>\n      <v-icon left>mdi-access-point</v-icon>\n      Option 3\n    </v-tab>\n\n    <v-tab-item>\n      <v-card flat>\n        <v-card-text>\n          <p>\n            Sed aliquam ultrices mauris. Donec posuere vulputate arcu. Morbi ac felis. Etiam feugiat lorem non metus. Sed a libero.\n          </p>\n\n          <p>\n            Nam ipsum risus, rutrum vitae, vestibulum eu, molestie vel, lacus. Aenean tellus metus, bibendum sed, posuere ac, mattis non, nunc. Aliquam lobortis. Aliquam lobortis. Suspendisse non nisl sit amet velit hendrerit rutrum.\n          </p>\n\n          <p class=\"mb-0\">\n            Phasellus dolor. Fusce neque. Fusce fermentum odio nec arcu. Pellentesque libero tortor, tincidunt et, tincidunt eget, semper nec, quam. Phasellus blandit leo ut odio.\n          </p>\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n    <v-tab-item>\n      <v-card flat>\n        <v-card-text>\n          <p>\n            Morbi nec metus. Suspendisse faucibus, nunc et pellentesque egestas, lacus ante convallis tellus, vitae iaculis lacus elit id tortor. Sed mollis, eros et ultrices tempus, mauris ipsum aliquam libero, non adipiscing dolor urna a orci. Curabitur ligula sapien, tincidunt non, euismod vitae, posuere imperdiet, leo. Nunc sed turpis.\n          </p>\n\n          <p>\n            Suspendisse feugiat. Suspendisse faucibus, nunc et pellentesque egestas, lacus ante convallis tellus, vitae iaculis lacus elit id tortor. Proin viverra, ligula sit amet ultrices semper, ligula arcu tristique sapien, a accumsan nisi mauris ac eros. In hac habitasse platea dictumst. Fusce ac felis sit amet ligula pharetra condimentum.\n          </p>\n\n          <p>\n            Sed consequat, leo eget bibendum sodales, augue velit cursus nunc, quis gravida magna mi a libero. Nam commodo suscipit quam. In consectetuer turpis ut velit. Sed cursus turpis vitae tortor. Aliquam eu nunc.\n          </p>\n\n          <p>\n            Etiam ut purus mattis mauris sodales aliquam. Ut varius tincidunt libero. Aenean viverra rhoncus pede. Duis leo. Fusce fermentum odio nec arcu.\n          </p>\n\n          <p class=\"mb-0\">\n            Donec venenatis vulputate lorem. Aenean viverra rhoncus pede. In dui magna, posuere eget, vestibulum et, tempor auctor, justo. Fusce commodo aliquam arcu. Suspendisse enim turpis, dictum sed, iaculis a, condimentum nec, nisi.\n          </p>\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n    <v-tab-item>\n      <v-card flat>\n        <v-card-text>\n          <p>\n            Fusce a quam. Phasellus nec sem in justo pellentesque facilisis. Nam eget dui. Proin viverra, ligula sit amet ultrices semper, ligula arcu tristique sapien, a accumsan nisi mauris ac eros. In dui magna, posuere eget, vestibulum et, tempor auctor, justo.\n          </p>\n\n          <p class=\"mb-0\">\n            Cras sagittis. Phasellus nec sem in justo pellentesque facilisis. Proin sapien ipsum, porta a, auctor quis, euismod ut, mi. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nam at tortor in tellus interdum sagittis.\n          </p>\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n  </v-tabs>\n</v-card>"
      },
      code2: {
        html: "<v-card>\n  <v-tabs\n    v-model=\"tab\"\n    background-color=\"deep-purple accent-4\"\n    centered\n    dark\n    icons-and-text\n  >\n    <v-tabs-slider></v-tabs-slider>\n\n    <v-tab href=\"#tab-1\">\n      Recents\n      <v-icon>mdi-phone</v-icon>\n    </v-tab>\n\n    <v-tab href=\"#tab-2\">\n      Favorites\n      <v-icon>mdi-heart</v-icon>\n    </v-tab>\n\n    <v-tab href=\"#tab-3\">\n      Nearby\n      <v-icon>mdi-account-box</v-icon>\n    </v-tab>\n  </v-tabs>\n\n  <v-tabs-items v-model=\"tab\">\n    <v-tab-item\n      v-for=\"i in 3\"\n      :key=\"i\"\n      :value=\"'tab-' + i\"\n    >\n      <v-card flat>\n        <v-card-text>{{ text }}</v-card-text>\n      </v-card>\n    </v-tab-item>\n  </v-tabs-items>\n</v-card>",
        js: "export default {\n    data () {\n      return {\n        tab: null,\n        text: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',\n      }\n    },\n  }",
        tab: null,
        text: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      },
      code3: {
        html: "<v-card>\n  <v-tabs\n    background-color=\"white\"\n    color=\"deep-purple accent-4\"\n    right\n  >\n    <v-tab>Landscape</v-tab>\n    <v-tab>City</v-tab>\n    <v-tab>Abstract</v-tab>\n\n    <v-tab-item\n      v-for=\"n in 3\"\n      :key=\"n\"\n    >\n      <v-container fluid>\n        <v-row>\n          <v-col\n            v-for=\"i in 6\"\n            :key=\"i\"\n            cols=\"12\"\n            md=\"4\"\n          >\n            <v-img\n              :src=\"`https://picsum.photos/500/300?image=${i * n * 5 + 10}`\"\n              :lazy-src=\"`https://picsum.photos/10/6?image=${i * n * 5 + 10}`\"\n              aspect-ratio=\"1\"\n            ></v-img>\n          </v-col>\n        </v-row>\n      </v-container>\n    </v-tab-item>\n  </v-tabs>\n</v-card>"
      },
      code4: {
        html: "<v-card>\n  <v-toolbar\n    color=\"cyan\"\n    dark\n    flat\n  >\n    <v-app-bar-nav-icon></v-app-bar-nav-icon>\n\n    <v-toolbar-title>Page title</v-toolbar-title>\n\n    <v-spacer></v-spacer>\n\n    <v-btn icon>\n      <v-icon>mdi-magnify</v-icon>\n    </v-btn>\n\n    <v-btn icon>\n      <v-icon>mdi-dots-vertical</v-icon>\n    </v-btn>\n\n    <template v-slot:extension>\n      <v-tabs\n        v-model=\"model\"\n        centered\n        slider-color=\"yellow\"\n      >\n        <v-tab\n          v-for=\"i in 3\"\n          :key=\"i\"\n          :href=\"`#tab-${i}`\"\n        >\n          Item {{ i }}\n        </v-tab>\n      </v-tabs>\n    </template>\n  </v-toolbar>\n\n  <v-tabs-items v-model=\"model\">\n    <v-tab-item\n      v-for=\"i in 3\"\n      :key=\"i\"\n      :value=\"`tab-${i}`\"\n    >\n      <v-card flat>\n        <v-card-text v-text=\"text\"></v-card-text>\n      </v-card>\n    </v-tab-item>\n  </v-tabs-items>\n</v-card>",
        js: "export default {\n  data () {\n    return {\n      model: 'tab-2',\n      text: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',\n    }\n  },\n}",
        model: "tab-2",
        text: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      },
      code5: {
        html: "<v-card>\n  <v-toolbar\n    color=\"purple\"\n    dark\n    flat\n    prominent\n  >\n    <v-text-field\n      append-icon=\"mic\"\n      class=\"mx-4\"\n      flat\n      hide-details\n      label=\"Search\"\n      prepend-inner-icon=\"search\"\n      solo-inverted\n    ></v-text-field>\n\n    <template v-slot:extension>\n      <v-tabs\n        v-model=\"tabs\"\n        centered\n      >\n        <v-tab\n          v-for=\"n in 3\"\n          :key=\"n\"\n        >\n          Item {{ n }}\n        </v-tab>\n      </v-tabs>\n    </template>\n  </v-toolbar>\n\n  <v-tabs-items v-model=\"tabs\">\n    <v-tab-item>\n      <v-card flat>\n        <v-card-text>\n          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n    <v-tab-item>\n      <v-card flat>\n        <v-card-title class=\"headline\">An awesome title</v-card-title>\n        <v-card-text>\n          <p>\n            Duis lobortis massa imperdiet quam. Donec vitae orci sed dolor rutrum auctor. Vestibulum facilisis, purus nec pulvinar iaculis, ligula mi congue nunc, vitae euismod ligula urna in dolor. Praesent congue erat at massa.\n          </p>\n\n          <p>\n            Aenean posuere, tortor sed cursus feugiat, nunc augue blandit nunc, eu sollicitudin urna dolor sagittis lacus. Pellentesque egestas, neque sit amet convallis pulvinar, justo nulla eleifend augue, ac auctor orci leo non est. Etiam sit amet orci eget eros faucibus tincidunt. Donec sodales sagittis magna.\n          </p>\n\n          <p class=\"mb-0\">\n            Ut leo. Suspendisse potenti. Duis vel nibh at velit scelerisque suscipit. Fusce pharetra convallis urna.\n          </p>\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n    <v-tab-item>\n      <v-card flat>\n        <v-card-title class=\"headline\">An even better title</v-card-title>\n        <v-card-text>\n          <p>\n            Maecenas ullamcorper, dui et placerat feugiat, eros pede varius nisi, condimentum viverra felis nunc et lorem. Sed hendrerit. Maecenas malesuada. Vestibulum ullamcorper mauris at ligula. Proin faucibus arcu quis ante.\n          </p>\n\n          <p class=\"mb-0\">\n            Etiam vitae tortor. Curabitur ullamcorper ultricies nisi. Sed magna purus, fermentum eu, tincidunt eu, varius ut, felis. Aliquam lobortis. Suspendisse potenti.\n          </p>\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n  </v-tabs-items>\n</v-card>",
        js: "export default {\n  data () {\n    return {\n      tabs: null,\n      text: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',\n    }\n  },\n}",
        tabs: null,
        text: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
      },
      code6: {
        html: "<v-card>\n  <v-toolbar\n    color=\"deep-purple accent-4\"\n    dark\n    flat\n  >\n    <v-app-bar-nav-icon></v-app-bar-nav-icon>\n\n    <v-toolbar-title>Page title</v-toolbar-title>\n\n    <v-spacer></v-spacer>\n\n    <v-btn icon>\n      <v-icon>mdi-magnify</v-icon>\n    </v-btn>\n\n    <v-btn icon>\n      <v-icon>mdi-dots-vertical</v-icon>\n    </v-btn>\n\n    <template v-slot:extension>\n      <v-tabs\n        v-model=\"currentItem\"\n        fixed-tabs\n        slider-color=\"white\"\n      >\n        <v-tab\n          v-for=\"item in items\"\n          :key=\"item\"\n          :href=\"'#tab-' + item\"\n        >\n          {{ item }}\n        </v-tab>\n\n        <v-menu\n          v-if=\"more.length\"\n          bottom\n          left\n        >\n          <template v-slot:activator=\"{ on }\">\n            <v-btn\n              text\n              class=\"align-self-center mr-4\"\n              v-on=\"on\"\n            >\n              more\n              <v-icon right>mdi-menu-down</v-icon>\n            </v-btn>\n          </template>\n\n          <v-list class=\"grey lighten-3\">\n            <v-list-item\n              v-for=\"item in more\"\n              :key=\"item\"\n              @click=\"addItem(item)\"\n            >\n              {{ item }}\n            </v-list-item>\n          </v-list>\n        </v-menu>\n      </v-tabs>\n    </template>\n  </v-toolbar>\n\n  <v-tabs-items v-model=\"currentItem\">\n    <v-tab-item\n      v-for=\"item in items.concat(more)\"\n      :key=\"item\"\n      :value=\"'tab-' + item\"\n    >\n      <v-card flat>\n        <v-card-text>\n          <h2>{{ item }}</h2>\n          {{ text }}\n        </v-card-text>\n      </v-card>\n    </v-tab-item>\n  </v-tabs-items>\n</v-card>",
        js: "export default {\n  data: () => ({\n    currentItem: 'tab-Web',\n    items: [\n      'Web', 'Shopping', 'Videos', 'Images',\n    ],\n    more: [\n      'News', 'Maps', 'Books', 'Flights', 'Apps',\n    ],\n    text: 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',\n  }),\n\n  methods: {\n    addItem (item) {\n      const removed = this.items.splice(0, 1)\n      this.items.push(\n        ...this.more.splice(this.more.indexOf(item), 1)\n      )\n      this.more.push(...removed)\n      this.$nextTick(() => { this.currentItem = 'tab-' + item })\n    },\n  },\n}"
      },
      currentItem: "tab-Web",
      items: ["Web", "Shopping", "Videos", "Images"],
      more: ["News", "Maps", "Books", "Flights", "Apps"],
      text: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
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
      title: "Tabs"
    }]);
  },
  methods: {
    addItem: function addItem(item) {
      var _this$items,
          _this$more,
          _this = this;

      var removed = this.items.splice(0, 1);

      (_this$items = this.items).push.apply(_this$items, _toConsumableArray(this.more.splice(this.more.indexOf(item), 1)));

      (_this$more = this.more).push.apply(_this$more, _toConsumableArray(removed));

      this.$nextTick(function () {
        _this.currentItem = "tab-" + item;
      });
    }
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/Tabs.vue?vue&type=template&id=965cd6f4&":
/*!**********************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/vuetify/Tabs.vue?vue&type=template&id=965cd6f4& ***!
  \**********************************************************************************************************************************************************************************************************************************************************************/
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
            _c("b", [_vm._v("Tabs")]),
            _vm._v(" The "),
            _c("code", [_vm._v("v-tabs")]),
            _vm._v(
              " component is used for hiding content\n      behind a selectable item. This can also be used as a pseudo-navigation\n      for a page, where the tabs are links and the tab-items are the content.\n      "
            ),
            _c(
              "a",
              {
                staticClass: "font-weight-bold",
                attrs: {
                  href: "https://vuetifyjs.com/en/components/tabs",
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
              attrs: { title: "Vertical Tabs" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v(
                          "\n            Tabs can be toggled to stack its "
                        ),
                        _c("code", [_vm._v("v-tab")]),
                        _vm._v(
                          " components\n            vertically.\n          "
                        )
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        [
                          _c(
                            "v-toolbar",
                            { attrs: { flat: "", color: "primary", dark: "" } },
                            [_c("v-toolbar-title", [_vm._v("User Profile")])],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-tabs",
                            { attrs: { vertical: "" } },
                            [
                              _c(
                                "v-tab",
                                [
                                  _c("v-icon", { attrs: { left: "" } }, [
                                    _vm._v("mdi-account")
                                  ]),
                                  _vm._v(
                                    "\n                Option 1\n              "
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab",
                                [
                                  _c("v-icon", { attrs: { left: "" } }, [
                                    _vm._v("mdi-lock")
                                  ]),
                                  _vm._v(
                                    "\n                Option 2\n              "
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab",
                                [
                                  _c("v-icon", { attrs: { left: "" } }, [
                                    _vm._v("mdi-access-point")
                                  ]),
                                  _vm._v(
                                    "\n                Option 3\n              "
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab-item",
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", [
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Sed aliquam ultrices mauris. Donec posuere vulputate\n                      arcu. Morbi ac felis. Etiam feugiat lorem non metus. Sed\n                      a libero.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Nam ipsum risus, rutrum vitae, vestibulum eu, molestie\n                      vel, lacus. Aenean tellus metus, bibendum sed, posuere\n                      ac, mattis non, nunc. Aliquam lobortis. Aliquam\n                      lobortis. Suspendisse non nisl sit amet velit hendrerit\n                      rutrum.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", { staticClass: "mb-0" }, [
                                          _vm._v(
                                            "\n                      Phasellus dolor. Fusce neque. Fusce fermentum odio nec\n                      arcu. Pellentesque libero tortor, tincidunt et,\n                      tincidunt eget, semper nec, quam. Phasellus blandit leo\n                      ut odio.\n                    "
                                          )
                                        ])
                                      ])
                                    ],
                                    1
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab-item",
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", [
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Morbi nec metus. Suspendisse faucibus, nunc et\n                      pellentesque egestas, lacus ante convallis tellus, vitae\n                      iaculis lacus elit id tortor. Sed mollis, eros et\n                      ultrices tempus, mauris ipsum aliquam libero, non\n                      adipiscing dolor urna a orci. Curabitur ligula sapien,\n                      tincidunt non, euismod vitae, posuere imperdiet, leo.\n                      Nunc sed turpis.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Suspendisse feugiat. Suspendisse faucibus, nunc et\n                      pellentesque egestas, lacus ante convallis tellus, vitae\n                      iaculis lacus elit id tortor. Proin viverra, ligula sit\n                      amet ultrices semper, ligula arcu tristique sapien, a\n                      accumsan nisi mauris ac eros. In hac habitasse platea\n                      dictumst. Fusce ac felis sit amet ligula pharetra\n                      condimentum.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Sed consequat, leo eget bibendum sodales, augue velit\n                      cursus nunc, quis gravida magna mi a libero. Nam commodo\n                      suscipit quam. In consectetuer turpis ut velit. Sed\n                      cursus turpis vitae tortor. Aliquam eu nunc.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Etiam ut purus mattis mauris sodales aliquam. Ut varius\n                      tincidunt libero. Aenean viverra rhoncus pede. Duis leo.\n                      Fusce fermentum odio nec arcu.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", { staticClass: "mb-0" }, [
                                          _vm._v(
                                            "\n                      Donec venenatis vulputate lorem. Aenean viverra rhoncus\n                      pede. In dui magna, posuere eget, vestibulum et, tempor\n                      auctor, justo. Fusce commodo aliquam arcu. Suspendisse\n                      enim turpis, dictum sed, iaculis a, condimentum nec,\n                      nisi.\n                    "
                                          )
                                        ])
                                      ])
                                    ],
                                    1
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab-item",
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", [
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Fusce a quam. Phasellus nec sem in justo pellentesque\n                      facilisis. Nam eget dui. Proin viverra, ligula sit amet\n                      ultrices semper, ligula arcu tristique sapien, a\n                      accumsan nisi mauris ac eros. In dui magna, posuere\n                      eget, vestibulum et, tempor auctor, justo.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", { staticClass: "mb-0" }, [
                                          _vm._v(
                                            "\n                      Cras sagittis. Phasellus nec sem in justo pellentesque\n                      facilisis. Proin sapien ipsum, porta a, auctor quis,\n                      euismod ut, mi. Donec quam felis, ultricies nec,\n                      pellentesque eu, pretium quis, sem. Nam at tortor in\n                      tellus interdum sagittis.\n                    "
                                          )
                                        ])
                                      ])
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
                        "\n          " + _vm._s(_vm.code1.html) + "\n        "
                      )
                    ]
                  },
                  proxy: true
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "Right aligned tabs" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v("The "),
                        _c("strong", [_vm._v("right")]),
                        _vm._v(" prop aligns the tabs to the right.")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        [
                          _c(
                            "v-tabs",
                            {
                              attrs: {
                                "background-color": "white",
                                color: "deep-purple accent-4",
                                right: ""
                              }
                            },
                            [
                              _c("v-tab", [_vm._v("Landscape")]),
                              _vm._v(" "),
                              _c("v-tab", [_vm._v("City")]),
                              _vm._v(" "),
                              _c("v-tab", [_vm._v("Abstract")]),
                              _vm._v(" "),
                              _vm._l(3, function(n) {
                                return _c(
                                  "v-tab-item",
                                  { key: n },
                                  [
                                    _c(
                                      "v-container",
                                      { attrs: { fluid: "" } },
                                      [
                                        _c(
                                          "v-row",
                                          _vm._l(6, function(i) {
                                            return _c(
                                              "v-col",
                                              {
                                                key: i,
                                                attrs: { cols: "12", md: "4" }
                                              },
                                              [
                                                _c("v-img", {
                                                  attrs: {
                                                    src:
                                                      "https://picsum.photos/500/300?image=" +
                                                      (i * n * 5 + 10),
                                                    "lazy-src":
                                                      "https://picsum.photos/10/6?image=" +
                                                      (i * n * 5 + 10),
                                                    "aspect-ratio": "1"
                                                  }
                                                })
                                              ],
                                              1
                                            )
                                          }),
                                          1
                                        )
                                      ],
                                      1
                                    )
                                  ],
                                  1
                                )
                              })
                            ],
                            2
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
                }
              ])
            }),
            _vm._v(" "),
            _c("KTCodePreview", {
              attrs: { title: "With menu" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v(
                          "\n            You can use a menu to hold additional tabs, swapping them out on\n            the fly.\n          "
                        )
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        [
                          _c(
                            "v-toolbar",
                            {
                              attrs: {
                                color: "deep-purple accent-4",
                                dark: "",
                                flat: ""
                              },
                              scopedSlots: _vm._u([
                                {
                                  key: "extension",
                                  fn: function() {
                                    return [
                                      _c(
                                        "v-tabs",
                                        {
                                          attrs: {
                                            "fixed-tabs": "",
                                            "slider-color": "white"
                                          },
                                          model: {
                                            value: _vm.currentItem,
                                            callback: function($$v) {
                                              _vm.currentItem = $$v
                                            },
                                            expression: "currentItem"
                                          }
                                        },
                                        [
                                          _vm._l(_vm.items, function(item) {
                                            return _c(
                                              "v-tab",
                                              {
                                                key: item,
                                                attrs: { href: "#tab-" + item }
                                              },
                                              [
                                                _vm._v(
                                                  "\n                    " +
                                                    _vm._s(item) +
                                                    "\n                  "
                                                )
                                              ]
                                            )
                                          }),
                                          _vm._v(" "),
                                          _vm.more.length
                                            ? _c(
                                                "v-menu",
                                                {
                                                  attrs: {
                                                    bottom: "",
                                                    left: ""
                                                  },
                                                  scopedSlots: _vm._u(
                                                    [
                                                      {
                                                        key: "activator",
                                                        fn: function(ref) {
                                                          var on = ref.on
                                                          return [
                                                            _c(
                                                              "v-btn",
                                                              _vm._g(
                                                                {
                                                                  staticClass:
                                                                    "align-self-center mr-4",
                                                                  attrs: {
                                                                    text: ""
                                                                  }
                                                                },
                                                                on
                                                              ),
                                                              [
                                                                _vm._v(
                                                                  "\n                        more\n                        "
                                                                ),
                                                                _c(
                                                                  "v-icon",
                                                                  {
                                                                    attrs: {
                                                                      right: ""
                                                                    }
                                                                  },
                                                                  [
                                                                    _vm._v(
                                                                      "mdi-menu-down"
                                                                    )
                                                                  ]
                                                                )
                                                              ],
                                                              1
                                                            )
                                                          ]
                                                        }
                                                      }
                                                    ],
                                                    null,
                                                    false,
                                                    2908075644
                                                  )
                                                },
                                                [
                                                  _vm._v(" "),
                                                  _c(
                                                    "v-list",
                                                    {
                                                      staticClass:
                                                        "grey lighten-3"
                                                    },
                                                    _vm._l(_vm.more, function(
                                                      item
                                                    ) {
                                                      return _c(
                                                        "v-list-item",
                                                        {
                                                          key: item,
                                                          on: {
                                                            click: function(
                                                              $event
                                                            ) {
                                                              return _vm.addItem(
                                                                item
                                                              )
                                                            }
                                                          }
                                                        },
                                                        [
                                                          _vm._v(
                                                            "\n                        " +
                                                              _vm._s(item) +
                                                              "\n                      "
                                                          )
                                                        ]
                                                      )
                                                    }),
                                                    1
                                                  )
                                                ],
                                                1
                                              )
                                            : _vm._e()
                                        ],
                                        2
                                      )
                                    ]
                                  },
                                  proxy: true
                                }
                              ])
                            },
                            [
                              _c("v-app-bar-nav-icon"),
                              _vm._v(" "),
                              _c("v-toolbar-title", [_vm._v("Page title")]),
                              _vm._v(" "),
                              _c("v-spacer"),
                              _vm._v(" "),
                              _c(
                                "v-btn",
                                { attrs: { icon: "" } },
                                [_c("v-icon", [_vm._v("mdi-magnify")])],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-btn",
                                { attrs: { icon: "" } },
                                [_c("v-icon", [_vm._v("mdi-dots-vertical")])],
                                1
                              )
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-tabs-items",
                            {
                              model: {
                                value: _vm.currentItem,
                                callback: function($$v) {
                                  _vm.currentItem = $$v
                                },
                                expression: "currentItem"
                              }
                            },
                            _vm._l(_vm.items.concat(_vm.more), function(item) {
                              return _c(
                                "v-tab-item",
                                { key: item, attrs: { value: "tab-" + item } },
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", [
                                        _c("h2", [_vm._v(_vm._s(item))]),
                                        _vm._v(
                                          "\n                    " +
                                            _vm._s(_vm.text) +
                                            "\n                  "
                                        )
                                      ])
                                    ],
                                    1
                                  )
                                ],
                                1
                              )
                            }),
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
                },
                {
                  key: "js",
                  fn: function() {
                    return [
                      _vm._v(
                        "\n          " + _vm._s(_vm.code6.js) + "\n        "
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
              attrs: { title: "Icons and text" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _c("code", [_vm._v("v-tab")]),
                        _vm._v(
                          "'s can contain icons as well as text. This\n            increases the "
                        ),
                        _c("code", [_vm._v("v-tabs")]),
                        _vm._v(" height to 72px.\n          ")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        [
                          _c(
                            "v-tabs",
                            {
                              attrs: {
                                "background-color": "deep-purple accent-4",
                                centered: "",
                                dark: "",
                                "icons-and-text": ""
                              },
                              model: {
                                value: _vm.code2.tab,
                                callback: function($$v) {
                                  _vm.$set(_vm.code2, "tab", $$v)
                                },
                                expression: "code2.tab"
                              }
                            },
                            [
                              _c("v-tabs-slider"),
                              _vm._v(" "),
                              _c(
                                "v-tab",
                                { attrs: { href: "#tab-1" } },
                                [
                                  _vm._v(
                                    "\n                Recents\n                "
                                  ),
                                  _c("v-icon", [_vm._v("mdi-phone")])
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab",
                                { attrs: { href: "#tab-2" } },
                                [
                                  _vm._v(
                                    "\n                Favorites\n                "
                                  ),
                                  _c("v-icon", [_vm._v("mdi-heart")])
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab",
                                { attrs: { href: "#tab-3" } },
                                [
                                  _vm._v(
                                    "\n                Nearby\n                "
                                  ),
                                  _c("v-icon", [_vm._v("mdi-account-box")])
                                ],
                                1
                              )
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-tabs-items",
                            {
                              model: {
                                value: _vm.code2.tab,
                                callback: function($$v) {
                                  _vm.$set(_vm.code2, "tab", $$v)
                                },
                                expression: "code2.tab"
                              }
                            },
                            _vm._l(3, function(i) {
                              return _c(
                                "v-tab-item",
                                { key: i, attrs: { value: "tab-" + i } },
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", [
                                        _vm._v(_vm._s(_vm.code2.text))
                                      ])
                                    ],
                                    1
                                  )
                                ],
                                1
                              )
                            }),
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
              attrs: { title: "Content" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v("\n            It is common to put "),
                        _c("code", [_vm._v("v-tabs")]),
                        _vm._v(" inside the\n            "),
                        _c("strong", [_vm._v("extension")]),
                        _vm._v(" slot of "),
                        _c("code", [_vm._v("v-toolbar")]),
                        _vm._v(". Using\n            "),
                        _c("code", [_vm._v("v-toolbar")]),
                        _vm._v("'s "),
                        _c("strong", [_vm._v("tabs")]),
                        _vm._v(
                          " prop auto adjusts\n            its height to 48px to match "
                        ),
                        _c("code", [_vm._v("v-tabs")]),
                        _vm._v(".\n          ")
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        [
                          _c(
                            "v-toolbar",
                            {
                              attrs: { color: "cyan", dark: "", flat: "" },
                              scopedSlots: _vm._u([
                                {
                                  key: "extension",
                                  fn: function() {
                                    return [
                                      _c(
                                        "v-tabs",
                                        {
                                          attrs: {
                                            centered: "",
                                            "slider-color": "yellow"
                                          },
                                          model: {
                                            value: _vm.code4.model,
                                            callback: function($$v) {
                                              _vm.$set(_vm.code4, "model", $$v)
                                            },
                                            expression: "code4.model"
                                          }
                                        },
                                        _vm._l(3, function(i) {
                                          return _c(
                                            "v-tab",
                                            {
                                              key: i,
                                              attrs: { href: "#tab-" + i }
                                            },
                                            [
                                              _vm._v(
                                                "\n                    Item " +
                                                  _vm._s(i) +
                                                  "\n                  "
                                              )
                                            ]
                                          )
                                        }),
                                        1
                                      )
                                    ]
                                  },
                                  proxy: true
                                }
                              ])
                            },
                            [
                              _c("v-app-bar-nav-icon"),
                              _vm._v(" "),
                              _c("v-toolbar-title", [_vm._v("Page title")]),
                              _vm._v(" "),
                              _c("v-spacer"),
                              _vm._v(" "),
                              _c(
                                "v-btn",
                                { attrs: { icon: "" } },
                                [_c("v-icon", [_vm._v("mdi-magnify")])],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-btn",
                                { attrs: { icon: "" } },
                                [_c("v-icon", [_vm._v("mdi-dots-vertical")])],
                                1
                              )
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-tabs-items",
                            {
                              model: {
                                value: _vm.code4.model,
                                callback: function($$v) {
                                  _vm.$set(_vm.code4, "model", $$v)
                                },
                                expression: "code4.model"
                              }
                            },
                            _vm._l(3, function(i) {
                              return _c(
                                "v-tab-item",
                                { key: i, attrs: { value: "tab-" + i } },
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", {
                                        domProps: {
                                          textContent: _vm._s(_vm.code4.text)
                                        }
                                      })
                                    ],
                                    1
                                  )
                                ],
                                1
                              )
                            }),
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
              attrs: { title: "With search" },
              scopedSlots: _vm._u([
                {
                  key: "preview",
                  fn: function() {
                    return [
                      _c("p", [
                        _vm._v("\n            When changing your "),
                        _c("code", [_vm._v("v-tab-item")]),
                        _vm._v(
                          ", the content area will\n            smoothly scale to the new size.\n          "
                        )
                      ]),
                      _vm._v(" "),
                      _c(
                        "v-card",
                        [
                          _c(
                            "v-toolbar",
                            {
                              attrs: {
                                color: "purple",
                                dark: "",
                                flat: "",
                                prominent: ""
                              },
                              scopedSlots: _vm._u([
                                {
                                  key: "extension",
                                  fn: function() {
                                    return [
                                      _c(
                                        "v-tabs",
                                        {
                                          attrs: { centered: "" },
                                          model: {
                                            value: _vm.code4.tabs,
                                            callback: function($$v) {
                                              _vm.$set(_vm.code4, "tabs", $$v)
                                            },
                                            expression: "code4.tabs"
                                          }
                                        },
                                        _vm._l(3, function(n) {
                                          return _c("v-tab", { key: n }, [
                                            _vm._v(" Item " + _vm._s(n) + " ")
                                          ])
                                        }),
                                        1
                                      )
                                    ]
                                  },
                                  proxy: true
                                }
                              ])
                            },
                            [
                              _c("v-text-field", {
                                staticClass: "mx-4",
                                attrs: {
                                  "append-icon": "mic",
                                  flat: "",
                                  "hide-details": "",
                                  label: "Search",
                                  "prepend-inner-icon": "search",
                                  "solo-inverted": ""
                                }
                              })
                            ],
                            1
                          ),
                          _vm._v(" "),
                          _c(
                            "v-tabs-items",
                            {
                              model: {
                                value: _vm.code4.tabs,
                                callback: function($$v) {
                                  _vm.$set(_vm.code4, "tabs", $$v)
                                },
                                expression: "code4.tabs"
                              }
                            },
                            [
                              _c(
                                "v-tab-item",
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c("v-card-text", [
                                        _vm._v(
                                          "\n                    Lorem ipsum dolor sit amet, consectetur adipiscing elit,\n                    sed do eiusmod tempor incididunt ut labore et dolore magna\n                    aliqua. Ut enim ad minim veniam, quis nostrud exercitation\n                    ullamco laboris nisi ut aliquip ex ea commodo consequat.\n                  "
                                        )
                                      ])
                                    ],
                                    1
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab-item",
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c(
                                        "v-card-title",
                                        { staticClass: "headline" },
                                        [_vm._v("An awesome title")]
                                      ),
                                      _vm._v(" "),
                                      _c("v-card-text", [
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Duis lobortis massa imperdiet quam. Donec vitae orci sed\n                      dolor rutrum auctor. Vestibulum facilisis, purus nec\n                      pulvinar iaculis, ligula mi congue nunc, vitae euismod\n                      ligula urna in dolor. Praesent congue erat at massa.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Aenean posuere, tortor sed cursus feugiat, nunc augue\n                      blandit nunc, eu sollicitudin urna dolor sagittis lacus.\n                      Pellentesque egestas, neque sit amet convallis pulvinar,\n                      justo nulla eleifend augue, ac auctor orci leo non est.\n                      Etiam sit amet orci eget eros faucibus tincidunt. Donec\n                      sodales sagittis magna.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", { staticClass: "mb-0" }, [
                                          _vm._v(
                                            "\n                      Ut leo. Suspendisse potenti. Duis vel nibh at velit\n                      scelerisque suscipit. Fusce pharetra convallis urna.\n                    "
                                          )
                                        ])
                                      ])
                                    ],
                                    1
                                  )
                                ],
                                1
                              ),
                              _vm._v(" "),
                              _c(
                                "v-tab-item",
                                [
                                  _c(
                                    "v-card",
                                    { attrs: { flat: "" } },
                                    [
                                      _c(
                                        "v-card-title",
                                        { staticClass: "headline" },
                                        [_vm._v("An even better title")]
                                      ),
                                      _vm._v(" "),
                                      _c("v-card-text", [
                                        _c("p", [
                                          _vm._v(
                                            "\n                      Maecenas ullamcorper, dui et placerat feugiat, eros pede\n                      varius nisi, condimentum viverra felis nunc et lorem.\n                      Sed hendrerit. Maecenas malesuada. Vestibulum\n                      ullamcorper mauris at ligula. Proin faucibus arcu quis\n                      ante.\n                    "
                                          )
                                        ]),
                                        _vm._v(" "),
                                        _c("p", { staticClass: "mb-0" }, [
                                          _vm._v(
                                            "\n                      Etiam vitae tortor. Curabitur ullamcorper ultricies\n                      nisi. Sed magna purus, fermentum eu, tincidunt eu,\n                      varius ut, felis. Aliquam lobortis. Suspendisse potenti.\n                    "
                                          )
                                        ])
                                      ])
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

/***/ "./node_modules/vuetify/lib/components/VTextField/index.js":
/*!*****************************************************************!*\
  !*** ./node_modules/vuetify/lib/components/VTextField/index.js ***!
  \*****************************************************************/
/*! exports provided: VTextField, default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _VTextField__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./VTextField */ "./node_modules/vuetify/lib/components/VTextField/VTextField.js");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "VTextField", function() { return _VTextField__WEBPACK_IMPORTED_MODULE_0__["default"]; });



/* harmony default export */ __webpack_exports__["default"] = (_VTextField__WEBPACK_IMPORTED_MODULE_0__["default"]);
//# sourceMappingURL=index.js.map

/***/ }),

/***/ "./node_modules/vuetify/lib/directives/touch/index.js":
/*!************************************************************!*\
  !*** ./node_modules/vuetify/lib/directives/touch/index.js ***!
  \************************************************************/
/*! exports provided: Touch, default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "Touch", function() { return Touch; });
/* harmony import */ var _util_helpers__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../util/helpers */ "./node_modules/vuetify/lib/util/helpers.js");


const handleGesture = wrapper => {
  const {
    touchstartX,
    touchendX,
    touchstartY,
    touchendY
  } = wrapper;
  const dirRatio = 0.5;
  const minDistance = 16;
  wrapper.offsetX = touchendX - touchstartX;
  wrapper.offsetY = touchendY - touchstartY;

  if (Math.abs(wrapper.offsetY) < dirRatio * Math.abs(wrapper.offsetX)) {
    wrapper.left && touchendX < touchstartX - minDistance && wrapper.left(wrapper);
    wrapper.right && touchendX > touchstartX + minDistance && wrapper.right(wrapper);
  }

  if (Math.abs(wrapper.offsetX) < dirRatio * Math.abs(wrapper.offsetY)) {
    wrapper.up && touchendY < touchstartY - minDistance && wrapper.up(wrapper);
    wrapper.down && touchendY > touchstartY + minDistance && wrapper.down(wrapper);
  }
};

function touchstart(event, wrapper) {
  const touch = event.changedTouches[0];
  wrapper.touchstartX = touch.clientX;
  wrapper.touchstartY = touch.clientY;
  wrapper.start && wrapper.start(Object.assign(event, wrapper));
}

function touchend(event, wrapper) {
  const touch = event.changedTouches[0];
  wrapper.touchendX = touch.clientX;
  wrapper.touchendY = touch.clientY;
  wrapper.end && wrapper.end(Object.assign(event, wrapper));
  handleGesture(wrapper);
}

function touchmove(event, wrapper) {
  const touch = event.changedTouches[0];
  wrapper.touchmoveX = touch.clientX;
  wrapper.touchmoveY = touch.clientY;
  wrapper.move && wrapper.move(Object.assign(event, wrapper));
}

function createHandlers(value) {
  const wrapper = {
    touchstartX: 0,
    touchstartY: 0,
    touchendX: 0,
    touchendY: 0,
    touchmoveX: 0,
    touchmoveY: 0,
    offsetX: 0,
    offsetY: 0,
    left: value.left,
    right: value.right,
    up: value.up,
    down: value.down,
    start: value.start,
    move: value.move,
    end: value.end
  };
  return {
    touchstart: e => touchstart(e, wrapper),
    touchend: e => touchend(e, wrapper),
    touchmove: e => touchmove(e, wrapper)
  };
}

function inserted(el, binding, vnode) {
  const value = binding.value;
  const target = value.parent ? el.parentElement : el;
  const options = value.options || {
    passive: true
  }; // Needed to pass unit tests

  if (!target) return;
  const handlers = createHandlers(binding.value);
  target._touchHandlers = Object(target._touchHandlers);
  target._touchHandlers[vnode.context._uid] = handlers;
  Object(_util_helpers__WEBPACK_IMPORTED_MODULE_0__["keys"])(handlers).forEach(eventName => {
    target.addEventListener(eventName, handlers[eventName], options);
  });
}

function unbind(el, binding, vnode) {
  const target = binding.value.parent ? el.parentElement : el;
  if (!target || !target._touchHandlers) return;
  const handlers = target._touchHandlers[vnode.context._uid];
  Object(_util_helpers__WEBPACK_IMPORTED_MODULE_0__["keys"])(handlers).forEach(eventName => {
    target.removeEventListener(eventName, handlers[eventName]);
  });
  delete target._touchHandlers[vnode.context._uid];
}

const Touch = {
  inserted,
  unbind
};
/* harmony default export */ __webpack_exports__["default"] = (Touch);
//# sourceMappingURL=index.js.map

/***/ }),

/***/ "./resources/js/view/pages/vuetify/Tabs.vue":
/*!**************************************************!*\
  !*** ./resources/js/view/pages/vuetify/Tabs.vue ***!
  \**************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Tabs_vue_vue_type_template_id_965cd6f4___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Tabs.vue?vue&type=template&id=965cd6f4& */ "./resources/js/view/pages/vuetify/Tabs.vue?vue&type=template&id=965cd6f4&");
/* harmony import */ var _Tabs_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Tabs.vue?vue&type=script&lang=js& */ "./resources/js/view/pages/vuetify/Tabs.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../../node_modules/vuetify-loader/lib/runtime/installComponents.js */ "./node_modules/vuetify-loader/lib/runtime/installComponents.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3___default = /*#__PURE__*/__webpack_require__.n(_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3__);
/* harmony import */ var vuetify_lib_components_VAppBar__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! vuetify/lib/components/VAppBar */ "./node_modules/vuetify/lib/components/VAppBar/index.js");
/* harmony import */ var vuetify_lib_components_VBtn__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! vuetify/lib/components/VBtn */ "./node_modules/vuetify/lib/components/VBtn/index.js");
/* harmony import */ var vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! vuetify/lib/components/VCard */ "./node_modules/vuetify/lib/components/VCard/index.js");
/* harmony import */ var vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! vuetify/lib/components/VGrid */ "./node_modules/vuetify/lib/components/VGrid/index.js");
/* harmony import */ var vuetify_lib_components_VIcon__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! vuetify/lib/components/VIcon */ "./node_modules/vuetify/lib/components/VIcon/index.js");
/* harmony import */ var vuetify_lib_components_VImg__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! vuetify/lib/components/VImg */ "./node_modules/vuetify/lib/components/VImg/index.js");
/* harmony import */ var vuetify_lib_components_VList__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! vuetify/lib/components/VList */ "./node_modules/vuetify/lib/components/VList/index.js");
/* harmony import */ var vuetify_lib_components_VMenu__WEBPACK_IMPORTED_MODULE_11__ = __webpack_require__(/*! vuetify/lib/components/VMenu */ "./node_modules/vuetify/lib/components/VMenu/index.js");
/* harmony import */ var vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_12__ = __webpack_require__(/*! vuetify/lib/components/VTabs */ "./node_modules/vuetify/lib/components/VTabs/index.js");
/* harmony import */ var vuetify_lib_components_VTextField__WEBPACK_IMPORTED_MODULE_13__ = __webpack_require__(/*! vuetify/lib/components/VTextField */ "./node_modules/vuetify/lib/components/VTextField/index.js");
/* harmony import */ var vuetify_lib_components_VToolbar__WEBPACK_IMPORTED_MODULE_14__ = __webpack_require__(/*! vuetify/lib/components/VToolbar */ "./node_modules/vuetify/lib/components/VToolbar/index.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Tabs_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Tabs_vue_vue_type_template_id_965cd6f4___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Tabs_vue_vue_type_template_id_965cd6f4___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* vuetify-loader */























_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_3___default()(component, {VAppBarNavIcon: vuetify_lib_components_VAppBar__WEBPACK_IMPORTED_MODULE_4__["VAppBarNavIcon"],VBtn: vuetify_lib_components_VBtn__WEBPACK_IMPORTED_MODULE_5__["VBtn"],VCard: vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_6__["VCard"],VCardText: vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_6__["VCardText"],VCardTitle: vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_6__["VCardTitle"],VCol: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_7__["VCol"],VContainer: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_7__["VContainer"],VIcon: vuetify_lib_components_VIcon__WEBPACK_IMPORTED_MODULE_8__["VIcon"],VImg: vuetify_lib_components_VImg__WEBPACK_IMPORTED_MODULE_9__["VImg"],VList: vuetify_lib_components_VList__WEBPACK_IMPORTED_MODULE_10__["VList"],VListItem: vuetify_lib_components_VList__WEBPACK_IMPORTED_MODULE_10__["VListItem"],VMenu: vuetify_lib_components_VMenu__WEBPACK_IMPORTED_MODULE_11__["VMenu"],VRow: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_7__["VRow"],VSpacer: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_7__["VSpacer"],VTab: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_12__["VTab"],VTabItem: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_12__["VTabItem"],VTabs: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_12__["VTabs"],VTabsItems: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_12__["VTabsItems"],VTabsSlider: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_12__["VTabsSlider"],VTextField: vuetify_lib_components_VTextField__WEBPACK_IMPORTED_MODULE_13__["VTextField"],VToolbar: vuetify_lib_components_VToolbar__WEBPACK_IMPORTED_MODULE_14__["VToolbar"],VToolbarTitle: vuetify_lib_components_VToolbar__WEBPACK_IMPORTED_MODULE_14__["VToolbarTitle"]})


/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/view/pages/vuetify/Tabs.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/view/pages/vuetify/Tabs.vue?vue&type=script&lang=js&":
/*!***************************************************************************!*\
  !*** ./resources/js/view/pages/vuetify/Tabs.vue?vue&type=script&lang=js& ***!
  \***************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Tabs_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./Tabs.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/Tabs.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Tabs_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/view/pages/vuetify/Tabs.vue?vue&type=template&id=965cd6f4&":
/*!*********************************************************************************!*\
  !*** ./resources/js/view/pages/vuetify/Tabs.vue?vue&type=template&id=965cd6f4& ***!
  \*********************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Tabs_vue_vue_type_template_id_965cd6f4___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./Tabs.vue?vue&type=template&id=965cd6f4& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/vuetify/Tabs.vue?vue&type=template&id=965cd6f4&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Tabs_vue_vue_type_template_id_965cd6f4___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Tabs_vue_vue_type_template_id_965cd6f4___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);
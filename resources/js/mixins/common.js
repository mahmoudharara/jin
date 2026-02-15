import Swal from "sweetalert2";
import $toast from "../plugins/toast";


export default {

    methods: {
        $tn(key = '', default_value = '') {
            return this.$te(key) ? this.$t(key) : default_value;
        },
        __swal(options) {
            return Swal.fire(options);
        },
        __successSwal(title, text) {
            return this.__swal({
                title: title,
                text: text,
                icon: "success",
                confirmButtonText : this.__trans('ok'),
                confirmButtonClass: "btn btn-secondary",
                heightAuto: false
            })
        },
        __trans(key) {
            return this.$t(key);
        },
        isEmpty(x) {
            return (
                (typeof x == 'undefined')
                ||
                (x == null)
                ||
                (x == false)  //same as: !x
                ||
                (x.length == 0)
                ||
                (x == "")
                ||
                (x.replace(/\s/g, "") == "")
                ||
                (!/[^\s]/.test(x))
                ||
                (/^\s*$/.test(x))
            );
        },
        __round(num, places) {
            const x = Math.pow(10, places);
            return Math.round(this.__toFloat(num) * x) / x;
        },
        __toFloat($number) {
            return !isNaN($number) ? $number : 0;
        },
        prettyJSON(json) {
            if (json) {
                json = JSON.stringify(json, null, 4);
                json = json
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;");
                return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+-]?\d+)?)/g, function (match) {
                    let cls = "number";
                    if (/^"/.test(match)) {
                        if (/:$/.test(match)) {
                            cls = "key";
                        } else {
                            cls = "string";
                        }
                    } else if (/true|false/.test(match)) {
                        cls = "boolean";
                    } else if (/null/.test(match)) {
                        cls = "null";
                    }
                    return "<span class='" + cls + "'>" + match + "</span>";
                });
            }
        },
        convertModelToFormData(model, form, namespace = '', is_edit = false) {
            let formData = this.localFormData = form || new FormData();
            // this.localFormData = formData;
            let formKey;
            for (let propertyName in model) {
                if (!model.hasOwnProperty(propertyName) || !model[propertyName]) continue;
                let formKey = namespace ? `${namespace}[${propertyName}]` : propertyName;
                if (model[propertyName] instanceof Date)
                    formData.append(formKey, model[propertyName].toISOString());
                else if (model[propertyName] instanceof Array) {
                    model[propertyName].forEach((element, index) => {
                        const tempFormKey = `${formKey}[${index}]`;
                        this.convertModelToFormData(element, formData, tempFormKey);
                    });
                } else if (typeof model[propertyName] === 'object' && !(model[propertyName] instanceof File))
                    this.convertModelToFormData(model[propertyName], formData, formKey);
                else if (model[propertyName] instanceof File)
                    formData.append(formKey, model[propertyName]);
                else
                    formData.append(formKey, model[propertyName].toString());
            }
            if (is_edit)
                formData.append("_method", "PUT");

            return formData;
        },
        appendFormData(name, value) {
            this.localFormData.append(name, value)
        },
        removeFormDataItem(name) {
            this.localFormData.delete(name);
        },
        resetFromData() {
            this.localFormData = new FormData();
        },
        error(key) {

            return _.find(this.errors.items, function (object) {
                return object.field === key;
            });
        },
        hasError(key) {
            console.log('error', (this.error(key)));
            return this.error(key) != undefined;
        },
        getErrorMsg(key) {
            return this.hasError(key) ? this.error(key).msg : '';
        },
        isInvalid: function (errors) {
            return errors.length > 0;
        },
        __showToast(type, text, time) {
            $toast.fire({
                icon: type,
                html :`<h5 class="modal-title --swaltext">${text}</h5>`
            });
        },
        // $tn(key = '', default_value = '') {
        //     return this.$te(key) ? this.$t(key) : default_value;
        // }
    },
    computed:{
        currentCountryDeliveryType(){
            return localStorage.getItem('delivery_type')
        },
        isDeliveryTypeOnTime(){
            return  this.currentCountryDeliveryType==='on_time'
        },



    },
    watch:{

    }
}

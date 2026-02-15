import * as _ from "lodash";
import {mapActions} from "vuex";
import KTCodePreview from "@/view/content/CodePreview.vue";

export default {
    components: {
        KTCodePreview
    },
    data() {
        return {
            valid: true,
            observer: {
                passes: function () {

                }
            },
            form: {},
            oldValue: {},
            is_edit: false,
            endPoint: {},
            edit_key: 'id',
            redirect_to: {},
            editEndPoint: {},
            is_form_loading: false,
            is_form_data: false,
            title_key: 'title'
        }
    },
    created() {
        this.is_edit = this.$route && this.$route.params && this.$route.params[this.edit_key];
        this.endPoint = this.is_edit ? this.route(`${this.resource}.update`, this.__getId) : this.route(`${this.resource}.store`);
        this.editEndPoint = this.route(`${this.resource}.find`, this.__getId);
        this.onCreated();

        this.onFormUpdated();
    },
    mounted() {
        if (this.is_edit)
            this.fetchItem(this.editEndPoint);

        this.initForm();
        this.onMounted();

        let _this = this;
        _this.$root.$on('row-removed', function (model, inputs) {
            _this.$set(_this.oldValue, model, inputs);
        });
        _this.$root.$on('country-changed', function (resource) {
            if (_this.redirect_to && Object.entries(_this.redirect_to).length > 0)
                _this.$router.push(_this.redirect_to);
            // else
            //     _this.$router.push({name : 'dashboard'});

        });
    },
    computed: {
        __getId: function () {
            return this.$route && this.$route.params && this.$route.params[this.edit_key] ? this.$route.params[this.edit_key] : 0;
        },
        pageTitle: function () {
            return this.is_edit ? ` ${this.__trans(`${this.resource}.edit`)} : ${this.getObjectTitle}` : this.__trans(`${this.resource}.create`);
        },
        getObjectTitle: function () {
            return this.is_edit && this.oldValue && this.oldValue[this.title_key] ? this.oldValue[this.title_key] : "";
        }
    },
    methods: {
        findByModel(array, model) {
            let input;
            _.forEach(array, function (object) {
                if (object.inputs && object.inputs.length > 0)
                    input = _.find(object.inputs, function (nestedInput) {
                        return nestedInput.model === model;
                    });

                if (object.model === model)
                    input = object;

            });
            return input;
        },
        onValidChanged(valid) {
            this.valid = valid;
        },
        validationObserver(observer) {
            this.observer = observer;
        },
        watchInputChanges(model, callback, form = "form") {
            this.$watch(`${form}.${model}`, callback, {
                // immediate: true,
                // deep: true
            });
        },
        findInput(inputs, model) {
            return _.find(inputs, {model: model});
        },
        fetchItem(endPoint) {
            let _this = this;

            endPoint = endPoint || _this.editEndPoint;
            this.request(
                endPoint,
                {
                    params: {
                        default: true
                    }
                },
                function (response) {
                    _this.oldValue = response.data.data;
                    _this.afterFetch(response);
                },
                null,
                function () {
                    // if (_this.hideBlock)
                    //     _this.hideBlock();
                }
            );
        },
        updateForm(form) {
            this.form = form;
        },
        formSubmit(data) {
            let _this = this;
            console.log("submit form", _this.form);
            _this.valid || data ? _this.validationPassed() : _this.validationFailed();
        },
        validationPassed(result) {
            let _this = this;
            _this.is_form_loading = true;
            _this.beforeRequest();

            let data = _this.is_form_data ? _this.convertModelToFormData(_this.passingRequestData(), new FormData(), '', _this.is_edit) : _this.passingRequestData();
            _this.request(
                _this.endPoint,
                data,
                // _this.passingRequestData(),
                _this.onSubmitSuccess,
                _this.onSubmitError,
                function () {
                    _this.is_form_loading = false;
                }
            );
        },
        passingRequestData() {
            return this.form;
        },
        validationFailed(result) {
            this.__showToast('error', this.__trans('validation_failed'));
        },
        onSubmitSuccess(response) {

            this.__showToast('success', (response.data) ? response.data.message : '');
            if (this.redirect_to && Object.entries(this.redirect_to).length > 0)
                this.$router.go(-1);
                // this.$router.push(this.redirect_to );
            this.successSubmit(response);
        },
        async onSubmitError(response) {
            this.beforeValidation();
            let _this = this;
            _this.__showToast('error', (response.data) ? response.data.message : '');
            try {
                if (response.data && response.data.error_code === 103) {
                    // toastr.error('Enter Correct Info.');
                    await _this.attachErrors(response.data.data);
                    // return !(await _this.validateAll()).includes(false);
                }
            } catch (e) {

            }
        },
        async validateAll() {
            let _this = this;
            let validation = [];
            await Object.keys(_this.form).every(async property => {
                console.log('property', property);
                /**
                 * handel error that occuers at run time
                 * it has been vanished after form's updating with new values
                 * @author WeSSaM
                 */
                try {
                    await _this.$validator.validate(property, _this.form[property]).then(
                        function (valid) {
                            console.log(property, _this.form[property], valid);

                            validation.push(valid);
                            // if (!valid)
                            //     _this.$validator.errors.remove(_this.form[property]);
                        }
                    );
                } catch (e) {
                    validation.push(true)
                }
            });
            return validation;
        },
        attachErrors(response) {
            let _this = this;
            console.log('response', response);
            console.log('response', this.$refs.observer);
            _this.$refs.observer.setErrors(response);
            return;
        },
        onFormUpdated() {
            let _this = this;
            _this.listenFormChanges(function (model, value) {
                _this.form[model] = value;
            });
        },
        resetForm() {
            this.oldValue = {};
            // this.$set(this, 'oldValue', {
            //     quantity: '',
            //     price: ''
            // });
        },
        listenFormChanges(event) {
            this.$root.$on('form-changes', event);
        },
        beforeRequest() {
            /* @Todo, you can override the method then customize it as you want */
        },
        initForm() {
            /* @Todo, you can override the method then customize it as you want */
        },
        onCreated() {
            /* @Todo, you can override the method then customize it as you want */
        },
        onMounted() {
            /* @Todo, you can override the method then customize it as you want */
        },
        beforeValidation() {
            /* @Todo, you can override the method then customize it as you want */
        },
        successSubmit(response) {
            /* @Todo, you can override the method then customize it as you want */
        },
        afterFetch(response) {
            /* @Todo, you can override the method then customize it as you want */
        },
        ...mapActions('setting', ['saveTemp', 'resetTemp'])
    }
}

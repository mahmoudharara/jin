<template>
    <div class="d-flex flex-column flex-root">
        <div
                class="login login-1 d-flex flex-column flex-lg-row flex-column-fluid bg-white"
                :class="{
        'login-signin-on': this.state == 'signin',
        'login-signup-on': this.state == 'signup',
        'login-forgot-on': this.state == 'forgot'
      }"
                id="kt_login"
        >
            <!--begin::Aside-->
            <div
                    class="login-aside d-flex flex-column flex-row-auto"
                    style="background-color: #F2C98A;"
            >
                <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">
                    <a href="#" class="text-center mb-10">
                        <img :src="logo" class="max-h-70px" alt=""/>
                    </a>
                    <h3
                            class="font-weight-bolder text-center font-size-h4 font-size-h1-lg"
                            style="color: #986923;"
                    >
<!--                        Discover Amazing Metronic <br/>with great build tools-->
                    </h3>
                </div>
                <div
                        class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center"
                        :style="{ backgroundImage: `url(${backgroundImage})` }"
                ></div>
            </div>
            <!--begin::Aside-->
            <!--begin::Content-->
            <div
                    class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto"
            >
                <div class="d-flex flex-column-fluid flex-center">
                    <!--begin::Signin-->
                    <div class="login-form login-signin">
                        <form
                                class="form"
                                novalidate="novalidate"
                                id="kt_login_signin_form"
                                @submit.stop.prevent="onSubmitLogin()"
                        >
                            <div class="pb-13 pt-lg-0 pt-5">
                                <h3 class="font-weight-bolder text-dark font-size-h4 font-size-h1-lg">
                                    {{ __trans('welcome_to_panel') }}
                                </h3>
                            </div>
                            <div class="form-group mt-5">
                                <label class="font-size-h6 font-weight-bolder text-dark"> {{ __trans('email') }}</label>
                                <div id="example-input-group-1" label="" label-for="example-input-1">
                                    <input class="form-control form-control-solid h-auto py-7 px-6 rounded-lg"
                                            type="text"
                                            name="email"
                                            ref="email"
                                            :placeholder="__trans('email')"
                                            v-model="form.email"
                                    />
                                </div>
                            </div>
                            <div class="form-group mt-5">
                                <label class="font-size-h6 font-weight-bolder text-dark"> {{ __trans('password') }}</label>

                                <div id="example-input-group-2" label="" label-for="example-input-2">
                                    <input
                                            class="form-control form-control-solid h-auto py-7 px-6 rounded-lg"
                                            type="password"
                                            ref="password"
                                            :placeholder="__trans('password')"
                                            v-model="form.password"
                                            autocomplete="off"
                                    />
                                </div>
                            </div>
                            <div class="pb-lg-0 pb-5 mt-5">
                                <button ref="kt_login_signin_submit" class="btn btn-primary font-weight-bolder font-size-h6 px-15 py-4 my-3 mr-3">
                                    {{ __trans('Sign In') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--end::Content-->
        </div>
    </div>
</template>

<!-- Load login custom page styles -->
<style lang="scss">
    @import "@/assets/sass/pages/login/login-1.scss";
</style>

<script>
    import formValidation from "@/assets/plugins/formvalidation/dist/es6/core/Core";
    // FormValidation plugins
    import Trigger from "@/assets/plugins/formvalidation/dist/es6/plugins/Trigger";
    import Bootstrap from "@/assets/plugins/formvalidation/dist/es6/plugins/Bootstrap";
    import SubmitButton from "@/assets/plugins/formvalidation/dist/es6/plugins/SubmitButton";

    import KTUtil from "@/assets/js/components/util";
    import {mapActions, mapGetters, mapState} from "vuex";
    import {LOGIN, LOGOUT, REGISTER} from "@/core/services/store/auth.module";
    import Swal from "sweetalert2";
    import general from "../../../../config/general";

    export default {
        name: "login-1",
        data() {
            return {
                state: "signin",
                // Remove this dummy login info
                form: {
                    email: "",
                    password: ""
                }
            };
        },
        computed: {
            ...mapState({
                errors: state => state.auth.errors
            }),
            ...mapGetters(["currentUser"]),

            backgroundImage() {
                return (
                    "/media/svg/illustrations/login-visual-1.svg"
                );
            },
            logo() {
                return general.logo;
            }
        },
        mounted() {
            const signin_form = KTUtil.getById("kt_login_signin_form");
            const signup_form = KTUtil.getById("kt_login_signup_form");
            const forgot_form = KTUtil.getById("kt_login_forgot_form");

            this.fv = formValidation(signin_form, {
                fields: {
                    email: {
                        validators: {
                            notEmpty: {
                                message: "Username is required"
                            }
                        }
                    },
                    password: {
                        validators: {
                            notEmpty: {
                                message: "Password is required"
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new Trigger(),
                    submitButton: new SubmitButton(),
                    bootstrap: new Bootstrap()
                }
            });

            this.fv1 = formValidation(signup_form, {
                fields: {
                    fullname: {
                        validators: {
                            notEmpty: {
                                message: "Full name is required"
                            }
                        }
                    },
                    email: {
                        validators: {
                            notEmpty: {
                                message: "Email is required"
                            },
                            emailAddress: {
                                message: "The value is not a valid email address"
                            }
                        }
                    },
                    password: {
                        validators: {
                            notEmpty: {
                                message: "Password is required"
                            }
                        }
                    },
                    cpassword: {
                        validators: {
                            notEmpty: {
                                message: "Confirm password is required"
                            },
                            identical: {
                                compare: function () {
                                    return signup_form.querySelector('[name="password"]').value;
                                },
                                message: "The password and its confirm are not the same"
                            }
                        }
                    },
                    agree: {
                        validators: {
                            notEmpty: {
                                message: "You should agree terms and conditions"
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new Trigger(),
                    submitButton: new SubmitButton(),
                    bootstrap: new Bootstrap()
                }
            });

            this.fv2 = formValidation(forgot_form, {
                fields: {
                    email: {
                        validators: {
                            notEmpty: {
                                message: "Email is required"
                            },
                            emailAddress: {
                                message: "The value is not a valid email address"
                            }
                        }
                    }
                },
                plugins: {
                    trigger: new Trigger(),
                    submitButton: new SubmitButton(),
                    bootstrap: new Bootstrap()
                }
            });
        },
        methods: {
            ...mapActions('setting', ['getCountries']),
            showForm(form) {
                this.state = form;
                var form_name = "kt_login_" + form + "_form";
                KTUtil.animateClass(
                    KTUtil.getById(form_name),
                    "animate__animated animate__backInUp"
                );
            },

            onSubmitLogin() {
                let _this = this;
                this.fv.validate();
                var email = this.form.email;
                var password = this.form.password;

                // clear existing errors
                this.$store.dispatch(LOGOUT);

                // set spinner to submit button
                const submitButton = this.$refs["kt_login_signin_submit"];
                submitButton.classList.add("spinner", "spinner-light", "spinner-right");
                this.$store.dispatch(LOGIN, {email, password})
                // go to which page after successfully login
                    .then(function () {
                        _this.$router.push({name: "dashboard"});
                        submitButton.classList.remove(
                            "spinner",
                            "spinner-light",
                            "spinner-right"
                        );
                    })
                    .catch(({data}) => {
                        submitButton.classList.remove(
                            "spinner",
                            "spinner-light",
                            "spinner-right"
                        );
                        if (data)
                            Swal.fire({
                                title: "",
                                text: data.message,
                                icon: "error",
                                confirmButtonClass: "btn btn-secondary",
                                heightAuto: false
                            });
                    });


                // check vaildate
                this.fv.on("core.form.valid", () => {


                });


                this.fv.on("core.form.invalid", () => {
                    Swal.fire({
                        title: "",
                        text: "Please, provide correct data!",
                        icon: "error",
                        confirmButtonClass: "btn btn-secondary",
                        heightAuto: false
                    });
                });
            },

            // onSubmitRegister() {
            //     this.fv1.validate();
            //
            //     this.fv1.on("core.form.valid", () => {
            //         const email = this.$refs.remail.value;
            //         const password = this.$refs.rpassword.value;
            //
            //         // clear existing errors
            //         this.$store.dispatch(LOGOUT);
            //
            //         // set spinner to submit button
            //         const submitButton = this.$refs["kt_login_signup_submit"];
            //         submitButton.classList.add("spinner", "spinner-light", "spinner-right");
            //
            //         // dummy delay
            //         setTimeout(() => {
            //             // send register request
            //             this.$store
            //                 .dispatch(REGISTER, {
            //                     email: email,
            //                     password: password
            //                 })
            //                 .then(() => this.$router.push({name: "dashboard"}));
            //
            //             submitButton.classList.remove(
            //                 "spinner",
            //                 "spinner-light",
            //                 "spinner-right"
            //             );
            //         }, 2000);
            //     });
            //
            //     this.fv1.on("core.form.invalid", () => {
            //         Swal.fire({
            //             title: "",
            //             text: "Please, provide correct data!",
            //             icon: "error",
            //             confirmButtonClass: "btn btn-secondary",
            //             heightAuto: false
            //         });
            //     });
            // }
        }
    };
</script>

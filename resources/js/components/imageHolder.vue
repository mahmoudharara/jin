<template>
    <div>
        <div class="image-input image-input-outline" id="kt_image_1">
            <div class="image-input-wrapper" :style="computedStyle" @click.prevent="show"></div>
            <previewer ref="previewer" :list="[{src:  computedImage, msrc:  computedImage}]" :options="options"></previewer>
            <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                   data-action="change"
                   data-toggle="tooltip" title="" data-original-title="Change avatar">
                <i class="fa fa-pen icon-sm text-muted"></i>
                <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg" @change="upload">
                <input type="hidden" name="profile_avatar_remove"/>
            </label>
            <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                  data-action="cancel"
                  data-toggle="tooltip" title="Cancel avatar">
            <i class="ki ki-bold-close icon-xs text-muted"></i>
        </span>
            <!--<v-btn @click.prevent="code6.dialog = true"> crop</v-btn>-->
        </div>

        <!--<v-dialog v-model="code6.dialog"-->
        <!--fullscreen-->
        <!--hide-overlay-->
        <!--transition="dialog-bottom-transition">-->
        <!--&lt;!&ndash;<template v-slot:activator="{ on }">&ndash;&gt;-->
        <!--&lt;!&ndash;<v-btn color="primary" dark v-on="on">Open Dialog</v-btn>&ndash;&gt;-->
        <!--&lt;!&ndash;</template>&ndash;&gt;-->
        <!--<v-card>-->
        <!--<v-toolbar dark color="primary">-->
        <!--<v-btn icon dark @click="code6.dialog = false">-->
        <!--<v-icon>mdi-close</v-icon>-->
        <!--</v-btn>-->
        <!--<v-toolbar-title>Settings</v-toolbar-title>-->
        <!--<v-spacer></v-spacer>-->
        <!--<v-toolbar-items>-->
        <!--<v-btn dark text @click="code6.dialog = false"-->
        <!--&gt;Save</v-btn-->
        <!--&gt;-->
        <!--</v-toolbar-items>-->
        <!--</v-toolbar>-->
        <!--<v-list three-line subheader>-->
        <!--<v-subheader>User Controls</v-subheader>-->
        <!--<v-list-item>-->
        <!--<v-list-item-content>-->
        <!--<v-list-item-title>Content filtering</v-list-item-title>-->
        <!--<v-list-item-subtitle-->
        <!--&gt;Set the content filtering level to restrict apps that-->
        <!--can be downloaded</v-list-item-subtitle-->
        <!--&gt;-->
        <!--</v-list-item-content>-->
        <!--</v-list-item>-->
        <!--<v-list-item>-->
        <!--<v-list-item-content>-->
        <!--<v-list-item-title>Password</v-list-item-title>-->
        <!--<v-list-item-subtitle-->
        <!--&gt;Require password for purchase or use password to-->
        <!--restrict purchase</v-list-item-subtitle-->
        <!--&gt;-->
        <!--</v-list-item-content>-->
        <!--</v-list-item>-->
        <!--</v-list>-->
        <!--<v-divider></v-divider>-->
        <!--</v-card>-->
        <!--</v-dialog>-->

        <!--<v-dialog v-model="opened"-->
        <!--fullscreen-->
        <!--hide-overlay-->
        <!--transition="dialog-bottom-transition"-->
        <!--scrollable>-->

        <!--<v-card tile>-->
        <!--<v-toolbar flat dark color="primary">-->
        <!--<v-btn icon dark @click="opened = false">-->
        <!--<v-icon>mdi-close</v-icon>-->
        <!--</v-btn>-->
        <!--<v-toolbar-title>Settings</v-toolbar-title>-->
        <!--<v-spacer></v-spacer>-->
        <!--<v-toolbar-items>-->
        <!--<v-btn dark text @click="opened = false">-->
        <!--Save-->
        <!--</v-btn>-->
        <!--</v-toolbar-items>-->
        <!--<v-menu bottom right offset-y>-->
        <!--<template v-slot:activator="{ on }">-->
        <!--<v-btn dark icon v-on="on">-->
        <!--<v-icon>mdi-dots-vertical</v-icon>-->
        <!--</v-btn>-->
        <!--</template>-->

        <!--</v-menu>-->
        <!--</v-toolbar>-->
        <!--<div class="row col-md-12">-->

        <!--<div class="img-cropper">-->
        <!--<vue-cropper-->
        <!--ref="cropper"-->
        <!--:src="imgSrc"-->
        <!--preview=".preview"-->
        <!--class="cropper-min-height"/>-->
        <!--</div>-->
        <!--<div class="actions">-->
        <!--<b-button-group vertical class="mr-3 mb-3">-->
        <!--<b-button @click="zoom(0.2)">-->
        <!--<i class="fa fa-search-plus" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="zoom(-0.2)">-->
        <!--<i class="fa fa-search-minus" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--</b-button-group>-->

        <!--<b-button-group vertical class="mr-3 mb-3">-->
        <!--<b-button @click="move(-10, 0)">-->
        <!--<i class="fa fa-caret-left" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="move(10, 0)">-->
        <!--<i class="fa fa-caret-right" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--</b-button-group>-->

        <!--<b-button-group vertical class="mr-3 mb-3">-->
        <!--<b-button @click="move(0, -10)">-->
        <!--<i class="fa fa-caret-up" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="move(0, 10)">-->
        <!--<i class="fa fa-caret-down" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--</b-button-group>-->

        <!--<b-button-group vertical class="mr-3 mb-3">-->
        <!--<b-button @click="rotate(90)">-->
        <!--<i class="fa fa-share" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="rotate(-90)">-->
        <!--<i class="fa fa-reply" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--</b-button-group>-->

        <!--<b-button @click="cropImage" class="mr-3 mb-3">-->
        <!--<i class="fa fa-crop" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="reset" class="mr-3 mb-3">-->
        <!--<i class="fa fa-arrows-alt" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="showFileChooser" class="mr-3 mb-3">-->
        <!--<i class="fa fa-upload" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--<b-button @click="download" class="mr-3 mb-3">-->
        <!--<i class="fa fa-download" aria-hidden="true"></i>-->
        <!--</b-button>-->
        <!--</div>-->

        <!--<div class="col-md-12">-->
        <!--<div style="min-height:209px">-->
        <!--<p>Preview</p>-->
        <!--<div class="w-100 cropped-img mt-2 preview secondary"/>-->
        <!--</div>-->
        <!--<div>-->
        <!--<p>Cropped Image</p>-->
        <!--<div class="cropped-image secondary">-->
        <!--<img v-if="cropImg" :src="cropImg" alt="Cropped Image"/>-->
        <!--<div v-else class="crop-placeholder"/>-->
        <!--</div>-->
        <!--</div>-->
        <!--</div>-->

        <!--</div>-->
        <!--</v-card>-->
        <!--</v-dialog>-->


    </div>

</template>
<script>
    import VueCropper from "vue-cropperjs";
    import "cropperjs/dist/cropper.css";

    export default {
        components: {
            VueCropper
        },
        props: {
            image: {
                required: false
            },
            styleAttribute: {
                required: false
            }
        },
        data() {
            return {
                opened: false,
                file: null,
                style: '',
                previewImage: '',
                cropImg: "",
                imgSrc: "/media/stock-600x400/img-9.jpg",
                fileExtension: "png",
                options: {
                    getThumbBoundsFn(index) {
                        // find thumbnail element
                        let thumbnail = document.querySelectorAll('.image-input-wrapper')[
                            index
                            ];
                        // get window scroll Y
                        let pageYScroll =
                            window.pageYOffset || document.documentElement.scrollTop;
                        // optionally get horizontal scroll
                        // get position of element relative to viewport
                        let rect = thumbnail.getBoundingClientRect();
                        // w = width
                        return {x: rect.left, y: rect.top + pageYScroll, w: rect.width};
                        // Good guide on how to get element coordinates:
                        // http://javascript.info/tutorial/coordinates
                    }
                },

            }
        },
        methods: {
            upload(event) {
                this.$emit('before-upload');
                this.file = event.target.files[0];
                this.$emit('uploaded', this.file);
                this._previewImage();
            },
            show() {
                if (this.$refs.previewer)
                    this.$refs.previewer.show(0);
            },
            _previewImage() {
                this.$emit('before-preview', this.file);
                let _this = this;
                const reader = new FileReader();
                reader.readAsDataURL(this.file);
                reader.onload = e => {
                    _this.previewImage = e.target.result;
                    _this._setStyle(_this.previewImage);

                    _this.$emit('after-preview', _this.previewImage)

                };
            },
            _setStyle(image) {
                this.style = `background-image : url(${image})`
            },
            cropImage() {
                // get image data for post processing, e.g. upload or setting image src
                this.cropImg = this.$refs.cropper.getCroppedCanvas().toDataURL();
            },
            move(offsetX, offsetY) {
                this.$refs.cropper.move(offsetX, offsetY);
            },
            reset() {
                this.$refs.cropper.reset();
            },
            rotate(deg) {
                this.$refs.cropper.rotate(deg);
            },
            setImage(e) {
                const file = e.target.files[0];
                this.fileExtension = file.name.split(".").pop();
                if (file.type.indexOf("image/") === -1) {
                    alert("Please select an image file");
                    return;
                }

                if (typeof FileReader === "function") {
                    const reader = new FileReader();

                    reader.onload = event => {
                        this.imgSrc = event.target.result;
                        // rebuild cropperjs with the updated source
                        this.$refs.cropper.replace(event.target.result);
                    };

                    reader.readAsDataURL(file);
                } else {
                    alert("Sorry, FileReader API not supported");
                }
            },
            showFileChooser() {
                this.$refs.input.click();
            },
            download() {
                if (this.cropImg) {
                    var extention = this.fileExtension;
                    var href = this.cropImg;
                    var link = document.createElement("a");
                    link.addEventListener(
                        "click",
                        function () {
                            link.href = href;
                            link.download = "cropper-img." + extention;
                            // console.log(link.download);
                        },
                        false
                    );
                    link.click();
                } else {
                    alert("Please, crop image before download it");
                }
            },
            zoom(percent) {
                this.$refs.cropper.relativeZoom(percent);
            }
        },
        watch: {
            image: {
                // Will fire as soon as the component is created
                immediate: true,
                deep: true,
                handler(newValue) {
                    this._setStyle(newValue);
                }
            }
        },
        computed: {
            computedStyle: function () {
                return `${this.styleAttribute};${this.style}`
            },
            computedImage : function () {
                return this.previewImage ? this.previewImage :  this.image
            }
        }
    }
</script>
<style>
    .image-input {
        position: relative;
        display: inline-block;
        border-radius: .42rem;
        background-repeat: no-repeat;
        background-size: cover
    }

    .image-input .image-input-wrapper {
        width: 120px;
        height: 120px;
        border-radius: .42rem;
        background-repeat: no-repeat;
        background-size: cover
    }

    .image-input [data-action=change] {
        cursor: pointer;
        position: absolute;
        right: -10px;
        top: -10px
    }

    .image-input [data-action=change] input {
        width: 0 !important;
        height: 0 !important;
        overflow: hidden;
        opacity: 0
    }

    .image-input [data-action=cancel], .image-input [data-action=remove] {
        position: absolute;
        right: -10px;
        bottom: -5px
    }

    .image-input [data-action=cancel] {
        display: none
    }

    .image-input.image-input-changed [data-action=cancel] {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex
    }

    .image-input.image-input-changed [data-action=remove] {
        display: none
    }

    .image-input.image-input-empty [data-action=cancel], .image-input.image-input-empty [data-action=remove] {
        display: none
    }

    .image-input.image-input-circle {
        border-radius: 50%
    }

    .image-input.image-input-circle .image-input-wrapper {
        border-radius: 50%
    }

    .image-input.image-input-circle [data-action=change] {
        right: 5px;
        top: 5px
    }

    .image-input.image-input-circle [data-action=cancel], .image-input.image-input-circle [data-action=remove] {
        right: 5px;
        bottom: 5px
    }

    .image-input.image-input-outline .image-input-wrapper {
        border: 3px solid #fff;
        -webkit-box-shadow: 0 .5rem 1.5rem .5rem rgba(0, 0, 0, .075);
        box-shadow: 0 .5rem 1.5rem .5rem rgba(0, 0, 0, .075)
    }
    .image-input-wrapper {
        cursor: zoom-in;
    }
</style>
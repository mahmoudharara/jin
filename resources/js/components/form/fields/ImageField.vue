<template>
    <image-holder class="custom-image" :image="image" @uploaded="uploaded"
                  :styleAttribute="properties.styleAttribute"></image-holder>
</template>

<script>
    import {input} from '../../../mixins/fields';

    export default {
        name: "ImageField",
        mixins: [input],
        data() {
            return {
                image_url: ''
            }
        },
        props: {
            is_base64: {
                required: false,
                default: true
            },
            properties: {
                required: true,
            },
            validation: {
                required: false,
            },
            oldValue: {
                required: true,
            }
        },
        methods: {
            onInputCreated() {
                // this.image_url = this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`];
                // console.log('image watcher 2 ', this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`]);
                    // if (this.properties.multiLang && this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`])
                    //     this.image_url = this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`];
                    // else
                    //     this.image_url = (this.oldValue[this.properties.image_url_option]) ? this.oldValue[this.properties.image_url_option] : ''
            },
            uploaded(file) {
                let _this = this;
                if (this.is_base64) {
                    let reader = new FileReader();
                    reader.onloadend = function () {
                        _this.$commit(reader.result);
                    };
                    reader.readAsDataURL(file);
                } else {
                    _this.$commit(file);
                }
            },
        },
        computed: {
            image: function () {
                // console.log('imageeeeee', this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`]);
                if (this.oldValue &&this.properties.multiLang && this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`])
                    return this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`];
                return (this.oldValue &&this.oldValue[this.properties.image_url_option]) ? this.oldValue[this.properties.image_url_option] : ''
            }
        }
    }
</script>

<style>

</style>
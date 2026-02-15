<template>
    <div class="img-holder-container">
        <v-img :src="imageURL" class="img-holder-datatable" @click.prevent="show">
            <template v-slot:placeholder>
                <v-skeleton-loader type="image"/>
            </template>
        </v-img>
        <previewer ref="previewer" :list="[{src: imageURL, msrc:  imageURL}]" :options="options"></previewer>
    </div>
</template>

<script>
    export default {
        name: "ImgHolder",
        props: {
            item: {
                required: true
            },
            column: {
                required: true
            }
        },
        data() {
            return {
                options: {
                    getThumbBoundsFn(index) {
                        // find thumbnail element
                        let thumbnail = document.querySelectorAll('.img-holder-datatable')[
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
            show() {
                if (this.$refs.previewer)
                    this.$refs.previewer.show(0);
            },
        },
        computed: {
            imageURL() {
                return this.item[this.imageKey]
            },
            imageKey() {
                return this.column && this.column.value ? this.column.value : 'image_url';
            }
        }
    }
</script>

<style>
    .v-image.v-responsive.img-holder-datatable.theme--light {
        width: 60px;
        margin: 10px 0 10px 0;
        height: 60px;
        border-radius: 15px;
    }

    .img-holder-container {
        cursor: zoom-in;
    }
</style>
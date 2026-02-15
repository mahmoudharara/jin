<template>

</template>
<script>
    export default {
        name: "ValidationWatcher",
        props: ['valid', 'passes'],
        mounted() {
            this.$emit('validationObserver', {passes: this.passes})
        },
        watch: {
            valid: {
                immediate: true,
                handler() {
                    this.$emit('onValidChanged', this.valid)
                }
            }
        }
    }
</script>

<style scoped>

</style>
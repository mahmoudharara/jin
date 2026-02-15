export default {
    props: {
        item: {
            required: true
        }
    },
    mounted() {
        console.log('datatableRow ', this.item);
    },
    computed: {
        __getId() {
            return this.item.id;
        },
    },
}
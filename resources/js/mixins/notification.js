export default {
    data() {
        return {
            viewDialog: false,
            item: null,
        }
    },
    methods: {
        handleNotificationClick(notification) {
            let _this = this;
            console.log('notification', _this.__get(notification, 'model_id'), notification)
            switch (notification.type) {
                case 'neworders' :
                    _this.item = notification.data;
                    _this.viewDialog = true;
                    break;
                case 'newcustomer' :
                    _this.$router.push({
                        name: 'customer.show',
                        params: {id: _this.__get(notification, 'model_id')}
                    });
                    _this.$root.$emit('customer-updated', _this.__get(notification, 'model_id'));
                    break;
            }
        },
        onCloseDialog() {
            this.viewDialog = false;
            this.item = null;
        }
    }
}
<template>
    <div style="direction: ltr">
        <!-- use these fields for testing -->
        <!--    _id<input type="text" placeholder="_id" v-model="$data._id" />-->
        <!--    username<input type="text" placeholder="username" v-model="username" />-->
        <!--    userType<input type="text" placeholder="userType" v-model="userType" />-->

        <chat-container  :current-user="currentUser"/>
    </div>
</template>

<script>
    import ChatContainer from "./ChatContainer";
    import JwtService from "@/core/services/jwt.service";

    export default {
        components: {
            ChatContainer,
        },
        data() {
            return {
                _id: (JwtService.getUser().id).toString(),
                username: "admin",
                userType: "admin",
            };
        },

        computed: {
            // conversationPath() {
            //
            //     let app_id = localStorage.getItem('app_id');
            //     let country_id = localStorage.getItem('country');
            //
            //     return `/apps/${app_id}/countries/${country_id}/conversation`;
            // },
            currentUser() {
                return {_id: this.$data._id, username: this.username, userType: this.userType};
            },
        },

    };
</script>

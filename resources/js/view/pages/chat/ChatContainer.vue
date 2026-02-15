<template>
    <div>
        <br />
        <!-- these buttons are used for testing  -->
<!--        &lt;!&ndash; <button v-on:click="fetchRooms">Refresh</button>-->
<!--        <button v-on:click="createRoom">create room</button>-->
        <div class="window-container" :class="{ 'window-mobile': isDevice }">
            <chat-window
                :height="screenHeight"
                :current-user-id="currentUser._id"
                :room-id="roomId"
                :rooms="loadedRooms"
                :loading-rooms="loadingRooms"
                :messages="messages"
                :show-audio="false"
                :show-emojis="false"
                :show-files="false"
                :show-reaction-emojis="false"
                :show-add-room="false"
                :show-new-messages-divider="false"
                :messages-loaded="messagesLoaded"
                :rooms-loaded="roomsLoaded"
                :room-actions="roomActions"
                :menu-actions="menuActions"
                :room-message="roomMessage"
                :message-actions="messageActions"
                @fetch-more-rooms="fetchMoreRooms"
                @fetch-messages="fetchMessages"
                @send-message="sendMessage"
                @room-action-handler="menuActionHandler"
                @menu-action-handler="menuActionHandler"
            >
                <!-- replace checkmark icon with empty div -->
                <template v-slot:checkmark-icon>
                    <div></div>
                </template>
            </chat-window>
        </div>
    </div>
</template>

<script>
    import {firestore, fcm} from "@/plugins/firebase.js";
    import {
        parseTimestamp,
        isSameDay,
    } from "./ChatComponents/utils/chatDateHandler";
    import ChatWindow from "./ChatComponents/ChatWindow/ChatWindow";
    import i18n from "@/core/plugins/vue-i18n";
    export default {
        components: {
            ChatWindow,
        },
        props: ["currentUser"],
        data() {
            return {
                conversationPath: "",
                messagesRef: (roomId) => this.roomsRef.doc(roomId).collection("messages"),
                isDevice: false,
                rooms: [],
                roomId: "",
                startRooms: null,
                endRooms: null,
                roomsLoaded: false,
                loadingRooms: false,
                loadingLastMessageByRoom: 0,
                selectedRoom: null,
                messages: [],
                messagesLoaded: false,
                roomMessage: "",
                startMessages: null,
                endMessages: null,
                roomsListeners: [],
                listeners: [],
                roomActions: [{name: "deleteRoom", title: i18n.t('deleteRoom')}],
                menuActions: [{name: "deleteRoom", title: i18n.t('deleteRoom')}],
                messageActions: [],
                textMessages: {
                    ROOMS_EMPTY: i18n.t('ROOMS_EMPTY'),
                    ROOM_EMPTY: i18n.t('ROOM_EMPTY'),
                    NEW_MESSAGES: i18n.t('NEW_MESSAGES'),
                    MESSAGE_DELETED: i18n.t('MESSAGE_DELETED'),
                    MESSAGES_EMPTY: i18n.t('MESSAGES_EMPTY'),
                    CONVERSATION_STARTED: i18n.t('CONVERSATION_STARTED'),
                    TYPE_MESSAGE: i18n.t('TYPE_MESSAGE'),
                    SEARCH: i18n.t('SEARCH'),
                    IS_ONLINE: i18n.t('IS_ONLINE'),
                    LAST_SEEN: i18n.t('LAST_SEEN'),
                    IS_TYPING: i18n.t('IS_TYPING'),
                },
            };
        },

        async mounted() {
            let _this = this ;
            this.isDevice = window.innerWidth < 500;
            window.addEventListener("resize", (ev) => {
                if (ev.isTrusted) this.isDevice = window.innerWidth < 500;
            });
            this.$root.$on('country-changed', function (resource) {
                _this.fetchRooms();
            });
            this.fetchRooms();
            this.currentUser.fcmToken =  localStorage.getItem('fcm_token') ?? '';
            // fcm
            //     .getToken({
            //         vapidKey:
            //         // should this be securly hidden?
            //             "BPxX8Upk-1tfdnMpf6I6Bnv4MUX1SYOHUgDtfZp355CmdMhuNKW99NE1NQWWeD_xsCpcXAK34oFyDocWHGnDMWw",
            //     })
            //     .then((currentToken) => {
            //         if (currentToken) {
            //             console.log(currentToken);
            //             this.currentUser.fcmToken = currentToken;
            //             // update admin data
            //             this.storeAdminData();
            //         }
            //     });
        },

        destroyed() {
            this.resetRooms();
        },

        computed: {
            roomsRef() {
                return firestore.collection(this.conversationPath);
            },

            loadedRooms() {
                return this.rooms;
            },
            screenHeight() {
                return this.isDevice ? window.innerHeight + "px" : "calc(100vh - 80px)";
            },
        },

        methods: {
            // createRoom function is user for testing
            async createRoom() {
                const doc = await this.roomsRef.add({
                    updatedAt: new Date(),
                    roomName: "ali",
                });

                this.roomsRef.doc(doc.id).collection("messages").add({
                    senderId: this.currentUser._id,
                    content: "yo",
                    createdAt: new Date(),
                    type: "text",
                    userType: this.currentUser.userType,
                });

                this.roomsRef.doc(doc.id).collection("users").add({
                    _id: "1",
                    userType: "user",
                    username: "ali",
                });
            },

            resetRooms() {
                this.loadingRooms = true;
                this.loadingLastMessageByRoom = 0;
                this.rooms = [];
                this.roomsLoaded = true;
                this.startRooms = null;
                this.endRooms = null;
                this.roomsListeners.forEach((listener) => listener());
                this.roomsListeners = [];
                this.resetMessages();
                this.selectedRoom = null;
                // update conversation path
                this.conversationPath = this.getConversationPath();
            },

            fetchRooms() {
                // return if rooms are already being loaded
                if (this.loadingRooms) {
                    return;
                }
                this.resetRooms();
                this.fetchMoreRooms(true);
            },

            async fetchMoreRooms() {
                if (this.endRooms && !this.startRooms) return (this.roomsLoaded = true);
                // load room
                let query = this.roomsRef.orderBy("updatedAt", "desc");
                if (this.startRooms) query = query.startAfter(this.startRooms);
                const rooms = await query.get();
                this.roomsLoaded = rooms.empty;
                if (this.startRooms) this.endRooms = this.startRooms;
                this.startRooms = rooms.docs[rooms.docs.length - 1];

                // create list of rooms
                for (let roomIndex = 0; roomIndex < rooms.docs.length; roomIndex++) {
                    const room = rooms.docs[roomIndex].data();
                    room.roomId = rooms.docs[roomIndex].id;
                    this.addRoom(room);
                }

                this.listenRooms(query);
                this.loadingRooms = false;
            },

            async listenRooms(query) {
                let _this = this ;
                const listener = await query.onSnapshot((rooms) => {
                    // update rooms & detect new ones
                    rooms.forEach((room) => {
                        const foundRoom = this.rooms.find((r) => r.roomId === room.id);
                        if (foundRoom) {
                            foundRoom.index = room.data().updatedAt.seconds;
                        } else {
                            // add new room too room list
                            const newRoom = room.data();
                            newRoom.roomId = room.id;

                            _this.request(
                                _this.route('chat_message.room',),
                                {
                                    room_id: room.id,
                                },
                            );
console.log('new chat ');
                            this.addRoom(newRoom);
                        }
                    });

                    // detect deleted rooms
                    if (!this.loadingRooms && this.rooms.length > 0) {
                        this.rooms.forEach((existingRoom) => {
                            const roomExists = rooms.docs.find(
                                (r) => r.id == existingRoom.roomId
                            );
                            if (!roomExists) {
                                const roomIndex = this.rooms.indexOf(existingRoom);
                                this.rooms.splice(roomIndex, 1);

                                const isSelectedRoom = existingRoom.roomId === this.selectedRoom;
                                if (isSelectedRoom) {
                                    // show deleted message
                                    this.$toasted.show("this chat was deleted by another admin", {
                                        theme: "toasted-primary",
                                        position: "top-right",
                                        duration: 3000,
                                    });
                                    this.fetchRooms();
                                }
                            }
                        });
                    }
                });
                this.roomsListeners.push(listener);
            },

            async addRoom(room) {
                // return if room is already added
                if (this.rooms.find((r) => r.roomId === room.roomId)) {
                    return;
                }

                room.users = [];
                const usersData = await this.roomsRef
                    .doc(room.roomId)
                    .collection("users")
                    .get();

                // get users of a room
                usersData.forEach(function (user) {
                    const fetchedUsesr = user.data();
                    // convert user properties to string in case it was submitted as a non string values
                    fetchedUsesr._id = fetchedUsesr._id.toString();
                    fetchedUsesr.username = fetchedUsesr.username.toString();
                    fetchedUsesr.userTpye = fetchedUsesr.userType.toString();

                    room.users.push(fetchedUsesr);
                });

                // convert users to modified users
                room.users.forEach((user) => {
                    user = this.getModifiedUser(user);
                });

                // push modified users to room
                let roomName = "no username";
                if (room.users.length > 0) {
                    room.users.forEach((user) => {
                        if (user.userType === "user") roomName = user.username;
                    });
                }
                room.roomName = room.roomName ? room.roomName : roomName;

                const formattedRoom = {
                    ...room,
                    roomId: room.roomId,
                    index: room.updatedAt.seconds,
                    lastMessage: {
                        content: "",
                        createdAt: this.formatTimestamp(
                            new Date(room.updatedAt.seconds),
                            room.updatedAt
                        ),
                    },
                };
                // push
                this.rooms = this.rooms.concat(formattedRoom);
                this.listenLastMessage(formattedRoom);
            },

            async deleteRoom(roomId) {
                // delete room doc
                let _this = this;
                _this.request(
                    _this.route('chat_message.store'),
                    {
                        room_id: roomId,
                    },
                    function ({data}) {

                        _this.deleteRoomFromFireStore(roomId)
                    },
                    function ({data}) {

                    },
                    function () {


                    }
                );

            },

            async deleteRoomFromFireStore(roomId) {
                // remove room from rooms list
                let index = -1;
                for (let i = 0; i < this.rooms.length; i++) {
                    if (roomId === this.rooms[i].roomId) {
                        index = i;
                    }
                }
                if (index < 0) return;
                // console.log(index, this.rooms[index]);
                this.rooms[index].deletedByUser = true;
                this.rooms.splice(index, 1);
                // delete room doc from firestore
                await this.roomsRef.doc(roomId).set({ deleted: true });

                // refresh rooms
                this.fetchRooms();

                // delete messages
                const messages = await this.messagesRef(roomId).get();
                messages.forEach((message) => {
                    this.messagesRef(roomId).doc(message.id).delete();
                });
                // delete users
                const users = await this.roomsRef.doc(roomId).collection("users").get();
                users.forEach((user) => {
                    this.roomsRef.doc(roomId).collection("users").doc(user.id).delete();
                });

                // delete room doc
                await this.roomsRef.doc(roomId).delete();
            },

            resetMessages() {
                this.messages = [];
                this.messagesLoaded = false;
                this.startMessages = null;
                this.endMessages = null;
                this.listeners.forEach((listener) => listener());
                this.listeners = [];
            },

            listenLastMessage(room) {
                const listener = this.messagesRef(room.roomId)
                    .orderBy("createdAt", "desc")
                    .limit(1)
                    .onSnapshot((messages) => {
                        messages.forEach((message) => {
                            const lastMessage = this.formatLastMessage(message.data());
                            const roomIndex = this.rooms.findIndex(
                                (r) => room.roomId === r.roomId
                            );
                            this.rooms[roomIndex].lastMessage = lastMessage;
                            this.rooms = [...this.rooms];
                        });
                        if (this.loadingLastMessageByRoom < this.rooms.length) {
                            this.loadingLastMessageByRoom++;

                            if (this.loadingLastMessageByRoom === this.rooms.length) {
                                this.loadingRooms = false;
                            }
                        }
                    });

                this.roomsListeners.push(listener);
            },

            formatLastMessage(message) {
                if (!message.createdAt) return;

                let content = message.content;

                return {
                    ...message,
                    ...{
                        content,
                        createdAt: this.formatTimestamp(
                            new Date(message.createdAt.seconds * 1000),
                            message.createdAt
                        ),
                        distributed: true,
                        seen: true,
                        new: false,
                    },
                };
            },

            fetchMessages({ room, options = {} }) {
                if (options.reset) this.resetMessages();

                if (this.endMessages && !this.startMessages)
                    return (this.messagesLoaded = true);

                let ref = this.messagesRef(room.roomId);

                let query = ref.orderBy("createdAt", "desc");
                if (this.startMessages) query = query.startAfter(this.startMessages);

                this.selectedRoom = room.roomId;
                query.get().then((messages) => {
                    if (this.selectedRoom !== room.roomId) {
                        return;
                    }

                    if (messages.empty) this.messagesLoaded = true;

                    if (this.startMessages) this.endMessages = this.startMessages;
                    this.startMessages = messages.docs[messages.docs.length - 1];

                    let listenerQuery = ref.orderBy("createdAt");

                    if (this.startMessages)
                        listenerQuery = listenerQuery.startAfter(this.startMessages);
                    if (this.endMessages)
                        listenerQuery = listenerQuery.endAt(this.endMessages);

                    if (options.reset) this.messages = [];

                    messages.forEach((message) => {
                        const formattedMessage = this.formatMessage(message);
                        this.messages.unshift(formattedMessage);
                    });

                    const listener = listenerQuery.onSnapshot((snapshots) => {
                        this.listenMessages(snapshots);
                    });
                    this.listeners.push(listener);
                });
            },
            async listenMessages(messages) {
                messages.forEach((message) => {
                    const formattedMessage = this.formatMessage(message);
                    const messageIndex = this.messages.findIndex(
                        (m) => m._id === message.id
                    );

                    if (messageIndex === -1) {
                        this.messages = this.messages.concat([formattedMessage]);
                    } else {
                        this.$set(this.messages, messageIndex, formattedMessage);
                    }
                });
            },

            formatMessage(message) {
                let { senderId, userType, content, createdAt } = message.data();
                // set sender id to modified user id
                senderId = this.getModifiedUser({ _id: senderId, userType })._id;
                // show message as ours if userType equals admin (so all admin messges appears on the right)
                if (this.currentUser.userType === userType) {
                    senderId = this.currentUser._id;
                }

                return {
                    ...message.data(),
                    ...{
                        senderId: senderId,
                        _id: message.id,
                        content,
                        seconds: createdAt.seconds,
                        createdAt: parseTimestamp(createdAt, "HH:mm"),
                        date: parseTimestamp(createdAt, "DD MMMM YYYY"),
                        username: "",
                        seen: true,
                        distributed: true,
                    },
                };
            },

            async sendMessage({ content, roomId, file, replyMessage }) {
                console.log(replyMessage + file);

                // check if user exists in this room
                let currentUserExists = false;
                const originalCurrentUser = this.getOriginalUser(this.currentUser);
                const usersRef = this.roomsRef.doc(roomId).collection("users");
                const users = await usersRef.get();
                users.forEach((user) => {
                    if (
                        user.data()._id === originalCurrentUser._id &&
                        user.data().userType === originalCurrentUser.userType
                    ) {
                        currentUserExists = true;
                    }
                });

                if (!currentUserExists) {
                    // if not, add current user to chat
                    const addedUser = originalCurrentUser;
                    await usersRef
                        .doc(`${this.currentUser.userType}${this.currentUser._id}`)
                        .set(addedUser);
                }

                // send message
                const message = {
                    senderId: this.currentUser._id,
                    content,
                    createdAt: new Date(),
                    type: "text",
                    userType: this.currentUser.userType,
                };

                await this.roomsRef.doc(roomId).update({ updatedAt: new Date() });
                await this.messagesRef(roomId).add(message);
            },
            async storeAdminData() {
                const admin = {
                    _id: this.currentUser._id,
                    // appLanguage: this.currentUser.appLanguage,
                    fcmToken:   localStorage.getItem('fcm_token') ?? '',
                };
                // update admin data
                const conversationAdminsPath = this.conversationPath.replace(
                    "conversation",
                    "conversationAdmins"
                );
                const conversationAdminsRef = firestore.collection(
                    conversationAdminsPath
                );
                // add or update admin
                await conversationAdminsRef.doc("admin" + admin._id).set(admin);
            },
            getModifiedUser(user) {
                if (user._id.includes(user.userType)) {
                    return;
                }
                // make _id unique by adding userType before id (1 => admin1)
                const _id = user.userType + user._id;
                user._id = _id;
                return user;
            },
            getOriginalUser(user) {
                // return _id to how it's stored in firestore by removing userType from id (admin1 => 1)
                user._id = user._id.replace(user.userType, "");
                return user;
            },
            getConversationPath() {
                let app_id = localStorage.getItem('app_id');
                let country_id = localStorage.getItem('country');

                let path = `/apps/${app_id}/countries/${country_id}/conversation`;
                if (!path) {
                    console.log("NO CONVERSATION PATH FOUND, chat won't function!");
                    path = "conversation";
                }
                return path;
            },
            menuActionHandler({ action, roomId }) {
                switch (action.name) {
                    case "deleteRoom":
                        return this.deleteRoom(roomId);
                }
            },
            formatTimestamp(date, createdAt) {
                const timestampFormat = isSameDay(date, new Date())
                    ? "HH:mm"
                    : "DD/MM/YY";
                const result = parseTimestamp(createdAt, timestampFormat);
                return timestampFormat === "HH:mm" ? `Today, ${result}` : result;
            },
        },
    };
</script>

<style lang="scss" scoped>
    div {
        font-family: "Quicksand", sans-serif;
    }

    .new-rooms-banner {
        display: inline;
        width: 100%;
        padding: 15px;
        background: rgb(247, 247, 247);
        border-radius: 5px;
        border-style: solid;
        border-width: 2px;
        border-color: rgb(41, 41, 41);
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .new-rooms-text {
        display: inline;
        text-align: center;
        color: black;
    }

    .refresh-button {
        display: inline;
        margin-left: 20px;
        color: white;
        width: 30%;
        border: 2px solid #0084ff;
        background: #0084ff;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        padding: 7px 15px 7px 15px;
        margin-bottom: 5px;
    }
</style>

import firebase from 'firebase';
import firebaseConfig from "../config/firebase";

require('firebase/firestore');

const firebaseApp = firebase.initializeApp(firebaseConfig);
const firebaseDB = firebaseApp.database();


const firestore = firebaseApp.firestore();
const fcm = firebaseApp.messaging();
// const fcm = firebaseApp
export {
    firebase,
    firestore,
    firebaseApp,
    fcm,
    firebaseDB
}

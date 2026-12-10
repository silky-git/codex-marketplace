/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require("../../../../../resources/assets/js/bootstrap");

import Vue from "vue";

import DashboardPlugin from "../../../../../resources/assets/js/plugins/dashboard-plugin";

import Global from "../../../../../resources/assets/js/mixins/global";

import Form from "../../../../../resources/assets/js/plugins/form";
import BulkAction from "../../../../../resources/assets/js/plugins/bulk-action";

// Import the functions you need from the SDKs you need
import { initializeApp } from 'firebase/app';

import {getFirestore,
    onSnapshot,
    collection,
    collectionGroup,
    getDocs,
    doc,
    deleteDoc,
    setDoc,
    getDoc,
    addDoc,
    orderBy,
    query,
    where,
    limit
} from 'firebase/firestore';
// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

// Your web app's Firebase configuration
// For Firebase JS SDK v7.20.0 and later, measurementId is optional
const firebaseConfig = {
    apiKey: "AIzaSyDhrTpEoEzKs0pGfQSeLqrk2pGnVSifOro",
    authDomain: "marketplace-chat-6d414.firebaseapp.com",
    projectId: "marketplace-chat-6d414",
    storageBucket: "marketplace-chat-6d414.appspot.com",
    messagingSenderId: "837137745994",
    appId: "1:837137745994:web:db30a690c7c1a3796f3eb3",
    measurementId: "G-B667VF5YLN"
};

// Initialize Firebase
const firebase = initializeApp(firebaseConfig);
var db=getFirestore(firebase);


// plugin setup
Vue.use(DashboardPlugin);

const app = new Vue({
    el: "#main-body",

    mixins: [Global],

data() {
        return {
            messages:[],
            chats:[],
            sender_id:'',
            message:'',
            profile:{},
            vendor_id:'',
            room_id:'',
            receiver_name:'',
            sender_name:'',
            latest_message_id:'',
        }
    },
    mounted() {
        // this.setVendorId();
        // this.setRoomID();
        this.initPage();
    },
    methods: {
        async initPage(){
            this.sender_id=document.querySelector('meta[name="company_id"]').content;
            this.sender_name=document.querySelector('meta[name="company_name"]').content;
            const chat = query(collection(db, 'chatlist'), where('receiver_id', '==', this.sender_id));
            const querySnapshot = await getDocs(chat);

            const messages = onSnapshot(
                chat
                ,
                (snapshot)=>{
                    this.messages = snapshot.docs.map((doc)=>{
                        return {... doc.data() , id:doc.id}
                    })
                }
            );
           },


        async fetchChat(id){
            console.log(id)
            this.room_id=id;
            this.chats=[];
            this.setLastMassageId();
            const messages = onSnapshot(
                query(collection(db,'chats/'+ id +'/messages')
                    ,
                    orderBy('created_at','asc')
                )
                ,
                (snapshot)=>{
                    this.chats = snapshot.docs.map((doc)=>{
                        if (this.sender_id == doc.data().receiver_id){
                            this.vendor_id=doc.data().sender_id;
                            this.receiver_name=doc.data().sender_name;
                            this.receiver_id=doc.data().sender_id;
                        }else{
                            this.vendor_id=doc.data().receiver_id;
                            this.receiver_name=doc.data().receiver_name;
                            this.receiver_id=doc.data().receiver_id;
                        }

                        return {... doc.data() , id:doc.id}

                    })
                }
            );

        },


        async addNewMassage(){
            addDoc(collection(db,'chats/'+this.room_id+'/messages'),
                {
                    message:this.message,
                    sender_name:this.sender_name,
                    sender_id:this.sender_id,
                    created_at:Date.now(),
                    chat_id:this.room_id,
                    receiver_name:this.receiver_name,
                    receiver_id:this.receiver_id,
                }
            )


            setDoc(doc(db,'chatlist/'+this.latest_message_id),{
                last_message:this.message,
                sender_name:this.sender_name,
                sender_id:this.sender_id,
                created_at:Date.now(),
                chat_id:this.room_id,
                receiver_name:this.receiver_name,
                receiver_id:this.sender_id,
            });
            // let updateLatestMessage = {...this.client,latestMessage:this.$refs.newMessage.value}
            // delete updateLatestMessage.id;
            // setDoc(doc(db,'chats/'+this.client.id),updateLatestMessage);
            this.message = '';
        },
        async setLastMassageId(){
            const myCollectionRef = collection(db, "chatlist");

            const condition = where("chat_id", "==", this.room_id);

// Create the query with the condition
            const queryRef = query(myCollectionRef, condition);

// Get the first document matching the condition
            getDocs(queryRef)
                .then((querySnapshot) => {
                    // Check if there are any documents matching the condition
                    if (!querySnapshot.empty) {
                        // Get the first document
                        const firstDocument = querySnapshot.docs[0];
                        // Get the ID of the first document
                        const firstDocumentId = firstDocument.id;
                        this.latest_message_id=firstDocumentId;
                        console.log(this.room_id);
                        console.log(this.latest_message_id);
                    } else {
                        console.log("No documents matching the condition found");
                    }
                })
                .catch((error) => {
                    console.log("Error getting documents:", error);
                });
        }

    },
    created() {
    },
})

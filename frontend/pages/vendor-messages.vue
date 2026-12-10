<template>
    <main class="main">
        <nav class="breadcrumb-nav">
            <div class="container">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <nuxt-link to="/">{{ $t('Home') }}</nuxt-link>
                    </li>
                    <li class="breadcrumb-item active">
                        Customer Messages
                    </li>
                </ol>
            </div>
        </nav>

        <main class="content">
            <div class="container p-0">
                <h1 class="h3 mb-3">Customer Messages</h1>

                <div class="card">
                    <div class="row g-0">
                        <div class="col-12 col-lg-5 col-xl-3 border-right">
                            <div class="px-4 d-none d-md-block">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <!--                    <input type="text" class="form-control my-3" placeholder="Search...">-->
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <div v-for="message in messages" :key="message.id">
                                <a
                                    v-on:click="switchChat(message)"
                                    class="list-group-item list-group-item-action border-0"
                                    :class="{ active: message.chat_id === room_id }"
                                >
                                    <div class="d-flex align-items-start">
                                        <img
                                            :src="
                                                getCustomerImage(message.sender_id) ||
                                                    '/default-user.png'
                                            "
                                            class="rounded-circle mr-1"
                                            alt="Customer"
                                            width="40"
                                            height="40"
                                        />

                                        <div class="flex-grow-1 ml-3">
                                            {{ getCustomerName(message.sender_id) }}
                                            <p
                                                class="lead"
                                                v-text="message.last_message"
                                            ></p>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <hr class="d-block d-lg-none mt-1 mb-0" />
                        </div>
                        <div class="col-12 col-lg-7 col-xl-9">
                            <div
                                class="py-2 px-4 border-bottom d-none d-lg-block"
                            >
                                <div class="d-flex align-items-center py-1">
                                    <div></div>
                                </div>
                            </div>

                            <div class="position-relative">
                                <div
                                    class="d-flex align-items-center p-2 border-bottom bg-light"
                                    v-if="productId"
                                >
                                    <img
                                        v-if="productImage"
                                        :src="productImage"
                                        alt="Product"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;"
                                        class="mr-2"
                                    />
                                    <div>
                                        <div class="font-weight-bold">
                                            {{
                                                productName ||
                                                    'Product #' + productId
                                            }}
                                        </div>
                                        <small class="text-muted">
                                            Price: <CurrencySymbol />
                                            {{
                                                Number(productPrice).toFixed(2)
                                            }}
                                        </small>
                                    </div>
                                </div>

                                <div
                                    class="chat-messages p-4"
                                    v-for="chat in chats"
                                >
                                    <div
                                        class="chat-message-left pb-4"
                                        v-if="chat.sender_id != vendor_id"
                                    >
                                        <div>
                                            <img
                                                :src="
                                                    getCustomerImage(chat.sender_id) ||
                                                        '/default-user.png'
                                                "
                                                class="rounded-circle mr-1"
                                                alt="Customer"
                                                width="40"
                                                height="40"
                                            />
                                            <div
                                                class="text-muted small text-nowrap mt-2"
                                            >
                                                {{
                                                    new Date(
                                                        chat.created_at
                                                    ).toLocaleTimeString([], {
                                                        hour: '2-digit',
                                                        minute: '2-digit'
                                                    })
                                                }}
                                            </div>
                                        </div>
                                        <div
                                            class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3"
                                        >
                                            <div class="font-weight-bold mb-1">
                                                {{ chat.sender_name }}
                                            </div>
                                            {{ chat.message }}
                                        </div>
                                    </div>

                                    <div
                                        class="chat-message-right pb-4"
                                        v-if="chat.sender_id == vendor_id"
                                    >
                                        <div>
                                            <img
                                                :src="
                                                    vendor_image ||
                                                        '/default-vendor.png'
                                                "
                                                class="rounded-circle mr-1"
                                                alt="Me"
                                                width="40"
                                                height="40"
                                            />
                                            <div
                                                class="text-muted small text-nowrap mt-2"
                                            >
                                                {{
                                                    new Date(
                                                        chat.created_at
                                                    ).toLocaleTimeString([], {
                                                        hour: '2-digit',
                                                        minute: '2-digit'
                                                    })
                                                }}
                                            </div>
                                        </div>
                                        <div
                                            class="flex-shrink-1 bg-light rounded py-2 px-3 mr-3"
                                        >
                                            <div class="font-weight-bold mb-1">
                                                You
                                            </div>
                                            {{ chat.message }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-grow-0 py-3 px-4 border-top">
                                <div class="input-group">
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="Type your message"
                                        v-model="message"
                                        v-on:keyup.enter="sendMessage()"
                                    />
                                    <button
                                        class="btn btn-primary"
                                        v-on:click="sendMessage()"
                                    >
                                        Send
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </main>
</template>
<script type="module">
import { initializeApp } from 'firebase/app';

import {
    getFirestore,
    onSnapshot,
    collection,
    getDocs,
    doc,
    setDoc,
    addDoc,
    orderBy,
    query,
    where
} from 'firebase/firestore';
import Repository, { baseUrl } from '~/repositories/repository';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

// Firebase configuration
const firebaseConfig = {
  apiKey: "AIzaSyA2-qCLQ6cGIQBEvnE_d7oamNMB_1LpAbk",
  authDomain: "indeal-chat.firebaseapp.com",
  projectId: "indeal-chat",
  storageBucket: "indeal-chat.firebasestorage.app",
  messagingSenderId: "26910721460",
  appId: "1:26910721460:web:af8bc6b7be87abba275ee1"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
var db = getFirestore(app);

export default {
    components: {
        CurrencySymbol
    },
    middleware: 'route',

    data: function() {
        return {
            messages: [],
            chats: [],
            customers: [],
            vendor_id: localStorage.getItem('companyID'),
            customer_id: 0,
            message: '',
            room_id: '',
            latest_message_id: '',
            productImage: '',
            productName: '',
            productId: '',
            vendor_name: localStorage.getItem('CompanyName'),
            vendor_image: localStorage.getItem('imgUrlCompany') || '',
            productPrice: ''
        };
    },
    computed: {},

    created: function() {},

    methods: {
        async initPage() {
            // Fetch all conversations where vendor is receiver
            const allChatsQuery = query(
                collection(db, 'chatlist'),
                where('receiver_id', '==', this.vendor_id)
            );
            
            onSnapshot(allChatsQuery, snapshot => {
                this.messages = snapshot.docs.map(doc => {
                    return { ...doc.data(), id: doc.id };
                })
                .filter(msg => msg.last_message && msg.last_message !== '......' && msg.last_message !== '.....')
                .sort((a, b) => {
                    
                    if (a.chat_id === this.room_id) return -1;
                    if (b.chat_id === this.room_id) return 1;
                    
                    return b.created_at - a.created_at;
                });

                
                if (this.messages.length > 0 && !this.room_id) {
                    this.switchChat(this.messages[0]);
                }
            });
        },

        async fetchChat(id) {
            console.log(id);
            this.room_id = id;
            this.chats = [];
            const messages = onSnapshot(
                query(
                    collection(db, 'chats/' + id + '/messages'),
                    orderBy('created_at', 'asc')
                ),
                snapshot => {
                    this.chats = snapshot.docs
                        .map(doc => {
                            return { ...doc.data(), id: doc.id };
                        });
                }
            );
        },

        async sendMessage() {
            if (!this.message.trim()) return;

            addDoc(collection(db, 'chats/' + this.room_id + '/messages'), {
                message: this.message,
                sender_name: this.vendor_name,
                sender_id: this.vendor_id,
                created_at: Date.now(),
                chat_id: this.room_id,
                receiver_name: this.customer_name || 'Customer',
                receiver_id: this.customer_id,
                product_id: this.productId,
                product_name: this.productName,
                product_image: this.productImage,
                product_price: this.productPrice
            });

            
            setDoc(doc(db, 'chatlist', this.latest_message_id), {
                last_message: this.message,
                sender_name: this.customer_name || 'Customer',
                sender_id: this.customer_id,
                created_at: Date.now(),
                chat_id: this.room_id,
                receiver_name: this.vendor_name,
                receiver_id: this.vendor_id,
                product_id: this.productId,
                product_name: this.productName,
                product_image: this.productImage,
                product_price: this.productPrice
            });

            this.message = '';
        },

        getCustomerName(customerId) {
            const message = this.messages.find(m => m.sender_id == customerId);
            return message ? message.sender_name : 'Customer';
        },

        getCustomerImage(customerId) {
            // Could be enhanced to fetch from API
            return '/default-user.png';
        },

        switchChat(message) {
            this.customer_id = message.sender_id;
            this.customer_name = message.sender_name;
            this.productId = message.product_id;
            this.room_id = message.chat_id;
            
            
            this.productName = message.product_name || '';
            this.productImage = message.product_image || '';
            this.productPrice = message.product_price || '';
            
            this.setLastMessageId();
            this.fetchChat(message.chat_id);
        },

        setLastMessageId() {
            const myCollectionRef = collection(db, 'chatlist');
            const condition = where('chat_id', '==', this.room_id);
            const queryRef = query(myCollectionRef, condition);

            getDocs(queryRef)
                .then(querySnapshot => {
                    if (!querySnapshot.empty) {
                        const firstDocument = querySnapshot.docs[0];
                        const firstDocumentId = firstDocument.id;
                        this.latest_message_id = firstDocumentId;
                    } else {
                        console.log(
                            'No documents matching the condition found'
                        );
                    }
                })
                .catch(error => {
                    console.log('Error getting documents:', error);
                });
        }
    },

    async mounted() {
        await this.initPage();
    }
};
</script>

<style scoped>
body {
    margin-top: 20px;
}

.chat-online {
    color: #34ce57;
}

.chat-offline {
    color: #e4606d;
}

.chat-messages {
    display: flex;
    flex-direction: column;
    max-height: 800px;
    overflow-y: scroll;
}

.chat-message-left,
.chat-message-right {
    display: flex;
    flex-shrink: 0;
}

.chat-message-left {
    margin-right: auto;
}

.chat-message-right {
    flex-direction: row-reverse;
    margin-left: auto;
}
.py-3 {
    padding-top: 1rem !important;
    padding-bottom: 1rem !important;
}
.px-4 {
    padding-right: 1.5rem !important;
    padding-left: 1.5rem !important;
}
.flex-grow-0 {
    flex-grow: 0 !important;
}
.border-top {
    border-top: 1px solid #dee2e6 !important;
}

.list-group-item.active {
    background-color: #f0f0f0;
    border-left: 3px solid #021DA5;
}

.list-group-item {
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.list-group-item:hover {
    background-color: #f8f9fa;
}
</style>
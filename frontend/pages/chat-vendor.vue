<template>
    <main class="page">
        <!-- <nav class="breadcrumb-nav">
            <div class="container">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <nuxt-link to="/">{{ $t('Home') }}</nuxt-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ $t('chat') || 'Messages' }}
                    </li>
                </ol>
            </div>
        </nav> -->

        <div class="container-index">
            <div class="chat">
                <div class="card">
                    <div class="card__pad" style="border-bottom: 1px solid var(--border);">
                        <div style="font-weight: 900;">{{ $t('messages') || 'Messages' }}</div>
                        <div style="color: var(--sub); font-size: 12px; margin-top: 4px;">{{ $t('chatSub') || 'Chat with vendors' }}</div>
                    </div>
                    <div class="card__pad chatlist">
                        <div 
                            v-for="message in messages" 
                            :key="message.id" 
                            class="chatitem" 
                            :class="{ active: message.chat_id === room_id }" 
                            @click="switchChat(message)"
                        >
                            <div class="avatar">
                                <img 
                                    :src="getVendorImage(message.receiver_id) || '/default-vendor.png'" 
                                    :alt="getVendorName(message.receiver_id)"
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                                />
                            </div>
                            <div class="chatmeta">
                                <h4>{{ getVendorName(message.receiver_id) }}</h4>
                                <p>{{ message.last_message }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card conversation">
                    <div class="convhead">
                        <div>
                            <h3>{{ vendor_name || 'Vendor' }}</h3>
                            <p style="margin: 4px 0 0; color: var(--sub); font-size: 12px;">
                                {{ $t('product') || 'Context' }}: {{ productName }}
                            </p>
                        </div>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <nuxt-link 
                                :to="`/pages/vendor-store?vendor=${vendor_id}`" 
                                class="btn btn--secondary btn--sm"
                            >
                                {{ $t('viewVendor') || 'Vendors' }}
                            </nuxt-link>
                            <nuxt-link 
                                :to="`/pages/rfq`" 
                                class="btn btn--primary btn--sm"
                            >
                                {{ $t('rfq') || 'RFQ' }}
                            </nuxt-link>
                        </div>
                    </div>

                    <div class="convbody" ref="chatScroll">
                        <div 
                            v-for="chat in chats" 
                            :key="chat.id" 
                            class="bubble" 
                            :class="{ me: chat.sender_id == sender_id }"
                        >
                            <!-- <div style="font-weight: 900; margin-bottom: 4px; font-size: 12px;">
                                {{ chat.sender_id == sender_id ? 'You' : getVendorName(vendor_id) }}
                            </div> -->
                            {{ chat.message }}
                            <small style="display: block; margin-top: 4px; opacity: 0.7;">
                                {{ new Date(chat.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}
                            </small>
                        </div>
                    </div>

                    <div class="convfoot">
                        <input 
                            v-model="message" 
                            :placeholder="$t('typeMessage') || 'Type your message...'" 
                            @keydown.enter="addNewMassage"
                            class="conv-input"
                        />
                        <button class="btn btn--primary" @click="addNewMassage">{{ $t('send') || 'Send' }}</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>
<script type="module">
// Import the functions you need from the SDKs you need
import { initializeApp } from 'firebase/app';

import {
    getFirestore,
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
import Repository, { baseUrl, publicApiUrl } from '~/repositories/repository.js';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';
// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

// Your web app's Firebase configuration
// For Firebase JS SDK v7.20.0 and later, measurementId is optional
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

    data: function() {
        return {
            messages: [],
            chats: [],
            vendors: [],
            sender_id: localStorage.getItem('companyID'),
            message: '',
            profile: {},
            vendor_id: 0,
            room_id: '',
            latest_message_id: '',
            productImage: '',
            productName: '',
            vendor_name: '',
            vendor_image: '',
            user_image: localStorage.getItem('profile_image') || '',
            productPrice: ''
        };
    },
    computed: {},

    created: function() {},

    methods: {
        async initPage() {
            // Fetch vendors first
            await this.fetchAllVendors();
            
            // Check if current chat exists
            const chat = query(
                collection(db, 'chatlist'),
                where('chat_id', '==', this.room_id)
            );
            const querySnapshot = await getDocs(chat);
            if (querySnapshot.empty) {
                addDoc(collection(db, 'chatlist'), {
                    last_message: '......',
                    sender_name: localStorage.getItem('CompanyName'),
                    sender_id: this.sender_id,
                    created_at: Date.now(),
                    chat_id: this.room_id,
                    receiver_name: this.receiver_name || 'Vendor',
                    receiver_id: this.vendor_id,
                    product_id: this.product_id,
                    product_name: this.productName,
                    product_image: this.productImage,
                    product_price: this.productPrice
                });
                addDoc(collection(db, 'chats/' + this.room_id + '/messages'), {
                    message: '.....',
                    sender_name: localStorage.getItem('CompanyName'),
                    sender_id: this.sender_id,
                    created_at: Date.now(),
                    chat_id: this.room_id,
                    receiver_name: this.receiver_name || 'Vendor',
                    receiver_id: this.vendor_id,
                    product_id: this.product_id,
                    product_name: this.productName,
                    product_image: this.productImage,
                    product_price: this.productPrice
                });
            }

            this.setLastMassageId();

            // Fetch all conversations for this user
            const allChatsQuery = query(
                collection(db, 'chatlist'),
                where('sender_id', '==', this.sender_id)
            );
            
            onSnapshot(allChatsQuery, snapshot => {
                this.messages = snapshot.docs.map(doc => {
                    return { ...doc.data(), id: doc.id };
                })
                .filter(msg => msg.last_message && msg.last_message !== '......' && msg.last_message !== '.....')
                .sort((a, b) => {
                    // Put active conversation on top
                    if (a.chat_id === this.room_id) return -1;
                    if (b.chat_id === this.room_id) return 1;
                    // Then sort by timestamp
                    return b.created_at - a.created_at;
                });
            });

            this.fetchChat(this.room_id);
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

        async addNewMassage() {
            addDoc(collection(db, 'chats/' + this.room_id + '/messages'), {
                message: this.message,
                sender_name: localStorage.getItem('CompanyName'),
                sender_id: this.sender_id,
                created_at: Date.now(),
                chat_id: this.room_id,
                receiver_name: this.receiver_name || 'Vendor',
                receiver_id: this.vendor_id,
                product_id: this.product_id,
                product_name: this.productName,
                product_image: this.productImage,
                product_price: this.productPrice
            });

            // let updateLatestMessage = {...this.client,latestMessage:this.$refs.newMessage.value}
            // delete updateLatestMessage.id;
            setDoc(doc(db, 'chatlist', this.latest_message_id), {
                last_message: this.message,
                sender_name: localStorage.getItem('CompanyName'),
                sender_id: this.sender_id,
                created_at: Date.now(),
                chat_id: this.room_id,
                receiver_name: this.receiver_name || 'Vendor',
                receiver_id: this.vendor_id,
                product_id: this.product_id,
                product_name: this.productName,
                product_image: this.productImage,
                product_price: this.productPrice
            });

            this.message = '';
        },

        async fetchAllVendors() {
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/vendors`
                );
                this.vendors = response.data.data.vendors || [];
            } catch (error) {
                console.error('Failed to fetch vendors:', error);
            }
        },

        async fetchVendorProfile() {
            const matched = this.vendors.find(v => v.id == this.vendor_id);
            if (matched) {
                this.vendor_name = matched.name;
                this.vendor_image = matched.image;
            } else {
                console.warn('Vendor not found for ID:', this.vendor_id);
            }
        },

        getVendorName(vendorId) {
            const vendor = this.vendors.find(v => v.id == vendorId);
            return vendor ? vendor.name : 'Vendor';
        },

        getVendorImage(vendorId) {
            const vendor = this.vendors.find(v => v.id == vendorId);
            return vendor ? vendor.image : '/default-vendor.png';
        },

        switchChat(message) {
            this.vendor_id = message.receiver_id;
            this.product_id = message.product_id;
            this.room_id = message.chat_id;
            this.productName = message.product_name;
            this.productImage = message.product_image;
            this.productPrice = message.product_price;
            this.fetchVendorProfile();
            this.setLastMassageId();
            this.fetchChat(message.chat_id);
        },

        setVendorId() {
            let urlParams = new URLSearchParams(window.location.search);

            // Log checks
            console.log('Has vendor_id:', urlParams.has('vendor_id'));
            console.log('Vendor ID:', urlParams.get('vendor_id'));

            console.log('Has product_id:', urlParams.has('product_id'));
            console.log('Product ID:', urlParams.get('product_id'));

            console.log('Has product_name:', urlParams.has('product_name'));
            console.log('Product Name:', urlParams.get('product_name'));

            console.log('Has product_image:', urlParams.has('product_image'));
            console.log('Product Image:', urlParams.get('product_image'));

            console.log('Has product_price:', urlParams.has('product_price'));
            console.log('Product price:', urlParams.get('product_price'));

            // Assign actual values
            this.vendor_id = urlParams.get('vendor_id');
            this.product_id = urlParams.get('product_id');
            this.productName = decodeURIComponent(
                urlParams.get('product_name') || ''
            );
            this.productImage = decodeURIComponent(
                urlParams.get('product_image') || ''
            );
            this.productPrice = urlParams.get('product_price') || '';
        },

        setRoomID() {
            // Include product_id to create separate chats for each product
            if (this.sender_id > this.vendor_id) {
                this.room_id = this.vendor_id + '_' + this.sender_id + '_' + this.product_id;
            } else {
                this.room_id = this.sender_id + '_' + this.vendor_id + '_' + this.product_id;
            }
        },
        setLastMassageId() {
            const myCollectionRef = collection(db, 'chatlist');

            const condition = where('chat_id', '==', this.room_id);

            // Create the query with the condition
            const queryRef = query(myCollectionRef, condition);

            // Get the first document matching the condition
            getDocs(queryRef)
                .then(querySnapshot => {
                    // Check if there are any documents matching the condition
                    if (!querySnapshot.empty) {
                        // Get the first document
                        const firstDocument = querySnapshot.docs[0];
                        // Get the ID of the first document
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
        this.setVendorId();
        this.setRoomID();
        await this.initPage();
        this.fetchVendorProfile();
    }
};
</script>

<style scoped>
.page {
    padding: 24px 0;
}

.chat {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 20px;
    min-height: 600px;
}

.card {
    background: #FFFFFF;
    border: 1px solid var(--border);
    border-radius: 20px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    display: flex;
    flex-direction: column;
}

.card__pad {
    padding: 18px;
}

.chatlist {
    flex: 1;
    overflow-y: auto;
    padding: 0;
    margin: 15px;
}

.chatitem {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    padding: 12px 18px;
    cursor: pointer;
    transition: all 0.2s;
    border-bottom: 1px solid var(--border);
}

.chatitem:hover {
    background: var(--muted);
}

.chatitem.active {
    background: #EEF2FF;
    border-left: 3px solid #245BFF;
}

.avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--muted);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
    font-weight: 900;
    color: rgba(17, 24, 39, 0.45);
}

.chatmeta {
    flex: 1;
    min-width: 0;
}

.chatmeta h4 {
    margin: 0;
    font-size: 14px;
    font-weight: 900;
    color: var(--text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chatmeta p {
    margin: 4px 0 0;
    font-size: 12px;
    color: var(--sub);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.conversation {
    display: flex;
    flex-direction: column;
}

.convhead {
    padding: 18px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.convhead h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 900;
    color: var(--text);
}

.convbody {
    flex: 1;
    overflow-y: auto;
    padding: 24px 18px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
}

.bubble {
    display: flex;
    flex-direction: column;
    padding: 14px 16px;
    border-radius: 14px;
    max-width: 75%;
    word-wrap: break-word;
    background: #fff;
    color: var(--text);
    font-size: 13px;
    line-height: 1.6;
}

.bubble small {
    margin-top: 8px;
    font-size: 11px;
    opacity: 0.7;
}

.bubble.me {
    align-self: flex-end;
    background: #EEF2FF;
    color: var(--text);
    max-width: 75%;
}

.convfoot {
    padding: 18px;
    border-top: 1px solid var(--border);
    display: flex;
    gap: 10px;
}

.conv-input {
    flex: 1;
    padding: 12px 14px;
    border: 1px solid var(--border);
    border-radius: 12px;
    font-size: 13px;
    font-family: inherit;
    color: var(--text);
    background: #FFFFFF;
}

.conv-input::placeholder {
    color: #9CA3AF;
}

.conv-input:focus {
    outline: none;
    border-color: #245BFF;
    box-shadow: 0 0 0 3px rgba(36, 91, 255, 0.1);
}

.btn {
    height: 40px;
    padding: 0 16px;
    border-radius: 12px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-weight: 800;
    font-size: 13px;
    transition: all 0.2s;
    font-family: inherit;
    white-space: nowrap;
}

.btn--primary {
    background: #29265f;
    color: #fff;
}

.btn--primary:hover {
    background: #29265f;
}

.btn--secondary {
    border: 1px solid rgba(62, 60, 111, 0.35);
    color: #29265f;
    background: #fff;
}

.btn--secondary:hover {
    background: #EEF2FF;
}

.btn--sm {
    height: 36px;
    font-size: 12px;
    padding: 0 12px;
}

@media (max-width: 768px) {
    .chat {
        grid-template-columns: 1fr;
    }
    
    .chatlist {
        max-height: 200px;
    }
    
    .bubble {
        max-width: 90%;
    }
}
</style>
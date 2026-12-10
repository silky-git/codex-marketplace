<template>
    <main class="page">
        <div class="container-index">
            <div class="chat">
                <div class="card">
                    <div
                        class="card__pad"
                        style="border-bottom: 1px solid var(--border);"
                    >
                        <div style="font-weight: 900;">
                            {{ $t('messages') || 'Messages' }}
                        </div>
                        <div
                            style="color: var(--sub); font-size: 12px; margin-top: 4px;"
                        >
                            {{
                                isVendor
                                    ? $t('chatSub') || 'Messages from merchants'
                                    : $t('chatSub') || 'Chat with vendors'
                            }}
                        </div>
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
                                    :src="getOtherPartyImage(message)"
                                    :alt="getOtherPartyName(message)"
                                    style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                                />
                            </div>
                            <div class="chatmeta">
                                <h4>{{ getOtherPartyName(message) }}</h4>
                                <p>{{ message.last_message }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card conversation">
                    <div class="convhead">
                        <div>
                            <h3>
                                {{
                                    otherPartyName ||
                                        (isVendor ? 'Merchant' : 'Vendor')
                                }}
                            </h3>
                            <p
                                style="margin: 4px 0 0; color: var(--sub); font-size: 12px;"
                            >
                                {{ $t('product') || 'Context' }}:
                                {{ productName }}
                            </p>
                        </div>
                        <div
                            v-if="!isVendor"
                            style="display: flex; gap: 10px; flex-wrap: wrap;"
                        >
                            <nuxt-link
                                :to="
                                    `/pages/vendor-store?vendor=${otherPartyId}`
                                "
                                class="btn btn--secondary btn--sm"
                            >
                                {{ $t('viewVendor') || 'View Store' }}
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
                            :class="{ me: chat.sender_id == currentUserId }"
                        >
                            {{ chat.message }}
                            <small
                                style="display: block; margin-top: 4px; opacity: 0.7;"
                            >
                                {{
                                    new Date(
                                        chat.created_at
                                    ).toLocaleTimeString([], {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    })
                                }}
                            </small>
                        </div>
                    </div>

                    <div class="convfoot">
                        <input
                            v-model="message"
                            :placeholder="
                                $t('typeMessage') || 'Type your message...'
                            "
                            @keydown.enter="sendMessage"
                            class="conv-input"
                        />
                        <button class="btn btn--primary" @click="sendMessage">
                            {{ $t('send') || 'Send' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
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
import Repository, { publicApiUrl } from '~/repositories/repository.js';
import CurrencySymbol from '~/components/elements/CurrencySymbol.vue';

const firebaseConfig = {
    apiKey: 'AIzaSyA2-qCLQ6cGIQBEvnE_d7oamNMB_1LpAbk',
    authDomain: 'indeal-chat.firebaseapp.com',
    projectId: 'indeal-chat',
    storageBucket: 'indeal-chat.firebasestorage.app',
    messagingSenderId: '26910721460',
    appId: '1:26910721460:web:af8bc6b7be87abba275ee1'
};

const app = initializeApp(firebaseConfig);
const db = getFirestore(app);

export default {
    components: {
        CurrencySymbol
    },

    data() {
        return {
            messages: [],
            chats: [],
            allParties: [],
            currentUserId: Number(localStorage.getItem('companyID')) || 0,
            currentUserName: localStorage.getItem('CompanyName'),
            currentUserImage: '',
            isVendor: localStorage.getItem('companyType') === 'vendor',

            message: '',
            otherPartyId: 0,
            otherPartyName: '',
            otherPartyImage: '',
            room_id: '',
            latest_message_id: '',

            productImage: '',
            productName: '',
            productId: '',
            productPrice: ''
        };
    },

    computed: {},

    methods: {
        async initPage() {
            // Set current user image based on type
            this.currentUserImage = this.isVendor
                ? localStorage.getItem('imgUrlCompany') || '/default-vendor.png'
                : localStorage.getItem('profile_image') || '/default-user.png';

            // Fetch vendors/merchants data for lookups
            await this.fetchAllParties();

            // Build query based on user type
            const filterField = this.isVendor ? 'receiver_id' : 'sender_id';
            const allChatsQuery = query(
                collection(db, 'chatlist'),
                where(filterField, '==', this.currentUserId)
            );

            onSnapshot(allChatsQuery, snapshot => {
                this.messages = snapshot.docs
                    .map(doc => {
                        return { ...doc.data(), id: doc.id };
                    })
                    .filter(
                        msg =>
                            msg.last_message &&
                            msg.last_message !== '......' &&
                            msg.last_message !== '.....'
                    )
                    .sort((a, b) => {
                        if (a.chat_id === this.room_id) return -1;
                        if (b.chat_id === this.room_id) return 1;
                        return b.created_at - a.created_at;
                    });

                // Auto-select first conversation if none selected yet
                if (this.messages.length > 0 && !this.room_id) {
                    this.switchChat(this.messages[0]);
                }
            });
        },

        async fetchAllParties() {
            try {
                const response = await Repository.get(
                    `${publicApiUrl}/api/marketplace/vendors`
                );
                this.allParties = response.data.data.vendors || [];
            } catch (error) {
                console.error('Failed to fetch parties:', error);
            }
        },

        async fetchChat(id) {
            this.room_id = id;
            this.chats = [];
            onSnapshot(
                query(
                    collection(db, 'chats/' + id + '/messages'),
                    orderBy('created_at', 'asc')
                ),
                snapshot => {
                    this.chats = snapshot.docs.map(doc => {
                        return { ...doc.data(), id: doc.id };
                    });
                }
            );
        },

        async sendMessage() {
            if (!this.message.trim()) return;

            const messagePayload = {
                message: this.message,
                sender_name: this.currentUserName,
                sender_id: Number(this.currentUserId),
                created_at: Date.now(),
                chat_id: this.room_id,
                receiver_name: this.otherPartyName,
                receiver_id: Number(this.otherPartyId),
                product_id: this.productId,
                product_name: this.productName,
                product_image: this.productImage,
                product_price: this.productPrice
            };

            // Add to messages subcollection
            addDoc(
                collection(db, 'chats/' + this.room_id + '/messages'),
                messagePayload
            );

            // CRITICAL: Always maintain the same chatlist structure (merchant as sender, vendor as receiver)
            // This ensures both merchants (query by sender_id) and vendors (query by receiver_id) see the conversation
            // Determine who is the merchant and who is the vendor
            let merchantId, merchantName, vendorId, vendorName;

            if (this.isVendor) {
                // Current user is vendor, other party is merchant
                merchantId = Number(this.otherPartyId);
                merchantName = this.otherPartyName;
                vendorId = Number(this.currentUserId);
                vendorName = this.currentUserName;
            } else {
                // Current user is merchant, other party is vendor
                merchantId = Number(this.currentUserId);
                merchantName = this.currentUserName;
                vendorId = Number(this.otherPartyId);
                vendorName = this.otherPartyName;
            }

            const chatlistData = {
                last_message: this.message,
                sender_name: merchantName,
                sender_id: merchantId,
                created_at: Date.now(),
                chat_id: this.room_id,
                receiver_name: vendorName,
                receiver_id: vendorId,
                product_id: this.productId,
                product_name: this.productName,
                product_image: this.productImage,
                product_price: this.productPrice
            };

            // If latest_message_id exists, update it. Otherwise, create new chatlist document
            if (this.latest_message_id) {
                setDoc(
                    doc(db, 'chatlist', this.latest_message_id),
                    chatlistData
                );
            } else {
                // Create new chatlist document and store its ID
                const docRef = await addDoc(
                    collection(db, 'chatlist'),
                    chatlistData
                );
                this.latest_message_id = docRef.id;
            }

            this.message = '';
        },

        getOtherPartyName(message) {
            if (this.isVendor) {
                // For vendors: use sender_name (merchant's company name) from the message
                return message.sender_name || 'Merchant';
            } else {
                // For merchants: try to lookup vendor from allParties, fallback to receiver_name
                const party = this.allParties.find(
                    p => p.id == message.receiver_id
                );
                return party ? party.name : message.receiver_name || 'Vendor';
            }
        },

        getOtherPartyImage(message) {
            const partyId = this.isVendor
                ? message.sender_id
                : message.receiver_id;
            const party = this.allParties.find(p => p.id == partyId);
            return party
                ? party.image
                : this.isVendor
                ? '/default-user.png'
                : '/default-vendor.png';
        },

        switchChat(message) {
            if (this.isVendor) {
                this.otherPartyId = Number(message.sender_id);
            } else {
                this.otherPartyId = Number(message.receiver_id);
            }

            // Get party name from allParties array for accurate company name
            const party = this.allParties.find(p => p.id == this.otherPartyId);
            this.otherPartyName = party
                ? party.name
                : this.isVendor
                ? message.sender_name || 'Merchant'
                : 'Vendor';

            this.productId = message.product_id;
            this.room_id = message.chat_id;
            this.productName = message.product_name;
            this.productImage = message.product_image;
            this.productPrice = message.product_price;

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
        },

        parseQueryParams() {
            const urlParams = new URLSearchParams(window.location.search);
            const vendorId = urlParams.get('vendor_id');
            const vendorName = urlParams.get('vendor_name');
            const productId = urlParams.get('product_id');
            const productName = urlParams.get('product_name');
            const productImage = urlParams.get('product_image');
            const productPrice = urlParams.get('product_price');

            return {
                vendorId,
                vendorName: vendorName ? decodeURIComponent(vendorName) : '',
                productId,
                productName: productName ? decodeURIComponent(productName) : '',
                productImage: productImage
                    ? decodeURIComponent(productImage)
                    : '',
                productPrice
            };
        },

        initializeConversationFromProduct() {
            const params = this.parseQueryParams();

            if (!params.vendorId) return false;

            this.otherPartyId = Number(params.vendorId);
            this.productId = params.productId || '';
            this.productName = params.productName || '';
            this.productImage = params.productImage || '';
            this.productPrice = params.productPrice || '';

            // Use vendor name from URL params if provided, otherwise lookup from allParties
            if (params.vendorName) {
                this.otherPartyName = params.vendorName;
            } else {
                const vendor = this.allParties.find(p => p.id == this.otherPartyId);
                this.otherPartyName = vendor ? vendor.name : 'Vendor';
            }

            // Set room ID - ensure consistent ordering for both merchant and vendor
            const merchantId = Number(localStorage.getItem('companyID'));
            const vendorId = this.otherPartyId;

            // For conversations without products, use '0' as product_id
            const prodId = this.productId || '0';

            if (merchantId > vendorId) {
                this.room_id =
                    vendorId + '_' + merchantId + '_' + prodId;
            } else {
                this.room_id =
                    merchantId + '_' + vendorId + '_' + prodId;
            }

            return true;
        }
    },

    async mounted() {
        await this.initPage();

        // Check if coming from product page with query parameters
        await this.$nextTick();
        if (this.initializeConversationFromProduct()) {
            this.setLastMessageId();
            this.fetchChat(this.room_id);
        }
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
    background: #ffffff;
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
    background: #eef2ff;
    border-left: 3px solid #245bff;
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
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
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
    background: #eef2ff;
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
    background: #ffffff;
}

.conv-input::placeholder {
    color: #9ca3af;
}

.conv-input:focus {
    outline: none;
    border-color: #245bff;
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
    background: #eef2ff;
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

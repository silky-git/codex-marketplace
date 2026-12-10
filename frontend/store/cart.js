import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';

// Helper functions for guest cart management
const GUEST_CART_KEY = 'guest_cart';

const getGuestCart = () => {
    try {
        const cart = localStorage.getItem(GUEST_CART_KEY);
        return cart
            ? JSON.parse(cart)
            : { items: [], subtotal: 0, total: 0, item_count: 0 };
    } catch (error) {
        console.error('Error reading guest cart:', error);
        return { items: [], subtotal: 0, total: 0, item_count: 0 };
    }
};

const saveGuestCart = cart => {
    try {
        localStorage.setItem(GUEST_CART_KEY, JSON.stringify(cart));
    } catch (error) {
        console.error('Error saving guest cart:', error);
    }
};

const calculateGuestCartTotals = items => {
    const subtotal = items.reduce((sum, item) => {
        const price = item.sale_price || item.price || 0;
        return sum + price * item.quantity;
    }, 0);

    return {
        items,
        subtotal: subtotal,
        discount: 0,
        shipping: 0,
        tax: 0,
        total: subtotal,
        item_count: items.reduce((sum, item) => sum + item.quantity, 0)
    };
};

const isAuthenticated = () => {
    try {
        return !!localStorage.getItem('token');
    } catch (error) {
        return false;
    }
};

const state = function() {
    return {
        data: {
            items: [],
            subtotal: 0,
            discount: 0,
            shipping: 0,
            tax: 0,
            total: 0,
            item_count: 0
        }
    };
};
const getters = {
    cartList: state => state.data.items || [],
    getSubtotal: state => state.data.subtotal || 0,
    getDiscount: state => state.data.discount || 0,
    getShipping: state => state.data.shipping || 0,
    getTax: state => state.data.tax || 0,
    getTotal: state => state.data.total || 0,
    getQty: state => state.data.item_count || 0
};
const mutations = {
    setCart: (state, data) => (state.data = data),
    setCartQyt: state => ((state.data.item_count = 0), (state.data.items = []))
};
const actions = {
    fetchCart({ commit }) {
        // If user is authenticated, fetch from server
        if (isAuthenticated()) {
            Repository.get(`${baseUrl}/api/marketplace/cart`)
                .then(response => {
                    commit('setCart', response.data.data);
                })
                .catch(error => ({ error: JSON.stringify(error) }));
        } else {
            // If guest, load from localStorage
            const guestCart = getGuestCart();
            const cartData = calculateGuestCartTotals(guestCart.items);
            commit('setCart', cartData);
        }
    },
    addToCart({ commit, dispatch }, { product, quantity, qty, addressId }) {
        const itemQuantity = quantity || qty || 1;

        // If user is authenticated, use API
        if (isAuthenticated()) {
            let data = new FormData();
            data.append('item_id', product.id);
            data.append('item_quantity', itemQuantity);
            if (addressId) {
                data.append('address_id', addressId);
            }

            return Repository.post(
                `${baseUrl}/api/marketplace/cart`,
                data
            ).then(response => {
                if (response.data && response.data.data) {
                    commit('setCart', response.data.data);
                }
                return response;
            });
        } else {
            // Guest user - add to localStorage
            const guestCart = getGuestCart();
            const existingItemIndex = guestCart.items.findIndex(
                item => item.id === product.id
            );

            if (existingItemIndex > -1) {
                // Update quantity of existing item
                const minQty = product.moq || product.minimum_quantity || 1;
                const maxQty = product.maximum_quantity || product.stock || 999;
                let newQuantity =
                    guestCart.items[existingItemIndex].quantity + itemQuantity;

                if (newQuantity > maxQty) {
                    newQuantity = maxQty;
                }

                guestCart.items[existingItemIndex].quantity = newQuantity;
            } else {
                // Add new item
                guestCart.items.push({
                    id: product.id,
                    name: product.name,
                    picture: product.picture,
                    price: product.price,
                    sale_price: product.sale_price,
                    quantity: itemQuantity,
                    moq: product.moq || product.minimum_quantity,
                    minimum_quantity: product.minimum_quantity || product.moq,
                    maximum_quantity: product.maximum_quantity,
                    stock: product.stock,
                    company_name: product.company_name,
                    unit: product.unit
                });
            }

            const cartData = calculateGuestCartTotals(guestCart.items);
            saveGuestCart(cartData);
            commit('setCart', cartData);

            return Promise.resolve({ success: true, data: { data: cartData } });
        }
    },
    updateCart({ commit }, cartItems) {
        // If user is authenticated, use API
        if (isAuthenticated()) {
            let data = new FormData();

            for (let i = 0; i < cartItems.length; i++) {
                data.append('items[' + i + '][item_id]', cartItems[i].id);
                data.append(
                    'items[' + i + '][item_quantity]',
                    cartItems[i].quantity
                );
            }

            return Repository.post(
                `${baseUrl}/api/marketplace/cart/update-cart-products`,
                data
            )
                .then(response => {
                    if (response.data && response.data.data) {
                        commit('setCart', response.data.data);
                    }
                    return response;
                })
                .catch(error => {
                    console.error('Cart update error:', error);
                    throw error;
                });
        } else {
            // Guest user - update localStorage
            const guestCart = getGuestCart();

            // Preserve all existing fields from cartItems
            guestCart.items = cartItems.map(item => ({
                ...item, // Preserve all existing fields
                quantity: parseInt(item.quantity) || 1 // Ensure quantity is a number
            }));

            const cartData = calculateGuestCartTotals(guestCart.items);
            saveGuestCart(cartData);
            commit('setCart', cartData);

            return Promise.resolve({ success: true, data: cartData });
        }
    },
    deleteItem({ commit, dispatch }, product) {
        // If user is authenticated, use API
        if (isAuthenticated()) {
            return Repository.delete(
                `${baseUrl}/api/marketplace/cart/${product.id}`
            ).then(() => {
                dispatch('fetchCart');
            });
        } else {
            // Guest user - remove from localStorage
            const guestCart = getGuestCart();
            guestCart.items = guestCart.items.filter(
                item => item.id !== product.id
            );

            const cartData = calculateGuestCartTotals(guestCart.items);
            saveGuestCart(cartData);
            commit('setCart', cartData);

            return Promise.resolve({ success: true });
        }
    },
    CartZero({ commit }) {
        commit('setCartQyt');
        // Also clear guest cart
        if (!isAuthenticated()) {
            localStorage.removeItem(GUEST_CART_KEY);
        }
    },
    // Sync guest cart to server after login
    async syncGuestCartToServer({ commit, dispatch }) {
        // Read guest cart BEFORE checking authentication
        // because we need this data even after token is set
        const guestCartData = localStorage.getItem(GUEST_CART_KEY);

        if (!guestCartData) {
            console.log('No guest cart to sync');
            return Promise.resolve();
        }

        let guestCart;
        try {
            guestCart = JSON.parse(guestCartData);
        } catch (error) {
            console.error('Error parsing guest cart:', error);
            return Promise.resolve();
        }

        if (!guestCart.items || guestCart.items.length === 0) {
            console.log('Guest cart is empty');
            return Promise.resolve();
        }

        if (!isAuthenticated()) {
            console.log('User not authenticated, cannot sync');
            return Promise.resolve();
        }

        console.log('Syncing guest cart items:', guestCart.items.length);
        console.log(
            'Auth check - Token exists:',
            !!localStorage.getItem('token')
        );
        console.log('CompanyID:', localStorage.getItem('companyID'));

        // Add each guest cart item to server cart
        const promises = guestCart.items.map(item => {
            let data = new FormData();
            data.append('item_id', item.id);
            data.append('item_quantity', item.quantity);

            console.log(
                `Syncing: ${item.name} (ID: ${item.id}, Qty: ${item.quantity})`
            );

            return Repository.post('/api/marketplace/cart', data)
                .then(response => {
                    console.log('✓ Successfully synced:', item.name);
                    return response;
                })
                .catch(error => {
                    console.error('✗ Failed to sync:', item.name);
                    console.error(
                        'Error details:',
                        error.response?.data || error.message
                    );
                    // Return error object to track failed items
                    return {
                        failed: true,
                        item: item,
                        error: error.response?.data
                    };
                });
        });

        return Promise.all(promises)
            .then(results => {
                // Count successful and failed syncs
                const failed = results.filter(r => r && r.failed);
                const succeeded = results.filter(r => r && !r.failed);

                console.log(
                    `Sync complete: ${succeeded.length} succeeded, ${failed.length} failed`
                );

                if (failed.length > 0) {
                    console.warn(
                        'Failed items:',
                        failed.map(f => f.item.name)
                    );
                    // Keep failed items in guest cart for retry
                    const failedCart = {
                        items: failed.map(f => f.item)
                    };
                    const failedCartData = calculateGuestCartTotals(
                        failedCart.items
                    );
                    saveGuestCart(failedCartData);
                    console.log(
                        'Kept failed items in guest cart for later retry'
                    );
                } else {
                    // Only clear guest cart if all items synced successfully
                    console.log(
                        'All items synced successfully, clearing guest cart'
                    );
                    localStorage.removeItem(GUEST_CART_KEY);
                }

                // Fetch updated cart from server
                return dispatch('fetchCart');
            })
            .catch(error => {
                console.error('Error syncing guest cart:', error);
                // Don't clear guest cart on error
                throw error;
            });
    }
};

export default {
    namespaced: true,
    name: 'cart',
    state,
    getters,
    actions,
    mutations
};

import Repository, {
    baseUrl,
    publicApiUrl
} from '~/repositories/repository.js';
const state = {
    addresses: []
};

const getters = {
    getAddresses: state => state.addresses
};

const mutations = {
    setAddress: (state, addresses) => (state.addresses = addresses)
};

const actions = {
    fetchAddresses({ commit }) {
        return Repository.get(`${baseUrl}/api/marketplace/addresses`)
            .then(response => {
                commit('setAddress', response.data.data);
                return response;
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    },

    CreateAddress(
        { commit },
        { phone, address, city_name, country_name, zip_code, state, type }
    ) {
        let data = new FormData();
        data.append('phone', phone);
        data.append('address', address);
        data.append('city_name', city_name);
        data.append('country_name', country_name);
        data.append('zip_code', zip_code);
        data.append('state', state);
        data.append('type', type);

        return Repository.post(`${baseUrl}/api/marketplace/addresses`, data)
            .then(response => {
                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 1500
                });
                this._vm.$vToastify.success('Address created successfully');
                return response;
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    },

    UpdateAddress(
        { commit },
        { id, phone, address, city_name, country_name, zip_code, state, type }
    ) {
        let data = new FormData();
        data.append('phone', phone);
        data.append('address', address);
        data.append('city_name', city_name);
        data.append('country_name', country_name);
        data.append('zip_code', zip_code);
        data.append('state', state);
        data.append('type', type);

        return Repository.post(
            `${baseUrl}/api/marketplace/addresses/${id}?_method=put`,
            data
        )
            .then(response => {
                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 1500
                });
                this._vm.$vToastify.success('Address updated successfully');
                return response;
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    },

    DeleteAddress({ commit }, { id }) {
        return Repository.delete(`${baseUrl}/api/marketplace/addresses/${id}`)
            .then(response => {
                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 1500
                });
                this._vm.$vToastify.success('Address deleted successfully');
                return response;
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    },

    SetDefaultAddress({ commit }, address) {
        const addressId = address.id || address;
        return Repository.get(
            `${baseUrl}/api/marketplace/address-set-default/${addressId}`
        )
            .then(response => {
                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 1500
                });
                this._vm.$vToastify.success(
                    'Set to default address successfully'
                );
                return response;
            })
            .catch(error => ({ error: JSON.stringify(error) }));
    }
};

export default {
    namespaced: true,
    name: 'addresses',
    state,
    getters,
    actions,
    mutations
};

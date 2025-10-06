import { createStore } from 'vuex';
import auth from './auth';

const store = createStore({
    modules: {
        auth
    },
    state() {
        return { message: 'Hello from Vuex' };
    },
    getters: {
        message: (state) => state.message,
    },
    mutations: {
        setMessage(state, value) { state.message = value; },
    },
    actions: {
        updateMessage({ commit }, value) { commit('setMessage', value); },
    },
});

export default store;



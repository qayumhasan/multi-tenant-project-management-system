import axios from 'axios'

const state = {
  user: null,
  token: localStorage.getItem('token') || null,
  isAuthenticated: !!localStorage.getItem('token'),
  abilities: localStorage.getItem('abilities') || null
}

const mutations = {
  SET_USER(state, user) {
    state.user = user
  },
  SET_TOKEN(state, token) {
    state.token = token
    localStorage.setItem('token', token)
  },
  SET_ABILITIES(state, abilities) {

    state.abilities = abilities
    localStorage.setItem('abilities', abilities)
  },
  SET_AUTHENTICATED(state, isAuthenticated) {
    state.isAuthenticated = isAuthenticated
  },
  CLEAR_AUTH(state) {
    state.user = null
    state.token = null
    state.isAuthenticated = false
    localStorage.removeItem('token'),
    localStorage.removeItem('abilities')
  }
}

const actions = {
  initializeAuth({ commit, state }) {
    // Set axios headers if token exists
    if (state.token) {
      axios.defaults.headers.common['Authorization'] = `Bearer ${state.token}`
    }
  },

  async login({ commit }, credentials) {
    try {
      const response = await axios.post('/api/login', credentials)
      console.log(response.data)
      const { user, token, abilities } = response.data

      commit('SET_USER', user)
      commit('SET_TOKEN', token)
      commit('SET_AUTHENTICATED', true)
        commit('SET_ABILITIES', abilities)

      // Set default authorization header
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

      return response.data
    } catch (error) {
      throw error
    }
  },

  async register({ commit }, userData) {
    try {
      const response = await axios.post('/api/register', userData)
      const { user, token, abilities } = response.data

      commit('SET_USER', user)
      commit('SET_TOKEN', token)
      commit('SET_AUTHENTICATED', true)
      commit('SET_ABILITIES', abilities)
      // Set default authorization header
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

      return response.data
    } catch (error) {
      throw error
    }
  },

  async logout({ commit }) {
    try {
      await axios.post('/api/logout')
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      commit('CLEAR_AUTH')
      delete axios.defaults.headers.common['Authorization']
    }
  },

  async fetchUser({ commit, state }) {
    if (!state.token) return

    try {
      // Set authorization header
      axios.defaults.headers.common['Authorization'] = `Bearer ${state.token}`

      const response = await axios.get('/api/me')
      commit('SET_USER', response.data.user)
      commit('SET_AUTHENTICATED', true)
    } catch (error) {
      commit('CLEAR_AUTH')
      delete axios.defaults.headers.common['Authorization']
    }
  },

  initializeAuth({ dispatch }) {
    // Set authorization header if token exists
    const token = localStorage.getItem('token')
    if (token) {
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`
      dispatch('fetchUser')
    }
  }
}

const getters = {
  isAuthenticated: state => state.isAuthenticated,
  user: state => state.user,
  token: state => state.token,
  abilities: state => state.abilities,
  can: (state) => (permission) => {
    return state.abilities.includes(permission);
  }
}

export default {
  namespaced: true,
  state,
  mutations,
  actions,
  getters
}

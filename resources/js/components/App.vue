<template>
  <div id="app">
    <Navigation />
    <main>
      <router-view />
    </main>
  </div>
</template>

<script>
import Navigation from './Navigation.vue'
import { mapActions, mapGetters } from 'vuex'
import realtimeService from '../services/RealtimeService.js'

export default {
  name: 'App',
  components: {
    Navigation
  },
  computed: {
    ...mapGetters('auth', ['user', 'isAuthenticated', 'can'])
  },
  watch: {
    user: {
      handler(newUser) {
        if (newUser) {
          // Initialize real-time service
          realtimeService.init(newUser);
        } else {
          // Disconnect real-time service when user logs out
          realtimeService.disconnect();
        }
      },
      immediate: true
    }
  },
  async mounted() {
    // Initialize authentication state
    await this.$store.dispatch('auth/initializeAuth')
  },

}
</script>

<style>
#app {
  min-height: 100vh;
  background-color: #f9fafb;
}
</style>



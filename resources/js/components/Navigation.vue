<template>
  <nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex justify-between h-16">
        <div class="flex">
          <div class="flex-shrink-0 flex items-center">
            <router-link to="/" class="text-xl font-bold text-gray-800">
              SoftCrafty
            </router-link>
          </div>
          <div v-if="isAuthenticated" class="hidden sm:ml-6 sm:flex sm:space-x-8">
            <router-link
              to="/companies"
 v-if="can('company_view')"
              class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
            >
              Companies
            </router-link>

            <router-link
              v-if="can('user-view')"
              to="/users"
              class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
            >
              Users
            </router-link>
            <router-link
              to="/roles"
              v-if="can('role-view')"
              class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
            >
              Roles
            </router-link>

            <router-link
              v-if="can('scraped-view')"
              to="/scraped-data"
              class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
            >
              Scraped Data
            </router-link>

          </div>
        </div>
        <div class="flex items-center">
          <div v-if="isAuthenticated" class="flex items-center space-x-4">
            <span class="text-sm text-gray-700">
              Welcome, {{ user?.name }}
              <span v-if="user && user.role === 'superadmin'" class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                Super Admin
              </span>
              <span v-else class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                User
              </span>
            </span>
            <button
              @click="logout"
              class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-md text-sm font-medium"
            >
              Logout
            </button>
          </div>
          <div v-else class="flex items-center space-x-4">
            <router-link
              to="/login"
              class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium"
            >
              Login
            </router-link>
            <router-link
              to="/register"
              class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-md text-sm font-medium"
            >
              Register
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
import { mapGetters, mapActions } from 'vuex'
// import PermissionMixin from '../mixins/PermissionMixin.js'

export default {
  name: 'Navigation',
//   mixins: [PermissionMixin],
  computed: {
    ...mapGetters('auth', ['isAuthenticated', 'user', 'can'])
  },
  methods: {
    ...mapActions('auth', ['logout']),

    async logout() {
      await this.$store.dispatch('auth/logout')
      this.$router.push('/login')
    }
  }
}
</script>

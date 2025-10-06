<template>
  <div class="p-6">
    <!-- Breadcrumb -->
    <nav class="flex mb-4" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <router-link to="/" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
            </svg>
            Home
          </router-link>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Users</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Header Section -->
    <div class="flex justify-between items-center mb-6">
      <div>
        <h1 class="text-3xl font-bold text-gray-800">Users</h1>
        <p class="text-gray-600 mt-1">
          {{ isSuperAdmin ? 'All users across all companies' : 'Users from your company' }}
        </p>
      </div>
      <button
        @click="openCreateModal"
        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
      >
        Add New User
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
      <p class="mt-2 text-gray-600">Loading users...</p>
    </div>

    <!-- Error State -->
    <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
      {{ error }}
    </div>

    <!-- Users List -->
    <div v-if="!loading && users.length > 0" class="bg-white shadow-md rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Projects</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tasks</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                      <span class="text-white font-medium text-sm">{{ user.name.charAt(0).toUpperCase() }}</span>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                    <div class="text-sm text-gray-500">{{ user.email }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ user.company ? user.company.name : 'No Company' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="getRoleBadgeClass(user.role)">
                  {{ user.role === 'superadmin' ? 'Super Admin' : 'User' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ user.created_projects ? user.created_projects.length : 0 }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  {{ user.created_tasks ? user.created_tasks.length : 0 }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                  {{ user.assigned_tasks ? user.assigned_tasks.length : 0 }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex space-x-2">
                  <button
                    @click="editUser(user)"
                    class="text-yellow-600 hover:text-yellow-900 font-medium"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteUser(user.id)"
                    class="text-red-600 hover:text-red-900 font-medium"
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else-if="!loading && users.length === 0" class="text-center py-8">
      <p class="text-gray-500">No users found. Create your first user!</p>
    </div>

    <!-- Create User Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button @click="closeCreateModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h3 class="text-xl font-semibold mb-4">Create New User</h3>
        <form @submit.prevent="createUser">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="userName">Name</label>
            <input v-model="newUser.name" id="userName" type="text" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="userEmail">Email</label>
            <input v-model="newUser.email" id="userEmail" type="email" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="userPassword">Password</label>
            <input v-model="newUser.password" id="userPassword" type="password" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="userPasswordConfirmation">Confirm Password</label>
            <input v-model="newUser.password_confirmation" id="userPasswordConfirmation" type="password" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="mb-4" v-if="isSuperAdmin">
            <label class="block text-sm font-medium mb-1" for="userCompany">Company</label>
            <select v-model="newUser.company_id" id="userCompany" class="w-full border rounded px-3 py-2" required>
              <option value="">Select Company</option>
              <option v-for="company in companies" :key="company.id" :value="company.id">
                {{ company.name }}
              </option>
            </select>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="userCompany">Role</label>
            <select v-model="newUser.role" id="userRole" class="w-full border rounded px-3 py-2" required>
              <option value="">Select Role</option>
              <option v-for="role in roles" :key="role.id" :value="role.name">
                {{ role.title }}
              </option>
            </select>
          </div>

          <div v-if="formError" class="mb-2 text-red-600 text-sm">{{ formError }}</div>
          <div class="flex justify-end">
            <button type="button" @click="closeCreateModal" class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
            <button type="submit" :disabled="creating" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50">
              {{ creating ? 'Creating...' : 'Create' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit User Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button @click="closeEditModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h3 class="text-xl font-semibold mb-4">Edit User</h3>
        <form @submit.prevent="updateUser">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editUserName">Name</label>
            <input v-model="editingUser.name" id="editUserName" type="text" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editUserEmail">Email</label>
            <input v-model="editingUser.email" id="editUserEmail" type="email" class="w-full border rounded px-3 py-2" required>
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editUserPassword">Password (leave blank to keep current)</label>
            <input v-model="editingUser.password" id="editUserPassword" type="password" class="w-full border rounded px-3 py-2">
          </div>
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editUserPasswordConfirmation">Confirm Password</label>
            <input v-model="editingUser.password_confirmation" id="editUserPasswordConfirmation" type="password" class="w-full border rounded px-3 py-2">
          </div>
          <div class="mb-4" v-if="isSuperAdmin">
            <label class="block text-sm font-medium mb-1" for="editUserCompany">Company</label>
            <select v-model="editingUser.company_id" id="editUserCompany" class="w-full border rounded px-3 py-2" required>
              <option value="">Select Company</option>
              <option v-for="company in companies" :key="company.id" :value="company.id">
                {{ company.name }}
              </option>
            </select>
          </div>

          <div v-if="editFormError" class="mb-2 text-red-600 text-sm">{{ editFormError }}</div>
          <div class="flex justify-end">
            <button type="button" @click="closeEditModal" class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
            <button type="submit" :disabled="updating" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50">
              {{ updating ? 'Updating...' : 'Update' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'UserList',
  data() {
    return {
      users: [],
      companies: [],
      loading: false,
      error: null,
      showCreateModal: false,
      showEditModal: false,
      creating: false,
      updating: false,
      currentUser: null,
      newUser: {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        company_id: '',
        role: ''
      },
      editingUser: {
        id: null,
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        company_id: ''
      },
      formError: null,
      editFormError: null,
      roles: [],
      permissions: []
    };
  },
  computed: {
    isSuperAdmin() {
      return this.currentUser && this.currentUser.role === 'superadmin';
    }
  },
  async mounted() {
    await this.loadCurrentUser();
    await this.loadUsers();
    await this.loadCompanies();
    await this.fetchRoles();
    // await this.loadPermissions();
  },
  methods: {
    async loadCurrentUser() {
      try {
        const { data } = await axios.get('/api/me');
        this.currentUser = data;
      } catch (err) {
        console.error('Failed to load current user:', err);
      }
    },
    async loadUsers() {
      this.loading = true;
      this.error = null;
      try {
        const { data } = await axios.get('/api/users');
        this.users = data;
      } catch (err) {
        this.error = err.response?.data?.message || err.message || 'Failed to fetch users';
      } finally {
        this.loading = false;
      }
    },
    async loadPermissions() {

      try {
        const { data } = await axios.get('/api/permissions');
        this.permissions = data;
      } catch (err) {
        console.error('Failed to load permissions:', err);
      }
    },
    async loadCompanies() {
      try {
        const { data } = await axios.get('/api/companies');
        this.companies = data;
      } catch (err) {
        console.error('Failed to load companies:', err);
      }
    },
    async createUser() {
      this.formError = null;
      this.creating = true;

      if (!this.newUser.name.trim()) {
        this.formError = 'Name is required';
        this.creating = false;
        return;
      }

      if (!this.newUser.email.trim()) {
        this.formError = 'Email is required';
        this.creating = false;
        return;
      }

      if (!this.newUser.password.trim()) {
        this.formError = 'Password is required';
        this.creating = false;
        return;
      }

      if (this.newUser.password !== this.newUser.password_confirmation) {
        this.formError = 'Password confirmation does not match';
        this.creating = false;
        return;
      }

      // Set default company for regular users
      if (!this.isSuperAdmin && !this.newUser.company_id) {
        this.newUser.company_id = this.currentUser.company_id;
      }



      try {
        const { data } = await axios.post('/api/users', this.newUser);
        this.users.unshift(data.data);
        this.closeCreateModal();
        console.log('User created successfully');
      } catch (err) {
        if (err.response?.status === 422) {
          this.formError = err.response.data.message || 'Validation failed';
        } else {
          this.formError = err.response?.data?.message || err.message || 'Failed to create user';
        }
      } finally {
        this.creating = false;
      }
    },
    editUser(user) {
      this.editingUser = {
        id: user.id,
        name: user.name,
        email: user.email,
        password: '',
        password_confirmation: '',
        company_id: user.company_id
      };
      // Set company_id for non-super-admin users
      if (!this.isSuperAdmin) {
        this.editingUser.company_id = this.currentUser.company_id;
      }
      this.showEditModal = true;
      this.editFormError = null;
    },
    async updateUser() {
      this.editFormError = null;
      this.updating = true;

      if (!this.editingUser.name.trim()) {
        this.editFormError = 'Name is required';
        this.updating = false;
        return;
      }

      if (!this.editingUser.email.trim()) {
        this.editFormError = 'Email is required';
        this.updating = false;
        return;
      }

      if (!this.editingUser.company_id) {
        this.editFormError = 'Company is required';
        this.updating = false;
        return;
      }

      // Check password confirmation if password is provided
      if (this.editingUser.password.trim() && this.editingUser.password !== this.editingUser.password_confirmation) {
        this.editFormError = 'Password confirmation does not match';
        this.updating = false;
        return;
      }

      try {
        const updateData = {
          name: this.editingUser.name,
          email: this.editingUser.email,
          company_id: this.editingUser.company_id
        };

        // Only include password if provided
        if (this.editingUser.password.trim()) {
          updateData.password = this.editingUser.password;
        }

        const { data } = await axios.put(`/api/users/${this.editingUser.id}`, updateData);

        // Update the user in the list
        const index = this.users.findIndex(u => u.id === this.editingUser.id);
        if (index !== -1) {
          this.users[index] = data.data;
        }

        this.closeEditModal();
        console.log('User updated successfully');
      } catch (err) {
        if (err.response?.status === 422) {
          this.editFormError = err.response.data.message || 'Validation failed';
        } else {
          this.editFormError = err.response?.data?.message || err.message || 'Failed to update user';
        }
      } finally {
        this.updating = false;
      }
    },
    async deleteUser(userId) {
      if (!confirm('Are you sure you want to delete this user?')) {
        return;
      }

      try {
        await axios.delete(`/api/users/${userId}`);
        this.users = this.users.filter(u => u.id !== userId);
        console.log('User deleted successfully');
      } catch (err) {
        this.error = err.response?.data?.message || err.message || 'Failed to delete user';
      }
    },
    async fetchRoles() {
      try {
        const { data } = await axios.get('/api/roles');
        this.roles = data;
      } catch (err) {
        this.error = err.response?.data?.message || err.message || 'Failed to fetch roles';
      }
    },
    closeCreateModal() {
      this.showCreateModal = false;
      this.newUser = {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        company_id: ''
      };
      this.formError = null;
    },
    openCreateModal() {
      this.showCreateModal = true;
      // Set company_id for non-super-admin users
      if (!this.isSuperAdmin) {
        this.newUser.company_id = this.currentUser.company_id;
      }
    },
    closeEditModal() {
      this.showEditModal = false;
      this.editingUser = {
        id: null,
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        company_id: ''
      };
      this.editFormError = null;
    },
    getRoleBadgeClass(role) {
      return {
        'bg-red-100 text-red-800': role === 'superadmin',
        'bg-blue-100 text-blue-800': role === 'user'
      };
    }
  }
};
</script>

<style scoped>
/* Add any custom styles here */
</style>

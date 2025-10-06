<template>
    <div class="p-6">
      <!-- Breadcrumb -->
      <nav class="flex mb-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <router-link to="/" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0
                001.414 1.414L4 10.414V17a1 1 0
                001 1h2a1 1 0
                001-1v-2a1 1 0
                011-1h2a1 1 0
                011 1v2a1 1 0
                001 1h2a1 1 0
                001-1v-6.586l.293.293a1 1 0
                001.414-1.414l-7-7z"/>
              </svg>
              Home
            </router-link>
          </li>
          <li aria-current="page">
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M7.293 14.707a1 1 0
                  010-1.414L10.586 10
                  7.293 6.707a1 1 0
                  011.414-1.414l4 4a1 1 0
                  010 1.414l-4 4a1 1 0
                  01-1.414 0z"
                  clip-rule="evenodd"/>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Roles</span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Header Section -->
      <div class="flex justify-between items-center mb-6">
        <div>
          <h1 class="text-3xl font-bold text-gray-800">Roles</h1>
          <p class="text-gray-600 mt-1">Roles from your company</p>
        </div>
        <button
          @click="openCreateModal"
          class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
        >
          Add New Role
        </button>
      </div>

      <!-- Roles List (Static Example) -->
      <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Number of permissions</th>

            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr class="hover:bg-gray-50" v-for="(role, index) in roles" :key="index"   >
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                    <span class="text-white font-medium text-sm">J</span>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ role?.title }}</div>

                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ role?.abilities_count }}</td>


            </tr>
          </tbody>
        </table>
      </div>

      <!-- Create Role Modal -->
      <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
          <button @click="closeCreateModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
          <h3 class="text-xl font-semibold mb-4">Create New Role</h3>
          <form @submit.prevent="createRole">
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1">Name</label>
              <input type="text" class="w-full border rounded px-3 py-2" v-model="name">
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1">Permissions</label>
            <div class="grid grid-cols-2 gap-2">
              <label class="inline-flex items-center" v-for="permission in permissions" :key="permission.id">
                <input type="checkbox" :value="permission.name" v-model="selectedPermissions" class="form-checkbox h-4 w-4 text-blue-600">
                <span class="ml-2 text-sm text-gray-700">{{ permission.title }}</span>
              </label>


            </div>
            </div>
            <div class="flex justify-end">
              <button type="button" @click="closeCreateModal" class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Create</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Edit Role Modal -->
      <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
          <button @click="closeEditModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
          <h3 class="text-xl font-semibold mb-4">Edit Role</h3>
          <form @submit.prevent="updateRole">
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1">Name</label>
              <input type="text" class="w-full border rounded px-3 py-2" value="this.currentRole.title">
            </div>
            <div class="grid grid-cols-2 gap-2">
              <label class="inline-flex items-center" v-for="permission in permissions" :key="permission.id">
                <input type="checkbox" :value="permission.name" v-model="selectedPermissions" class="form-checkbox h-4 w-4 text-blue-600">
                <span class="ml-2 text-sm text-gray-700">{{ permission.title }}</span>
              </label>
            </div>

            <div class="flex justify-end">
              <button type="button" @click="closeEditModal" class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Update</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </template>

  <script>
  export default {
    name: "RoleList",
    data() {
      return {
        showCreateModal: false,
        showEditModal: false,
        permissions: [],
        selectedPermissions: [],
        name: '',
        roles: [],
        currentRole: null,
        permissions: [],
      };
    },
    mounted() {
      this.load();
      this.loadPermissions();
    },
    methods: {
        async loadPermissions() {
            const { data } = await axios.get('/api/permissions');
            this.permissions = data;
        },
        async load() {
            const { data } = await axios.get('/api/roles');
            this.roles = data;
        },
        async createRole() {


      try {
        const { data } = await axios.post('/api/roles', { name: this.name, permissions: this.selectedPermissions });
        this.load();
        this.closeCreateModal();
        console.log('Role created successfully');
      } catch (err) {
        if (err.response?.status === 422) {
          this.formError = err.response.data.message || 'Validation failed';
        } else {
          this.formError = err.response?.data?.message || err.message || 'Failed to create role';
        }
      } finally {
        this.creating = false;
      }
    },

      openCreateModal() {
        this.showCreateModal = true;
      },
      closeCreateModal() {
        this.showCreateModal = false;
      },
      openEditModal(role) {
        this.currentRole = role;
        this.showEditModal = true;
      },
      closeEditModal() {
        this.showEditModal = false;
      },
    },
  };
  </script>

<template>
  <div class="w-full max-w-6xl mx-auto p-6">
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
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Companies</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Header Section -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Companies</h1>
      <button
        @click="showCreateModal = true"
        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
      >
        Add New Company
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
      <p class="mt-2 text-gray-600">Loading companies...</p>
    </div>

    <!-- Error State -->
    <div v-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
      {{ error }}
    </div>

    <!-- Companies Grid -->
    <div v-if="!loading && companies.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div
        v-for="company in companies"
        :key="company.id"
        class="bg-white rounded-lg shadow-lg border border-gray-200 hover:shadow-xl transition-shadow duration-300"
      >
        <div class="p-6">
          <!-- Company Name -->
          <div class="mb-4">
            <h3 class="text-xl font-bold text-gray-800 mb-1">{{ company.name }}</h3>
            <p class="text-sm text-gray-500">Slug: {{ company.slug }}</p>
          </div>

          <!-- Stats Section -->
          <div class="space-y-3">
            <div class="flex items-center justify-between">
              <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 text-sm font-semibold rounded-full">
                Projects
              </span>
              <span class="text-lg font-bold text-gray-700">{{ company.projects ? company.projects.length : 0 }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="inline-block bg-green-100 text-green-800 px-3 py-1 text-sm font-semibold rounded-full">
                Tasks
              </span>
              <span class="text-lg font-bold text-gray-700">{{ company.tasks ? company.tasks.length : 0 }}</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="inline-block bg-purple-100 text-purple-800 px-3 py-1 text-sm font-semibold rounded-full">
                Users
              </span>
              <span class="text-lg font-bold text-gray-700">{{ company.users ? company.users.length : 0 }}</span>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-6 flex space-x-2">
            <button
              @click="viewCompanyDetails(company.id)"
              class="flex-1 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm"
            >
              View Details
            </button>

          </div>

          <!-- Created Date -->
          <div class="mt-4 pt-4 border-t border-gray-200">
            <p class="text-xs text-gray-500">
              Created: {{ new Date(company.created_at).toLocaleDateString() }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-if="!loading && companies.length === 0" class="text-center py-12">
      <div class="text-gray-400 mb-4">
        <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
      </div>
      <h3 class="text-lg font-medium text-gray-900 mb-2">No companies found</h3>
      <p class="text-gray-500 mb-4">Get started by creating your first company.</p>
      <button
        @click="showCreateModal = true"
        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
      >
        Create Company
      </button>
    </div>

    <!-- Create Company Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <!-- Modal Header -->
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Create New Company</h3>
            <button
              @click="closeCreateModal"
              class="text-gray-400 hover:text-gray-600"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <!-- Form -->
          <form @submit.prevent="createCompany">
            <div class="space-y-4">
              <!-- Company Name -->
              <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                  Company Name *
                </label>
                <input
                  v-model="newCompany.name"
                  type="text"
                  id="name"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Enter company name"
                />
                <div v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</div>
              </div>

              <!-- Company Slug -->
              <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                  Company Slug *
                </label>
                <input
                  v-model="newCompany.slug"
                  type="text"
                  id="slug"
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Enter company slug (e.g., my-company)"
                />
                <div v-if="errors.slug" class="text-red-500 text-sm mt-1">{{ errors.slug[0] }}</div>
              </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3 mt-6">
              <button
                type="button"
                @click="closeCreateModal"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="creating"
                class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="creating">Creating...</span>
                <span v-else>Create Company</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: 'CompanyList',
  data() {
    return {
      companies: [],
      loading: false,
      error: "",
      showCreateModal: false,
      creating: false,
      newCompany: {
        name: '',
        slug: ''
      },
      errors: {}
    }
  },
  mounted() {
    this.load();
  },
  methods: {
    async load() {
      this.loading = true;
      this.error = "";
      try {
        const { data } = await axios.get("/api/companies");
        this.companies = Array.isArray(data) ? data : [];
      } catch (e) {
        this.error = "Failed to load companies";
      } finally {
        this.loading = false;
      }
    },

    async createCompany() {
      this.creating = true;
      this.errors = {};

      try {
        const { data } = await axios.post("/api/companies", this.newCompany);
        console.log(data);

        // Add the new company to the list
        this.companies.unshift(data.data);

        // Close modal and reset form
        this.closeCreateModal();

        // Show success message (optional)
        console.log('Company created successfully');

      } catch (e) {
        if (e.response && e.response.status === 422) {
          // Validation errors
          this.errors = e.response.data.errors || {};
        } else {
          this.error = "Failed to create company";
        }
      } finally {
        this.creating = false;
      }
    },

    closeCreateModal() {
      this.showCreateModal = false;
      this.newCompany = {
        name: '',
        slug: ''
      };
      this.errors = {};
    },

    viewCompanyDetails(companyId) {
      this.$router.push({ name: 'company-details', params: { id: companyId } });
    }
  }
}
</script>

<style scoped>
</style>



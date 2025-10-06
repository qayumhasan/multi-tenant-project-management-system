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
      <li>
        <div class="flex items-center">
          <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
          </svg>
          <router-link to="/companies" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Companies</router-link>
        </div>
      </li>
      <li aria-current="page">
        <div class="flex items-center">
          <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
          </svg>
          <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Projects</span>
        </div>
      </li>
    </ol>
  </nav>

  <!-- Company Name -->
  <h1 class="text-3xl font-bold mb-6">Acme Corporation</h1>

  <!-- Tasks Card -->
  <div class="bg-white shadow-md rounded-2xl p-6">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-semibold">Projects</h2>

    <!-- INSERT_YOUR_CODE -->
    <a
      href="#"
      class="inline-block px-5 py-2 bg-blue-600 text-white font-medium rounded-lg shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 focus:outline-none transition"
      @click.prevent="showCreateModal = true"
    >
      Create Project
    </a>

    <!-- INSERT_YOUR_CODE -->
      <!-- Create Project Modal -->
      <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
          <button @click="showCreateModal = false" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
          <h3 class="text-xl font-semibold mb-4">Create New Project</h3>
          <form @submit.prevent="createProject">
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1" for="projectName">Project Name</label>
              <input v-model="newProject.name" id="projectName" type="text" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1" for="projectDescription">Description</label>
              <textarea v-model="newProject.description" id="projectDescription" class="w-full border rounded px-3 py-2"></textarea>
            </div>
            <div v-if="formError" class="mb-2 text-red-600 text-sm">{{ formError }}</div>
            <div class="flex justify-end">
              <button type="button" @click="showCreateModal = false" class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Cancel</button>
              <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Create</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Edit Project Modal -->
      <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
          <button @click="closeEditModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
          <h3 class="text-xl font-semibold mb-4">Edit Project</h3>
          <form @submit.prevent="updateProject">
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1" for="editProjectName">Project Name</label>
              <input v-model="editingProject.name" id="editProjectName" type="text" class="w-full border rounded px-3 py-2" required>
            </div>
            <div class="mb-4">
              <label class="block text-sm font-medium mb-1" for="editProjectDescription">Description</label>
              <textarea v-model="editingProject.description" id="editProjectDescription" class="w-full border rounded px-3 py-2"></textarea>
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

      <button
        @click="showCreateModal = true"
        class="hidden"
        ref="createProjectBtn"
        aria-hidden="true"
      ></button>

    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
      <p class="mt-2 text-gray-600">Loading projects...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
      {{ error }}
    </div>

    <!-- Projects List -->
    <div v-else-if="projects.length > 0" class="bg-white shadow-md rounded-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Project</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Creator</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tasks</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="project in projects" :key="project.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                      <span class="text-white font-medium text-sm">P</span>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">{{ project.name }}</div>
                    <div class="text-sm text-gray-500">{{ project.description || 'No description' }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ project.company ? project.company.name : 'No Company' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ project.creator ? project.creator.name : 'Unknown' }}</div>
                <div class="text-sm text-gray-500">{{ project.creator ? project.creator.email : '' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                  {{ project.tasks ? project.tasks.length : 0 }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ project.created_at ? new Date(project.created_at).toLocaleDateString() : 'N/A' }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <div class="flex space-x-2">
                  <button
                    @click="viewProject(project.id)"
                    class="text-green-600 hover:text-green-900 font-medium"
                  >
                    View
                  </button>
                  <button
                    @click="editProject(project)"
                    class="text-yellow-600 hover:text-yellow-900 font-medium"
                  >
                    Edit
                  </button>
                  <button
                    @click="deleteProject(project.id)"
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
    <div v-else class="text-center py-8">
      <p class="text-gray-500">No projects found. Create your first project!</p>
    </div>
  </div>
</div>
  </template>
  <script>
import axios from 'axios';

export default {
  name: "ProjectList",
  props: {
    id: {
      type: [String, Number],
      required: false
    }
  },
  data() {
    return {
      projects: [],
      loading: false,
      error: null,
      showCreateModal: false,
      showEditModal: false,
      newProject: {
        name: '',
        description: '',
        company_id: null,
        created_by: 1 // You might want to get this from auth
      },
      editingProject: {
        id: null,
        name: '',
        description: '',
        company_id: null,
        created_by: 1
      },
      formError: null,
      editFormError: null,
      updating: false
    };
  },
  created() {
    console.log('ProjectList created with id:', this.id);
    // Set company_id if passed as prop
    if (this.id) {
      this.newProject.company_id = this.id;
      this.fetchProjectsByCompany(this.id);
    } else {
      this.fetchAllProjects();
    }
  },
  methods: {
    async fetchAllProjects() {
      this.loading = true;
      this.error = null;
      try {
        const { data } = await axios.get('/api/projects');
        this.projects = data;
      } catch (err) {
        this.error = err.response?.data?.message || err.message || 'Failed to fetch projects';
      } finally {
        this.loading = false;
      }
    },
    async fetchProjectsByCompany(companyId) {
      this.loading = true;
      this.error = null;
      try {
        console.log('Fetching projects for company:', companyId);
        const { data } = await axios.get(`/api/companies/${companyId}/projects`);
        console.log('Projects data received:', data);
        this.projects = data;
        console.log('Projects set to:', this.projects);
      } catch (err) {
        console.error('Error fetching projects:', err);
        this.error = err.response?.data?.message || err.message || 'Failed to fetch projects for company';
      } finally {
        this.loading = false;
      }
    },
    async createProject() {
      this.formError = null;

      if (!this.newProject.name.trim()) {
        this.formError = 'Project name is required';
        return;
      }

      try {
        const { data } = await axios.post('/api/projects', this.newProject);

        // Add the new project to the list
        this.projects.unshift(data.data);

        // Close modal and reset form
        this.showCreateModal = false;
        this.newProject = {
          name: '',
          description: '',
          company_id: this.id,
          created_by: 1
        };

        console.log('Project created successfully');

      } catch (err) {
        if (err.response?.status === 422) {
          // Validation errors
          this.formError = err.response.data.message || 'Validation failed';
        } else {
          this.formError = err.response?.data?.message || err.message || 'Failed to create project';
        }
      }
    },

    editProject(project) {
      this.editingProject = {
        id: project.id,
        name: project.name,
        description: project.description || '',
        company_id: project.company_id,
        created_by: project.created_by
      };
      this.showEditModal = true;
      this.editFormError = null;
    },

    async updateProject() {
      this.editFormError = null;
      this.updating = true;

      if (!this.editingProject.name.trim()) {
        this.editFormError = 'Project name is required';
        this.updating = false;
        return;
      }

      try {
        const { data } = await axios.put(`/api/projects/${this.editingProject.id}`, {
          name: this.editingProject.name,
          description: this.editingProject.description,
          company_id: this.editingProject.company_id,
          created_by: this.editingProject.created_by
        });

        // Update the project in the list
        const index = this.projects.findIndex(p => p.id === this.editingProject.id);
        if (index !== -1) {
          this.projects.splice(index, 1, data.data);
        }

        // Close modal and reset form
        this.closeEditModal();
        console.log('Project updated successfully');

      } catch (err) {
        if (err.response?.status === 422) {
          this.editFormError = err.response.data.message || 'Validation failed';
        } else {
          this.editFormError = err.response?.data?.message || err.message || 'Failed to update project';
        }
      } finally {
        this.updating = false;
      }
    },

    closeEditModal() {
      this.showEditModal = false;
      this.editingProject = {
        id: null,
        name: '',
        description: '',
        company_id: this.id,
        created_by: 1
      };
      this.editFormError = null;
    },

    async deleteProject(projectId) {
      if (!confirm('Are you sure you want to delete this project?')) {
        return;
      }

      try {
        await axios.delete(`/api/projects/${projectId}`);

        // Remove the project from the list
        this.projects = this.projects.filter(p => p.id !== projectId);

        console.log('Project deleted successfully');
      } catch (err) {
        this.error = err.response?.data?.message || err.message || 'Failed to delete project';
      }
    },

    async getProject(projectId) {
      try {
        const { data } = await axios.get(`/api/projects/${projectId}`);
        return data;
      } catch (err) {
        throw new Error(err.response?.data?.message || err.message || 'Failed to fetch project');
      }
    },

    viewProject(project) {
      // Navigate to task list page for this project
      this.$router.push({
        name: 'project-tasks',
        params: { id: project.id }
      });
    }
  }
};
</script>



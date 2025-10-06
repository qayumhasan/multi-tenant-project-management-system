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
        <li>
          <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <router-link :to="`/companies/1`" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Projects</router-link>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Tasks</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Project Header -->
    <div class="mb-6">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Project Tasks</h1>
      <p class="text-gray-600">Project ID: {{ id }}</p>
    </div>

    <!-- Tasks Content -->
    <div class="bg-white shadow-md rounded-2xl p-6">
      <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Tasks</h2>
        <button
          @click="showCreateModal = true"
          class="inline-block px-5 py-2 bg-blue-600 text-white font-medium rounded-lg shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 focus:outline-none transition"
        >
          Create Task
        </button>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
        <p class="mt-2 text-gray-600">Loading tasks...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ error }}
      </div>

      <!-- Tasks List -->
      <div v-if="!loading && tasks.length > 0" class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Task</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Creator</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="task in tasks" :key="task.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-purple-500 flex items-center justify-center">
                        <span class="text-white font-medium text-sm">T</span>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ task.title }}</div>
                      <div class="text-sm text-gray-500">{{ task.description || 'No description' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span
                    :class="getStatusClass(task.status)"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  >
                    {{ task.status || 'pending' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ task.creator ? task.creator.name : 'Unknown' }}</div>
                  <div class="text-sm text-gray-500">{{ task.creator ? task.creator.email : '' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div v-if="task.assigned_users && task.assigned_users.length > 0" class="flex flex-wrap gap-1">
                    <span v-for="user in task.assigned_users" :key="user.id" class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mr-1 mb-1">
                      {{ user.name }}
                    </span>
                  </div>
                  <span v-else class="text-gray-500 text-sm">No users assigned</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ task.created_at ? new Date(task.created_at).toLocaleDateString() : 'N/A' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-2">
                    <button
                      @click="editTask(task)"
                      class="text-yellow-600 hover:text-yellow-900 font-medium"
                    >
                      Edit
                    </button>
                    <button
                      @click="openAssignModal(task)"
                      class="text-blue-600 hover:text-blue-900 font-medium"
                    >
                      Assign Users
                    </button>
                    <button
                      v-if="task.status !== 'completed'"
                      @click="completeTask(task.id)"
                      class="text-green-600 hover:text-green-900 font-medium"
                    >
                      Complete
                    </button>
                    <button
                      v-if="task.status === 'completed'"
                      @click="reopenTask(task.id)"
                      class="text-orange-600 hover:text-orange-900 font-medium"
                    >
                      Reopen
                    </button>
                    <button
                      @click="deleteTask(task.id)"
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
      <div v-else-if="!loading && tasks.length === 0" class="text-center py-8">
        <p class="text-gray-500">No tasks found for this project. Create your first task!</p>
      </div>
    </div>

    <!-- Create Task Modal -->
    <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button @click="closeCreateModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h3 class="text-xl font-semibold mb-4">Create New Task</h3>
        <form @submit.prevent="createTask">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="taskTitle">Task Title *</label>
            <input
              v-model="newTask.title"
              id="taskTitle"
              type="text"
              class="w-full border rounded px-3 py-2"
              required
              placeholder="Enter task title"
            >
            <div v-if="errors.title" class="text-red-500 text-sm mt-1">{{ errors.title[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="taskDescription">Description</label>
            <textarea
              v-model="newTask.description"
              id="taskDescription"
              class="w-full border rounded px-3 py-2"
              rows="3"
              placeholder="Enter task description"
            ></textarea>
            <div v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="taskProject">Project</label>
            <select
              v-model="newTask.project_id"
              id="taskProject"
              class="w-full border rounded px-3 py-2"
              required
            >
              <option value="">Select Project</option>
              <option v-for="project in projects" :key="project.id" :value="project.id">
                {{ project.name }}
              </option>
            </select>
            <div v-if="errors.project_id" class="text-red-500 text-sm mt-1">{{ errors.project_id[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="taskStatus">Status</label>
            <select
              v-model="newTask.status"
              id="taskStatus"
              class="w-full border rounded px-3 py-2"
            >
              <option value="pending">Pending</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
            </select>
            <div v-if="errors.status" class="text-red-500 text-sm mt-1">{{ errors.status[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Assign Users (Optional)</label>
            <div class="max-h-40 overflow-y-auto border rounded p-2">
              <div v-for="user in users" :key="user.id" class="flex items-center mb-2">
                <input
                  :id="`new-user-${user.id}`"
                  v-model="newTask.assigned_users"
                  :value="user.id"
                  type="checkbox"
                  class="mr-2"
                >
                <label :for="`new-user-${user.id}`" class="text-sm">
                  {{ user.name }} ({{ user.email }})
                </label>
              </div>
            </div>
            <div v-if="errors.assigned_users" class="text-red-500 text-sm mt-1">{{ errors.assigned_users[0] }}</div>
          </div>

          <div v-if="formError" class="mb-2 text-red-600 text-sm">{{ formError }}</div>

          <div class="flex justify-end">
            <button
              type="button"
              @click="closeCreateModal"
              class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="creating"
              class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
            >
              {{ creating ? 'Creating...' : 'Create Task' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Task Modal -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button @click="closeEditModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h3 class="text-xl font-semibold mb-4">Edit Task</h3>
        <form @submit.prevent="updateTask">
          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editTaskTitle">Task Title *</label>
            <input
              v-model="editingTask.title"
              id="editTaskTitle"
              type="text"
              class="w-full border rounded px-3 py-2"
              required
              placeholder="Enter task title"
            >
            <div v-if="editErrors.title" class="text-red-500 text-sm mt-1">{{ editErrors.title[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editTaskDescription">Description</label>
            <textarea
              v-model="editingTask.description"
              id="editTaskDescription"
              class="w-full border rounded px-3 py-2"
              rows="3"
              placeholder="Enter task description"
            ></textarea>
            <div v-if="editErrors.description" class="text-red-500 text-sm mt-1">{{ editErrors.description[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editTaskProject">Project</label>
            <select
              v-model="editingTask.project_id"
              id="editTaskProject"
              class="w-full border rounded px-3 py-2"
              required
            >
              <option value="">Select Project</option>
              <option v-for="project in projects" :key="project.id" :value="project.id">
                {{ project.name }}
              </option>
            </select>
            <div v-if="editErrors.project_id" class="text-red-500 text-sm mt-1">{{ editErrors.project_id[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-1" for="editTaskStatus">Status</label>
            <select
              v-model="editingTask.status"
              id="editTaskStatus"
              class="w-full border rounded px-3 py-2"
            >
              <option value="pending">Pending</option>
              <option value="in_progress">In Progress</option>
              <option value="completed">Completed</option>
            </select>
            <div v-if="editErrors.status" class="text-red-500 text-sm mt-1">{{ editErrors.status[0] }}</div>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium mb-2">Assign Users</label>
            <div class="max-h-40 overflow-y-auto border rounded p-2">
              <div v-for="user in users" :key="user.id" class="flex items-center mb-2">
                <input
                  :id="`edit-user-${user.id}`"
                  v-model="editingTask.assigned_users"
                  :value="user.id"
                  type="checkbox"
                  class="mr-2"
                >
                <label :for="`edit-user-${user.id}`" class="text-sm">
                  {{ user.name }} ({{ user.email }})
                </label>
              </div>
            </div>
            <div v-if="editErrors.assigned_users" class="text-red-500 text-sm mt-1">{{ editErrors.assigned_users[0] }}</div>
          </div>

          <div v-if="editFormError" class="mb-2 text-red-600 text-sm">{{ editFormError }}</div>

          <div class="flex justify-end">
            <button
              type="button"
              @click="closeEditModal"
              class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="updating"
              class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
            >
              {{ updating ? 'Updating...' : 'Update Task' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Assign Users Modal -->
    <div v-if="showAssignModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 relative">
        <button @click="closeAssignModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        <h3 class="text-xl font-semibold mb-4">Assign Users to Task</h3>
        <div class="mb-4">
          <p class="text-sm text-gray-600 mb-3">Task: <strong>{{ selectedTask?.title }}</strong></p>
          <label class="block text-sm font-medium mb-2">Select Users:</label>
          <div class="max-h-60 overflow-y-auto border rounded p-2">
            <div v-for="user in users" :key="user.id" class="flex items-center mb-2">
              <input
                :id="`user-${user.id}`"
                v-model="selectedUsers"
                :value="user.id"
                type="checkbox"
                class="mr-2"
              >
              <label :for="`user-${user.id}`" class="text-sm">
                {{ user.name }} ({{ user.email }})
              </label>
            </div>
          </div>
        </div>
        <div class="flex justify-end">
          <button
            @click="closeAssignModal"
            class="mr-2 px-4 py-2 rounded bg-gray-200 hover:bg-gray-300"
          >
            Cancel
          </button>
          <button
            @click="assignUsers"
            class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700"
          >
            Assign Users
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import realtimeService from '../services/RealtimeService.js';

export default {
  name: 'TaskList',
  props: {
    id: {
      type: [String, Number],
      required: true
    }
  },
  data() {
    return {
      tasks: [],
      project: null,
      projects: [], // Available projects for selection
      users: [], // Available users for assignment
      loading: false,
      error: null,
      showCreateModal: false,
      showEditModal: false,
      showAssignModal: false, // Modal for assigning users
      creating: false,
      updating: false,
      newTask: {
        title: '',
        description: '',
        status: 'pending',
        project_id: null,
        company_id: null,
        created_by: 1,
        assigned_users: [] // Array of user IDs
      },
      editingTask: {
        id: null,
        title: '',
        description: '',
        status: 'pending',
        project_id: null,
        company_id: null,
        created_by: 1,
        assigned_users: [] // Array of user IDs
      },
      selectedTask: null, // Task selected for user assignment
      selectedUsers: [], // Users selected for assignment
      errors: {},
      editErrors: {},
      formError: null,
      editFormError: null,
      realtimeConnected: false
    };
  },
  created() {
    console.log('TaskList created with id:', this.id);
    // Set project_id from the route parameter
    this.newTask.project_id = this.id;
    this.fetchProject();
    this.fetchProjectTasks();
    this.fetchUsers();
    this.fetchProjects();
  },
  mounted() {
    // Ensure company_id is set after component is mounted
    this.$nextTick(() => {
      if (!this.newTask.company_id && this.$store.state.auth.user && this.$store.state.auth.user.company_id) {
        this.newTask.company_id = this.$store.state.auth.user.company_id;
        this.editingTask.company_id = this.$store.state.auth.user.company_id;
        console.log('Mounted: Set company_id from user auth state:', this.newTask.company_id);
      }
    });

    // Initialize real-time connections
    this.initializeRealtime();
  },
  beforeUnmount() {
    // Clean up real-time connections
    if (this.realtimeConnected) {
      realtimeService.disconnect();
    }
  },
  methods: {
    // Initialize real-time connections
    initializeRealtime() {
      const user = this.$store.state.auth.user;
      if (user && window.Echo) {
        realtimeService.init(user);
        this.realtimeConnected = true;

        // Listen for task completion events
        realtimeService.on('taskCompleted', (data) => {
          this.handleTaskCompleted(data);
        });

        // Listen for task status updates
        realtimeService.on('taskStatusUpdated', (data) => {
          this.handleTaskStatusUpdated(data);
        });
      }
    },

    // Handle task completion events
    handleTaskCompleted(data) {
      // Update the task in the local list
      const taskIndex = this.tasks.findIndex(t => t.id === data.task.id);
      if (taskIndex !== -1) {
        this.tasks[taskIndex] = {
          ...this.tasks[taskIndex],
          ...data.task,
          status: 'completed',
          completed_at: data.timestamp
        };
      }
    },

    // Handle task status updates
    handleTaskStatusUpdated(data) {
      // Update the task in the local list
      const taskIndex = this.tasks.findIndex(t => t.id === data.task.id);
      if (taskIndex !== -1) {
        this.tasks[taskIndex] = {
          ...this.tasks[taskIndex],
          ...data.task
        };
      }
    },

    // Complete a task
    async completeTask(taskId) {
      try {
        const { data } = await axios.post(`/api/tasks/${taskId}/complete`);

        // Update the task in the local list
        const taskIndex = this.tasks.findIndex(t => t.id === taskId);
        if (taskIndex !== -1) {
          this.tasks[taskIndex] = data.data;
        }

        console.log('Task completed successfully');
      } catch (err) {
        console.error('Error completing task:', err);
        alert('Failed to complete task: ' + (err.response?.data?.message || err.message));
      }
    },

    // Reopen a task
    async reopenTask(taskId) {
      try {
        const { data } = await axios.post(`/api/tasks/${taskId}/reopen`);

        // Update the task in the local list
        const taskIndex = this.tasks.findIndex(t => t.id === taskId);
        if (taskIndex !== -1) {
          this.tasks[taskIndex] = data.data;
        }

        console.log('Task reopened successfully');
      } catch (err) {
        console.error('Error reopening task:', err);
        alert('Failed to reopen task: ' + (err.response?.data?.message || err.message));
      }
    },

    async fetchProject() {
      try {
        console.log('Fetching project with ID:', this.id);
        const { data } = await axios.get(`/api/projects/${this.id}`);
        console.log('Project data received:', data);
        this.project = data;
        // Set company_id from project data
        this.newTask.company_id = data.company_id;
        this.editingTask.company_id = data.company_id;
        console.log('Set newTask.company_id to:', this.newTask.company_id);
        console.log('Set newTask.project_id to:', this.newTask.project_id);

        // Fetch projects for the select field after getting project data
        this.fetchProjects();
      } catch (err) {
        console.error('Error fetching project:', err);
        // Fallback: try to get company_id from user's auth state
        if (this.$store.state.auth.user && this.$store.state.auth.user.company_id) {
          this.newTask.company_id = this.$store.state.auth.user.company_id;
          this.editingTask.company_id = this.$store.state.auth.user.company_id;
          console.log('Fallback: Set company_id from user auth state:', this.newTask.company_id);
        }
      }
    },

    async fetchUsers() {
      try {
        const { data } = await axios.get('/api/users');
        this.users = data;
        console.log('Users fetched:', this.users);
      } catch (err) {
        console.error('Error fetching users:', err);
      }
    },

    async fetchProjects() {
      try {
        // Get the company ID from the current project or user
        let companyId = null;
        if (this.project && this.project.company_id) {
          companyId = this.project.company_id;
        } else if (this.$store.state.auth.user && this.$store.state.auth.user.company_id) {
          companyId = this.$store.state.auth.user.company_id;
        }

        if (companyId) {
          const { data } = await axios.get(`/api/companies/${companyId}/projects`);
          this.projects = data;
          console.log('Projects fetched:', this.projects);
        } else {
          console.warn('No company ID available to fetch projects');
        }
      } catch (err) {
        console.error('Error fetching projects:', err);
      }
    },

    async fetchProjectTasks() {
      this.loading = true;
      this.error = null;
      try {
        console.log('Fetching tasks for project:', this.id);
        const { data } = await axios.get(`/api/projects/${this.id}/tasks`);
        console.log('Tasks data received:', data);
        this.tasks = data;
        console.log('Tasks set to:', this.tasks);
      } catch (err) {
        console.error('Error fetching tasks:', err);
        this.error = err.response?.data?.message || err.message || 'Failed to fetch project tasks';
      } finally {
        this.loading = false;
      }
    },
    getStatusClass(status) {
      const statusClasses = {
        'pending': 'bg-yellow-100 text-yellow-700',
        'in_progress': 'bg-blue-100 text-blue-700',
        'completed': 'bg-green-100 text-green-700'
      };
      return statusClasses[status] || 'bg-gray-100 text-gray-700';
    },

    async createTask() {
      this.formError = null;
      this.errors = {};
      this.creating = true;

      if (!this.newTask.title.trim()) {
        this.formError = 'Task title is required';
        this.creating = false;
        return;
      }

      // Check if we have the required fields
      if (!this.newTask.company_id || !this.newTask.project_id) {
        this.formError = 'Project selection is required. Please select a project and try again.';
        this.creating = false;
        return;
      }

      console.log('Creating task with data:', this.newTask);

      try {
        const { data } = await axios.post('/api/tasks', this.newTask);

        console.log(data);
        // Add the new task to the list
        this.tasks.unshift(data.data);

        // Close modal and reset form
        this.closeCreateModal();

        console.log('Task created successfully');

      } catch (err) {
        if (err.response?.status === 422) {
          // Validation errors
          this.errors = err.response.data.errors || {};
          this.formError = err.response.data.message || 'Validation failed';
        } else {
          this.formError = err.response?.data?.message || err.message || 'Failed to create task';
        }
      } finally {
        this.creating = false;
      }
    },

    closeCreateModal() {
      this.showCreateModal = false;
      this.newTask = {
        title: '',
        description: '',
        status: 'pending',
        project_id: this.id, // Default to current project
        company_id: this.project?.company_id || null,
        created_by: 1,
        assigned_users: []
      };
      this.errors = {};
      this.formError = null;
    },

    editTask(task) {
      this.editingTask = {
        id: task.id,
        title: task.title,
        description: task.description || '',
        status: task.status || 'pending',
        project_id: task.project_id,
        company_id: task.company_id,
        created_by: task.created_by,
        assigned_users: task.assigned_users ? task.assigned_users.map(user => user.id) : []
      };
      this.showEditModal = true;
      this.editErrors = {};
      this.editFormError = null;
    },

    async updateTask() {
      this.editFormError = null;
      this.editErrors = {};
      this.updating = true;

      if (!this.editingTask.title.trim()) {
        this.editFormError = 'Task title is required';
        this.updating = false;
        return;
      }

      // Check if we have the required fields
      if (!this.editingTask.project_id) {
        this.editFormError = 'Project selection is required. Please select a project and try again.';
        this.updating = false;
        return;
      }

      try {
        const { data } = await axios.put(`/api/tasks/${this.editingTask.id}`, {
          title: this.editingTask.title,
          description: this.editingTask.description,
          status: this.editingTask.status,
          project_id: this.editingTask.project_id,
          company_id: this.editingTask.company_id,
          created_by: this.editingTask.created_by
        });

        // Update the task in the list
        const index = this.tasks.findIndex(t => t.id === this.editingTask.id);
        if (index !== -1) {
          this.tasks.splice(index, 1, data.data);
        }

        // Close modal and reset form
        this.closeEditModal();
        console.log('Task updated successfully');

      } catch (err) {
        if (err.response?.status === 404) {
          this.editFormError = 'Task not found. It may have been deleted.';
          // Refresh the task list to get updated data
          this.fetchProjectTasks();
        } else if (err.response?.status === 422) {
          this.editErrors = err.response.data.errors || {};
          this.editFormError = err.response.data.message || 'Validation failed';
        } else {
          this.editFormError = err.response?.data?.message || err.message || 'Failed to update task';
        }
      } finally {
        this.updating = false;
      }
    },

    closeEditModal() {
      this.showEditModal = false;
      this.editingTask = {
        id: null,
        title: '',
        description: '',
        status: 'pending',
        project_id: this.id, // Default to current project
        company_id: null,
        created_by: 1,
        assigned_users: []
      };
      this.editErrors = {};
      this.editFormError = null;
    },

    openAssignModal(task) {
      this.selectedTask = task;
      this.selectedUsers = task.assigned_users ? task.assigned_users.map(user => user.id) : [];
      this.showAssignModal = true;
    },

    closeAssignModal() {
      this.showAssignModal = false;
      this.selectedTask = null;
      this.selectedUsers = [];
    },

    async assignUsers() {
      if (!this.selectedTask) return;

      try {
        const { data } = await axios.post(`/api/tasks/${this.selectedTask.id}/assign-users`, {
          user_ids: this.selectedUsers
        });

        // Update the task in the local list
        const taskIndex = this.tasks.findIndex(t => t.id === this.selectedTask.id);
        if (taskIndex !== -1) {
          this.tasks[taskIndex] = data.data;
        }

        this.closeAssignModal();
        console.log('Users assigned successfully');
      } catch (err) {
        console.error('Error assigning users:', err);
        alert('Failed to assign users: ' + (err.response?.data?.message || err.message));
      }
    },

    async deleteTask(taskId) {
      if (!confirm('Are you sure you want to delete this task?')) {
        return;
      }

      try {
        await axios.delete(`/api/tasks/${taskId}`);

        // Remove the task from the list
        this.tasks = this.tasks.filter(t => t.id !== taskId);

        console.log('Task deleted successfully');
      } catch (err) {
        if (err.response?.status === 404) {
          this.error = 'Task not found. It may have been deleted.';
          // Refresh the task list to get updated data
          this.fetchProjectTasks();
        } else {
          this.error = err.response?.data?.message || err.message || 'Failed to delete task';
        }
      }
    },

    async getTask(taskId) {
      try {
        const { data } = await axios.get(`/api/tasks/${taskId}`);
        return data;
      } catch (err) {
        throw new Error(err.response?.data?.message || err.message || 'Failed to fetch task');
      }
    }
  }
};
</script>

<style scoped>
</style>

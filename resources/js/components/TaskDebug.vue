<template>
  <div class="p-4">
    <h2 class="text-xl font-bold mb-4">Task Creation Debug</h2>

    <div class="mb-4">
      <h3 class="font-semibold mb-2">Auth State:</h3>
      <pre class="bg-gray-100 p-2 rounded">{{ JSON.stringify($store.state.auth, null, 2) }}</pre>
    </div>

    <div class="mb-4">
      <h3 class="font-semibold mb-2">New Task Data:</h3>
      <pre class="bg-gray-100 p-2 rounded">{{ JSON.stringify(newTask, null, 2) }}</pre>
    </div>

    <div class="mb-4">
      <button @click="testTaskCreation" class="bg-blue-500 text-white px-4 py-2 rounded">
        Test Task Creation
      </button>
    </div>

    <div v-if="result" class="mb-4">
      <h3 class="font-semibold mb-2">Result:</h3>
      <pre class="bg-gray-100 p-2 rounded">{{ JSON.stringify(result, null, 2) }}</pre>
    </div>

    <div v-if="error" class="mb-4">
      <h3 class="font-semibold mb-2 text-red-600">Error:</h3>
      <pre class="bg-red-100 p-2 rounded text-red-800">{{ JSON.stringify(error, null, 2) }}</pre>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'TaskDebug',
  data() {
    return {
      newTask: {
        title: 'Debug Test Task',
        description: 'Testing task creation',
        status: 'pending',
        project_id: 5,
        company_id: null
      },
      result: null,
      error: null
    }
  },
  mounted() {
    // Set company_id from auth state
    if (this.$store.state.auth.user && this.$store.state.auth.user.company_id) {
      this.newTask.company_id = this.$store.state.auth.user.company_id
    }
  },
  methods: {
    async testTaskCreation() {
      this.result = null
      this.error = null

      try {
        console.log('Sending task data:', this.newTask)
        const response = await axios.post('/api/tasks', this.newTask)
        this.result = response.data
        console.log('Task creation successful:', response.data)
      } catch (err) {
        this.error = err.response?.data || err.message
        console.error('Task creation failed:', err)
      }
    }
  }
}
</script>

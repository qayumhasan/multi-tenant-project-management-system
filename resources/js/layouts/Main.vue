<template>
    <div class="p-6">
        <nav class="mb-6">
            <ul class="flex space-x-6 bg-gray-100 rounded-lg px-4 py-2">
                <li>
                    <router-link to="/" class="text-gray-700 hover:text-blue-600 font-medium" active-class="text-blue-600" exact>Home</router-link>
                </li>
                <li>
                    <router-link to="/companies" class="text-gray-700 hover:text-blue-600 font-medium" active-class="text-blue-600">Companies</router-link>
                </li>
                <li>
                    <router-link to="/login" class="text-gray-700 hover:text-blue-600 font-medium" active-class="text-blue-600">Login</router-link>
                </li>
            </ul>
        </nav>
        <router-view />
    </div>
</template>

<script setup>
</script>

<style scoped>
</style>

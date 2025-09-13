<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <Link :href="route('dashboard')" class="flex-shrink-0 flex items-center">
              <h1 class="text-xl font-bold text-indigo-600">Vector Gallery</h1>
            </Link>
            
            <div class="ml-10 flex items-center space-x-4">
              <Link
                :href="route('dashboard')"
                :class="[
                  'px-3 py-2 rounded-md text-sm font-medium transition-colors',
                  $page.component === 'Dashboard'
                    ? 'bg-indigo-100 text-indigo-700'
                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'
                ]"
              >
                Gallery
              </Link>
              <Link
                :href="route('search')"
                :class="[
                  'px-3 py-2 rounded-md text-sm font-medium transition-colors',
                  $page.component === 'Search'
                    ? 'bg-indigo-100 text-indigo-700'
                    : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100'
                ]"
              >
                Search
              </Link>
            </div>
          </div>

          <div class="flex items-center space-x-4">
            <div v-if="$page.props.auth.user" class="flex items-center space-x-4">
              <span class="text-sm text-gray-700">{{ $page.props.auth.user.name }}</span>
              <Link
                :href="route('logout')"
                method="post"
                class="text-sm text-gray-500 hover:text-gray-700"
              >
                Logout
              </Link>
            </div>
            <div v-else class="flex items-center space-x-4">
              <Link
                :href="route('login')"
                class="text-sm text-gray-500 hover:text-gray-700"
              >
                Login
              </Link>
              <Link
                :href="route('register')"
                class="text-sm bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700"
              >
                Register
              </Link>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <main>
      <slot />
    </main>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  title: String,
})
</script>
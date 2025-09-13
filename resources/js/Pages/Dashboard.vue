<template>
  <AppLayout title="Vector Search Gallery">
    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
          <div class="md:flex md:items-center md:justify-between">
            <div class="flex-1 min-w-0">
              <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                Image Gallery
              </h2>
              <p class="mt-1 text-sm text-gray-500">
                Browse and search through {{ images.total }} images with AI-powered similarity
              </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
              <UploadModal @uploaded="handleImageUploaded" />
              <Link 
                :href="route('search')"
                class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
              >
                <MagnifyingGlassIcon class="-ml-1 mr-2 h-4 w-4" />
                Vector Search
              </Link>
            </div>
          </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-8 p-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
              <label for="album" class="block text-sm font-medium text-gray-700 mb-1">Album</label>
              <select
                v-model="filters.album"
                @change="applyFilters"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
              >
                <option value="">All Albums</option>
                <option v-for="album in albums" :key="album" :value="album">{{ album }}</option>
              </select>
            </div>
            <div>
              <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
              <select
                v-model="filters.tags"
                @change="applyFilters"
                multiple
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
              >
                <option v-for="tag in tags" :key="tag" :value="tag">{{ tag }}</option>
              </select>
            </div>
            <div>
              <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
              <input
                v-model="filters.date_from"
                @change="applyFilters"
                type="date"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
              >
            </div>
            <div>
              <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
              <input
                v-model="filters.date_to"
                @change="applyFilters"
                type="date"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
              >
            </div>
          </div>
          <div class="mt-4 flex justify-end">
            <button
              @click="clearFilters"
              class="text-sm text-indigo-600 hover:text-indigo-500 transition-colors"
            >
              Clear all filters
            </button>
          </div>
        </div>

        <!-- Image Grid -->
        <div v-if="images.data.length > 0" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
          <div
            v-for="image in images.data"
            :key="image.id"
            class="group relative bg-white rounded-lg shadow hover:shadow-md transition-shadow"
          >
            <div class="aspect-square overflow-hidden rounded-t-lg">
              <img
                :src="image.url"
                :alt="image.title || 'Image'"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
              >
            </div>
            <div class="p-3">
              <h3 class="text-sm font-medium text-gray-900 truncate">
                {{ image.title || 'Untitled' }}
              </h3>
              <p class="text-xs text-gray-500 mt-1">
                {{ image.album || 'No Album' }}
              </p>
              <div v-if="image.tags && image.tags.length > 0" class="flex flex-wrap gap-1 mt-2">
                <span
                  v-for="tag in image.tags.slice(0, 2)"
                  :key="tag"
                  class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800"
                >
                  {{ tag }}
                </span>
                <span
                  v-if="image.tags.length > 2"
                  class="text-xs text-gray-400"
                >
                  +{{ image.tags.length - 2 }}
                </span>
              </div>
            </div>
            
            <!-- Delete button -->
            <button
              v-if="$page.props.auth.user"
              @click="deleteImage(image)"
              class="absolute top-2 right-2 p-1.5 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600"
            >
              <XMarkIcon class="h-4 w-4" />
            </button>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center py-12">
          <PhotoIcon class="mx-auto h-12 w-12 text-gray-400" />
          <h3 class="mt-2 text-sm font-medium text-gray-900">No images found</h3>
          <p class="mt-1 text-sm text-gray-500">
            Upload your first image to get started with vector similarity search.
          </p>
          <div class="mt-6">
            <UploadModal @uploaded="handleImageUploaded" />
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="images.data.length > 0 && (images.prev_page_url || images.next_page_url)" class="mt-8">
          <nav class="flex items-center justify-between">
            <div class="flex-1 flex justify-between sm:hidden">
              <Link
                v-if="images.prev_page_url"
                :href="images.prev_page_url"
                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
              >
                Previous
              </Link>
              <Link
                v-if="images.next_page_url"
                :href="images.next_page_url"
                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
              >
                Next
              </Link>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p class="text-sm text-gray-700">
                  Showing
                  <span class="font-medium">{{ images.from }}</span>
                  to
                  <span class="font-medium">{{ images.to }}</span>
                  of
                  <span class="font-medium">{{ images.total }}</span>
                  results
                </p>
              </div>
              <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                  <Link
                    v-if="images.prev_page_url"
                    :href="images.prev_page_url"
                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                  >
                    Previous
                  </Link>
                  <Link
                    v-if="images.next_page_url"
                    :href="images.next_page_url"
                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
                  >
                    Next
                  </Link>
                </nav>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import UploadModal from '@/Components/UploadModal.vue'
import { PhotoIcon, MagnifyingGlassIcon, XMarkIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
  images: Object,
  albums: Array,
  tags: Array,
  filters: Object,
})

const filters = reactive({
  album: props.filters.album || '',
  tags: props.filters.tags || [],
  date_from: props.filters.date_from || '',
  date_to: props.filters.date_to || '',
})

function applyFilters() {
  router.get(route('dashboard'), filters, {
    preserveState: true,
    replace: true,
  })
}

function clearFilters() {
  Object.keys(filters).forEach(key => {
    filters[key] = Array.isArray(filters[key]) ? [] : ''
  })
  applyFilters()
}

function handleImageUploaded() {
  router.reload()
}

function deleteImage(image) {
  if (confirm('Are you sure you want to delete this image?')) {
    router.delete(route('images.destroy', image.id))
  }
}
</script>
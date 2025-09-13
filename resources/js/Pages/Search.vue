<template>
  <AppLayout title="Vector Search">
    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
          <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-900 sm:text-4xl">
              AI-Powered Image Search
            </h1>
            <p class="mt-3 text-lg text-gray-500">
              Find similar images using text descriptions or upload a reference image
            </p>
          </div>
        </div>

        <!-- Search Interface -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
          <div class="max-w-2xl mx-auto">
            <!-- Tab Navigation -->
            <div class="flex rounded-lg bg-gray-100 p-1 mb-6">
              <button
                @click="activeTab = 'text'"
                :class="[
                  'flex-1 py-2 px-4 text-sm font-medium rounded-md transition-colors',
                  activeTab === 'text'
                    ? 'bg-white text-indigo-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'
                ]"
              >
                <MagnifyingGlassIcon class="h-4 w-4 inline mr-2" />
                Text Search
              </button>
              <button
                @click="activeTab = 'image'"
                :class="[
                  'flex-1 py-2 px-4 text-sm font-medium rounded-md transition-colors',
                  activeTab === 'image'
                    ? 'bg-white text-indigo-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'
                ]"
              >
                <PhotoIcon class="h-4 w-4 inline mr-2" />
                Image Search
              </button>
            </div>

            <!-- Text Search -->
            <div v-if="activeTab === 'text'" class="space-y-4">
              <div>
                <label for="query" class="block text-sm font-medium text-gray-700 mb-2">
                  Describe what you're looking for
                </label>
                <div class="relative">
                  <input
                    v-model="textQuery"
                    @keyup.enter="performTextSearch"
                    type="text"
                    placeholder="e.g., sunset over mountains, happy dog, red sports car..."
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 pr-12"
                  >
                  <button
                    @click="performTextSearch"
                    :disabled="!textQuery.trim() || isSearching"
                    class="absolute right-2 top-1/2 transform -translate-y-1/2 p-2 text-indigo-600 hover:text-indigo-700 disabled:text-gray-400 disabled:cursor-not-allowed"
                  >
                    <MagnifyingGlassIcon class="h-5 w-5" />
                  </button>
                </div>
              </div>
            </div>

            <!-- Image Search -->
            <div v-if="activeTab === 'image'" class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Upload a reference image
                </label>
                <div
                  @drop="handleImageDrop"
                  @dragover.prevent
                  @dragenter.prevent
                  class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-300 transition-colors"
                >
                  <input
                    ref="imageInput"
                    @change="handleImageSelect"
                    type="file"
                    accept="image/*"
                    class="hidden"
                  >
                  
                  <div v-if="!selectedImage">
                    <PhotoIcon class="mx-auto h-12 w-12 text-gray-400" />
                    <p class="mt-2 text-sm text-gray-500">
                      <button @click="$refs.imageInput.click()" class="text-indigo-600 hover:text-indigo-500">
                        Click to upload
                      </button>
                      or drag and drop an image here
                    </p>
                    <p class="text-xs text-gray-400 mt-1">PNG, JPG, WebP up to 5MB</p>
                  </div>
                  
                  <div v-else class="space-y-4">
                    <img
                      :src="selectedImagePreview"
                      alt="Selected image"
                      class="mx-auto h-32 w-32 object-cover rounded-lg"
                    >
                    <div class="flex justify-center space-x-4">
                      <button
                        @click="performImageSearch"
                        :disabled="isSearching"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center"
                      >
                        <MagnifyingGlassIcon class="h-4 w-4 mr-2" />
                        Find Similar
                      </button>
                      <button
                        @click="clearSelectedImage"
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-md hover:bg-gray-50"
                      >
                        <XMarkIcon class="h-4 w-4 mr-2" />
                        Remove
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="isSearching" class="text-center py-12">
          <div class="inline-flex items-center justify-center w-8 h-8 text-indigo-600">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
          </div>
          <p class="mt-2 text-gray-600">Searching for similar images...</p>
        </div>

        <!-- Search Results -->
        <div v-if="searchResults.length > 0 && !isSearching" class="space-y-6">
          <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900">
              Search Results ({{ searchResults.length }})
            </h2>
            <p class="text-sm text-gray-500">
              Query: "{{ lastQuery }}"
            </p>
          </div>
          
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
            <div
              v-for="result in searchResults"
              :key="result.image.id"
              class="group relative bg-white rounded-lg shadow hover:shadow-md transition-shadow"
            >
              <div class="aspect-square overflow-hidden rounded-t-lg">
                <img
                  :src="result.image.url"
                  :alt="result.image.title || 'Similar image'"
                  class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-200"
                >
              </div>
              <div class="p-3">
                <h3 class="text-sm font-medium text-gray-900 truncate">
                  {{ result.image.title || 'Untitled' }}
                </h3>
                <div class="flex items-center justify-between mt-2">
                  <span class="text-xs text-gray-500">
                    {{ result.image.album || 'No Album' }}
                  </span>
                  <div class="flex items-center">
                    <div class="w-2 h-2 rounded-full mr-1" :class="getSimilarityColor(result.similarity)"></div>
                    <span class="text-xs font-medium text-gray-600">
                      {{ Math.round(result.similarity * 100) }}%
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Empty Results -->
        <div v-if="searchResults.length === 0 && !isSearching && hasSearched" class="text-center py-12">
          <MagnifyingGlassIcon class="mx-auto h-12 w-12 text-gray-400" />
          <h3 class="mt-2 text-lg font-medium text-gray-900">No similar images found</h3>
          <p class="mt-1 text-gray-500">Try a different search query or upload a different image.</p>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import { MagnifyingGlassIcon, PhotoIcon, XMarkIcon } from '@heroicons/vue/24/outline'
import axios from 'axios'

const activeTab = ref('text')
const textQuery = ref('')
const selectedImage = ref(null)
const selectedImagePreview = ref('')
const searchResults = ref([])
const isSearching = ref(false)
const hasSearched = ref(false)
const lastQuery = ref('')

function handleImageSelect(event) {
  const file = event.target.files[0]
  if (file) {
    selectedImage.value = file
    selectedImagePreview.value = URL.createObjectURL(file)
  }
}

function handleImageDrop(event) {
  event.preventDefault()
  const file = event.dataTransfer.files[0]
  if (file && file.type.startsWith('image/')) {
    selectedImage.value = file
    selectedImagePreview.value = URL.createObjectURL(file)
  }
}

function clearSelectedImage() {
  selectedImage.value = null
  selectedImagePreview.value = ''
  if (selectedImagePreview.value) {
    URL.revokeObjectURL(selectedImagePreview.value)
  }
}

async function performTextSearch() {
  if (!textQuery.value.trim()) return
  
  isSearching.value = true
  hasSearched.value = true
  lastQuery.value = textQuery.value
  
  try {
    const formData = new FormData()
    formData.append('query', textQuery.value)
    
    const response = await axios.post('/api/search/vector', formData)
    searchResults.value = response.data.results
  } catch (error) {
    console.error('Search failed:', error)
    searchResults.value = []
  } finally {
    isSearching.value = false
  }
}

async function performImageSearch() {
  if (!selectedImage.value) return
  
  isSearching.value = true
  hasSearched.value = true
  lastQuery.value = 'Image similarity search'
  
  try {
    const formData = new FormData()
    formData.append('image', selectedImage.value)
    
    const response = await axios.post('/api/search/vector', formData)
    searchResults.value = response.data.results
  } catch (error) {
    console.error('Search failed:', error)
    searchResults.value = []
  } finally {
    isSearching.value = false
  }
}

function getSimilarityColor(similarity) {
  if (similarity >= 0.8) return 'bg-green-500'
  if (similarity >= 0.6) return 'bg-yellow-500'
  if (similarity >= 0.4) return 'bg-orange-500'
  return 'bg-red-500'
}
</script>
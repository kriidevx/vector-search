<template>
  <div>
    <button
      @click="isOpen = true"
      type="button"
      class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors"
    >
      <CloudArrowUpIcon class="-ml-1 mr-2 h-4 w-4" />
      Upload Image
    </button>

    <!-- Modal -->
    <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="isOpen = false"></div>
        
        <div class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
            <div>
              <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                Upload New Image
              </h3>
              
              <!-- Image Upload -->
              <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Image File *
                </label>
                <div
                  @drop="handleDrop"
                  @dragover.prevent
                  @dragenter.prevent
                  class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-indigo-300 transition-colors"
                >
                  <input
                    ref="fileInput"
                    @change="handleFileSelect"
                    type="file"
                    accept="image/*"
                    class="hidden"
                    required
                  >
                  
                  <div v-if="!form.image">
                    <PhotoIcon class="mx-auto h-8 w-8 text-gray-400" />
                    <p class="mt-1 text-sm text-gray-500">
                      <button @click="$refs.fileInput.click()" type="button" class="text-indigo-600 hover:text-indigo-500">
                        Click to upload
                      </button>
                      or drag and drop
                    </p>
                  </div>
                  
                  <div v-else class="space-y-2">
                    <img
                      :src="imagePreview"
                      alt="Preview"
                      class="mx-auto h-20 w-20 object-cover rounded"
                    >
                    <p class="text-sm text-gray-600">{{ form.image.name }}</p>
                    <button
                      @click="clearImage"
                      type="button"
                      class="text-xs text-red-600 hover:text-red-500"
                    >
                      Remove
                    </button>
                  </div>
                </div>
              </div>

              <!-- Title -->
              <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                  Title
                </label>
                <input
                  v-model="form.title"
                  type="text"
                  id="title"
                  class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                  placeholder="Enter image title"
                >
              </div>

              <!-- Description -->
              <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                  Description
                </label>
                <textarea
                  v-model="form.description"
                  id="description"
                  rows="3"
                  class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                  placeholder="Describe the image content"
                ></textarea>
              </div>

              <!-- Album -->
              <div class="mb-4">
                <label for="album" class="block text-sm font-medium text-gray-700 mb-1">
                  Album
                </label>
                <input
                  v-model="form.album"
                  type="text"
                  id="album"
                  class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                  placeholder="Album name"
                >
              </div>

              <!-- Tags -->
              <div class="mb-6">
                <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">
                  Tags
                </label>
                <input
                  v-model="tagsInput"
                  @input="updateTags"
                  type="text"
                  id="tags"
                  class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                  placeholder="Enter tags separated by commas"
                >
                <div v-if="form.tags.length > 0" class="flex flex-wrap gap-1 mt-2">
                  <span
                    v-for="tag in form.tags"
                    :key="tag"
                    class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-indigo-100 text-indigo-800"
                  >
                    {{ tag }}
                  </span>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3">
              <button
                @click="isOpen = false"
                type="button"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              >
                Cancel
              </button>
              <button
                type="submit"
                :disabled="!form.image || isUploading"
                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <span v-if="isUploading">Uploading...</span>
                <span v-else>Upload</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { router } from '@inertiajs/vue3'
import { CloudArrowUpIcon, PhotoIcon } from '@heroicons/vue/24/outline'

const emit = defineEmits(['uploaded'])

const isOpen = ref(false)
const isUploading = ref(false)
const imagePreview = ref('')
const tagsInput = ref('')

const form = reactive({
  image: null,
  title: '',
  description: '',
  album: '',
  tags: [],
})

function handleFileSelect(event) {
  const file = event.target.files[0]
  if (file) {
    form.image = file
    imagePreview.value = URL.createObjectURL(file)
  }
}

function handleDrop(event) {
  event.preventDefault()
  const file = event.dataTransfer.files[0]
  if (file && file.type.startsWith('image/')) {
    form.image = file
    imagePreview.value = URL.createObjectURL(file)
  }
}

function clearImage() {
  form.image = null
  if (imagePreview.value) {
    URL.revokeObjectURL(imagePreview.value)
    imagePreview.value = ''
  }
}

function updateTags() {
  form.tags = tagsInput.value
    .split(',')
    .map(tag => tag.trim())
    .filter(tag => tag.length > 0)
}

function handleSubmit() {
  if (!form.image) return
  
  isUploading.value = true
  
  const formData = new FormData()
  formData.append('image', form.image)
  formData.append('title', form.title)
  formData.append('description', form.description)
  formData.append('album', form.album)
  
  form.tags.forEach((tag, index) => {
    formData.append(`tags[${index}]`, tag)
  })
  
  router.post(route('images.store'), formData, {
    onSuccess: () => {
      resetForm()
      isOpen.value = false
      emit('uploaded')
    },
    onError: (errors) => {
      console.error('Upload failed:', errors)
    },
    onFinish: () => {
      isUploading.value = false
    },
  })
}

function resetForm() {
  form.image = null
  form.title = ''
  form.description = ''
  form.album = ''
  form.tags = []
  tagsInput.value = ''
  if (imagePreview.value) {
    URL.revokeObjectURL(imagePreview.value)
    imagePreview.value = ''
  }
}
</script>
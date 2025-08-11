<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import TextInput from '@/Components/TextInput.vue'
import Notification from '@/Components/Notification.vue'
import Input from '@/Components/ui/input/Input.vue'
import Textarea from '@/Components/ui/textarea/Textarea.vue'

const form = useForm({
    phone: '',
    message: '',
})

const success = ref('')
const error = ref('')

function send() {
    form.post(route('whatsapp.send'), {
        onSuccess: (page) => {
            success.value = page.props.success || 'Message sent successfully!'
            error.value = ''
            form.reset()
        },
        onError: (errors) => {
            error.value = form.errors.message || 'Failed to send message.'
            success.value = ''
        }
    })
}
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Send WhatsApp Message</h1>
    </template>
    <div class="max-w-lg mx-auto mt-10">
      <Notification v-if="success" :message="success" type="success" />
      <Notification v-if="error" :message="error" type="error" />
      <form @submit.prevent="send" class="bg-white dark:bg-gray-900 rounded-xl shadow-lg p-8 space-y-6 border dark:border-gray-800">
        <div>
          <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Phone Number</label>
          <Input
            id="phone"
            v-model="form.phone"
            type="text"
            placeholder="e.g. 2557XXXXXXX"
            class="w-full"
            autofocus
          />
          <div v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</div>
        </div>
        <div>
          <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">Message</label>
          <Textarea
            id="message"
            v-model="form.message"
            rows="4"
            placeholder="Your message..."
            class="w-full rounded-md border-gray-300 dark:border-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-800 dark:text-gray-100"
          />
          <div v-if="form.errors.message" class="text-red-500 text-xs mt-1">{{ form.errors.message }}</div>
        </div>
        <div class="flex justify-end">
          <button
            type="submit"
            :disabled="form.processing"
            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow disabled:opacity-50"
          >
            <span v-if="form.processing">Sending...</span>
            <span v-else>Send</span>
          </button>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

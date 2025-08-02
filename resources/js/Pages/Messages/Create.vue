<script setup lang='ts'>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref } from 'vue';
import { Textarea } from '@/Components/ui/textarea';
import  {useForm} from '@inertiajs/vue3';

const props = defineProps<{
    receivers: string[]
}>();

const selectedReceiver = ref('');
const messageText = ref('');

const form = useForm({
    receiver: '',
    message: ''
})

const submitForm = () => {
   form.post(route('messages.store'), {

   })
};
</script>

<template>
    <AuthenticatedLayout>
        <div class='max-w-2xl mx-auto p-4'>
            <form @submit.prevent='submitForm' class='space-y-4 bg-white dark:bg-gray-900 p-6 rounded-lg shadow-sm'>
                <div>
                    <label for='receiver' class='block text-sm font-medium text-gray-700 dark:text-gray-200'>Select Receiver</label>
                    <select
                        id='receiver'
                        v-model='selectedReceiver'
                        class='mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500'
                        required
                    >
                        <option value='' disabled>Select a phone number</option>
                        <option v-for='receiver in receivers' :key='receiver' :value='receiver'>
                            {{ receiver }}
                        </option>
                    </select>
                </div>
                <div>
                    <label for='message' class='block text-sm font-medium text-gray-700 dark:text-gray-200'>Message</label>
                    <Textarea
                        id='message'
                        v-model='messageText'
                        rows='4'
                        class='mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500'
                        required
                    ></Textarea>
                </div>
                <div>
                    <button
                        type='submit'
                        class='inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2'
                    >
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>

</style>

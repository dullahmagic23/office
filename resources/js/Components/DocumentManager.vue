<script setup>
import { ref, onMounted } from 'vue';

const props = defineProps({
  type: String, // e.g. 'App\\Models\\Order'
  id: Number,
});

const documents = ref([]);
const uploading = ref(false);
const fileInput = ref(null);

const fetchDocuments = async () => {
  const res = await fetch(`/documents?type=${encodeURIComponent(props.type)}&id=${props.id}`);
  documents.value = await res.json();
};

const upload = async (e) => {
  const file = e.target.files[0];
  if (!file) return;
  uploading.value = true;
  const form = new FormData();
  form.append('file', file);
  form.append('type', props.type);
  form.append('id', props.id);
  await fetch('/documents', { method: 'POST', body: form });
  uploading.value = false;
  fileInput.value.value = '';
  fetchDocuments();
};

const download = (doc) => {
  window.open(`/documents/${doc.id}/download`, '_blank');
};

const remove = async (doc) => {
  if (confirm('Delete this document?')) {
    await fetch(`/documents/${doc.id}`, { method: 'DELETE' });
    fetchDocuments();
  }
};

onMounted(fetchDocuments);
</script>

<template>
  <div>
    <div class="flex items-center gap-4 mb-4">
      <input ref="fileInput" type="file" @change="upload" class="block" :disabled="uploading" />
      <span v-if="uploading" class="text-sm text-gray-500">Uploading...</span>
    </div>
    <ul v-if="documents.length" class="divide-y divide-gray-100 bg-white rounded-xl shadow">
      <li v-for="doc in documents" :key="doc.id" class="flex items-center gap-4 p-4">
        <div class="flex-shrink-0">
          <svg v-if="doc.mimetype.startsWith('image/')" class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2z" /><path stroke-linecap="round" stroke-linejoin="round" d="M8 11l4 4 4-4" /></svg>
          <svg v-else-if="doc.mimetype === 'application/pdf'" class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
          <svg v-else class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M4 12V8a2 2 0 012-2h12a2 2 0 012 2v4M4 12h16" /></svg>
        </div>
        <div class="flex-1 min-w-0">
          <div class="font-medium text-gray-800 truncate">{{ doc.filename }}</div>
          <div class="text-xs text-gray-400">{{ (doc.size/1024).toFixed(1) }} KB &middot; {{ new Date(doc.created_at).toLocaleDateString() }}</div>
        </div>
        <button @click="download(doc)" class="text-indigo-600 hover:underline text-xs mr-2">Download</button>
        <button @click="remove(doc)" class="text-red-500 hover:underline text-xs">Delete</button>
      </li>
    </ul>
    <div v-else class="text-gray-400 text-center py-8">No documents uploaded.</div>
  </div>
</template>

<style scoped>
</style>

<script setup>
import { ref, onMounted } from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import interactionPlugin from '@fullcalendar/interaction'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'



import { usePage } from '@inertiajs/vue3'
const showEventModal = ref(false)
const selectedEvent = ref(null)

// Use events from Inertia props

const events = ref(Array.isArray(usePage().props.events) ? usePage().props.events : [])
console.log('Calendar events:', events.value)

const calendarOptions = {
  plugins: [dayGridPlugin, interactionPlugin],
  initialView: 'dayGridMonth',
  editable: true,
  selectable: true,
  events: events.value,
  eventDrop(info) {
    if (info.event.url) {
      window.open(info.event.url, '_blank')
    } else {
      alert(`Event '${info.event.title}' moved to ${info.event.start.toISOString().slice(0, 10)}`)
    }
  },
  eventClick(info) {
    selectedEvent.value = {
      title: info.event.title,
      start: info.event.startStr,
      end: info.event.endStr,
      url: info.event.url,
      color: info.event.backgroundColor || info.event.color,
      extendedProps: info.event.extendedProps
    }
    showEventModal.value = true
  }
}

function closeModal() {
  showEventModal.value = false
  selectedEvent.value = null
}
</script>

<template>
  <Head title="Calendar" />
  <AuthenticatedLayout>
  <div class="p-8 max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Calendar & Scheduling</h1>
  <FullCalendar :options="calendarOptions" :key="(events.value && events.value.length) ? events.value.length : 0" />
    <div class="mt-6 text-gray-500 text-sm">
      <p>Drag and drop events to reschedule. Click an event for details. Integrate with your backend for real data.</p>
  <pre class="text-xs text-gray-400 mt-2">Events: {{ Array.isArray(events.value) ? events.value : 'No events' }}</pre>
    </div>
    <!-- Event Details Modal -->
    <div v-if="showEventModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg p-6 min-w-[320px] max-w-md relative">
        <button @click="closeModal" class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 text-xl">&times;</button>
        <h2 class="text-xl font-bold mb-2" :style="selectedEvent?.color ? { color: selectedEvent.color } : {}">{{ selectedEvent?.title }}</h2>
        <div class="mb-2">
          <span class="font-semibold">Date:</span>
          <span>{{ selectedEvent?.start }}</span>
        </div>
        <div v-if="selectedEvent?.end && selectedEvent?.end !== selectedEvent?.start" class="mb-2">
          <span class="font-semibold">End:</span>
          <span>{{ selectedEvent?.end }}</span>
        </div>
        <div v-if="selectedEvent?.url" class="mb-2">
          <a :href="selectedEvent.url" target="_blank" class="text-blue-600 underline">View Details</a>
        </div>
        <div v-if="selectedEvent?.extendedProps">
          <div v-for="(val, key) in selectedEvent.extendedProps" :key="key" class="text-sm text-gray-600">
            <span class="font-semibold">{{ key }}:</span> {{ val }}
          </div>
        </div>
      </div>
    </div>
  </div>
  </AuthenticatedLayout>
</template>

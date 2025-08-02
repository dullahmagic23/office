<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { GridLayout, GridItem } from 'vue3-grid-layout';
import axios from 'axios';

const layout = ref([]);
const widgets = ref([
  { i: 'revenue', x: 0, y: 0, w: 4, h: 2, type: 'revenue' },
  { i: 'orders', x: 4, y: 0, w: 4, h: 2, type: 'orders' },
  { i: 'clients', x: 8, y: 0, w: 4, h: 2, type: 'clients' },
]);
const loading = ref(false);

function getDefaultLayout() {
  // Always return at least one widget
  if (widgets.value.length === 0) {
    return [{ i: 'default', x: 0, y: 0, w: 4, h: 2, type: 'default' }];
  }
  return widgets.value;
}

function ensureArray(val) {
  if (Array.isArray(val) && val.length > 0) return val;
  return getDefaultLayout();
}

const fetchLayout = async () => {
  loading.value = true;
  try {
    const res = await axios.get('/dashboard-layout');
    const data = res.data;
    if (data && Array.isArray(data.layout) && data.layout.length > 0) {
      layout.value = data.layout;
    } else {
      layout.value = getDefaultLayout();
    }
  } catch (e) {
    layout.value = getDefaultLayout();
  }
  loading.value = false;
};

const saveLayout = async () => {
  loading.value = true;
  try {
    await axios.post('/dashboard-layout', { layout: layout.value });
  } catch (e) {}
  loading.value = false;
};

onMounted(fetchLayout);

// Ensure layout is never empty or non-array
watch(layout, (newVal) => {
  if (!Array.isArray(newVal) || newVal.length === 0) {
    layout.value = getDefaultLayout();
  }
});

function onLayoutUpdated(newLayout) {
  layout.value = ensureArray(newLayout);
  saveLayout();
}

function getWidgetComponent(type) {
  if (type === 'revenue') return {
    template: '<div><span class="font-bold text-lg">Revenue</span><br><span class="text-green-600">TZS 0</span></div>'
  };
  if (type === 'orders') return {
    template: '<div><span class="font-bold text-lg">Orders</span><br><span class="text-blue-600">0</span></div>'
  };
  if (type === 'clients') return {
    template: '<div><span class="font-bold text-lg">Clients</span><br><span class="text-indigo-600">0</span></div>'
  };
  return {
    template: '<div>Widget</div>'
  };
}

const hasLayout = computed(() => Array.isArray(layout.value) && layout.value.length > 0);
</script>

<template>
  <Head title="Customizable Dashboard" />
  <AuthenticatedLayout>
    <div class="p-8 max-w-7xl mx-auto">
      <h1 class="text-3xl font-bold mb-6">Customizable Dashboard</h1>
      <div v-if="loading" class="text-gray-400">Loading...</div>
      <div v-else>
        <GridLayout
          v-if="hasLayout"
          :layout="layout"
          :col-num="12"
          :row-height="60"
          :is-draggable="true"
          :is-resizable="true"
          :vertical-compact="true"
          :use-css-transforms="true"
          @layout-updated="onLayoutUpdated"
          style="background: #f9fafb; border-radius: 12px; min-height: 400px;"
        >
          <GridItem v-for="item in layout" :key="item.i" :x="item.x" :y="item.y" :w="item.w" :h="item.h" :i="item.i">
            <div class="bg-white rounded shadow p-4 h-full flex flex-col justify-center items-center">
              <component :is="getWidgetComponent(item.type)" />
            </div>
          </GridItem>
        </GridLayout>
        <div v-else class="text-gray-400 text-center py-8">No widgets to display.</div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.grid-layout {
  min-height: 400px;
}
</style>

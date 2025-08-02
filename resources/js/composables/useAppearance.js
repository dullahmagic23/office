import { ref, watchEffect } from 'vue';

const appearance = ref(localStorage.getItem('appearance') || 'dark');

function updateAppearance(value) {
    appearance.value = value;
    localStorage.setItem('appearance', value);
    applyAppearance();
}


function applyAppearance() {
    const root = document.documentElement;
    if (appearance.value === 'dark') {
        root.classList.add('dark');
    } else {
        root.classList.remove('dark');
    }
}

// Watch for changes
watchEffect(() => {
    applyAppearance();
});


// No longer listen to system changes, dark is default. User can still switch manually.

export function useAppearance() {
    return {
        appearance,
        updateAppearance,
    };
}

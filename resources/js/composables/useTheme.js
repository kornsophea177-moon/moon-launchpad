import { ref, computed } from 'vue';

const theme = ref('light');
let initialized = false;

function applyTheme(value) {
    if (typeof document === 'undefined') return;
    if (value === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
}

export function useTheme() {
    if (!initialized && typeof window !== 'undefined') {
        initialized = true;
        try {
            const saved = localStorage.getItem('moonpad-theme');
            theme.value = saved === 'dark' ? 'dark' : 'light';
        } catch {
            theme.value = 'light';
        }
        applyTheme(theme.value);
    }

    const isDark = computed(() => theme.value === 'dark');

    function setTheme(next) {
        theme.value = next === 'dark' ? 'dark' : 'light';
        applyTheme(theme.value);
        try {
            localStorage.setItem('moonpad-theme', theme.value);
        } catch {
            // ignore storage errors
        }
    }

    function toggleTheme() {
        setTheme(theme.value === 'dark' ? 'light' : 'dark');
    }

    return {
        theme,
        isDark,
        setTheme,
        toggleTheme,
    };
}

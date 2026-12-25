import { reactive } from 'vue';

const state = reactive({
    items: [],
});

let counter = 0;

export function useToast() {
    function push(message, type = 'success', duration = 4200) {
        if (!message) return;
        const id = ++counter;
        state.items.push({ id, message, type });
        setTimeout(() => remove(id), duration);
    }

    function remove(id) {
        const idx = state.items.findIndex((i) => i.id === id);
        if (idx !== -1) state.items.splice(idx, 1);
    }

    return {
        toasts: state.items,
        push,
        remove,
        success: (msg) => push(msg, 'success'),
        error: (msg) => push(msg, 'error', 5500),
        info: (msg) => push(msg, 'info'),
    };
}

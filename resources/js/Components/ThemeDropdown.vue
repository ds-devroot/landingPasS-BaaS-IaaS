<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Sun, Moon, Monitor, ChevronDown } from 'lucide-vue-next';

const theme = ref('system');
const isOpen = ref(false);

const updateTheme = (newTheme) => {
    theme.value = newTheme;
    localStorage.setItem('theme', newTheme);
    
    if (newTheme === 'system') {
        const isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', isDark);
    } else {
        document.documentElement.classList.toggle('dark', newTheme === 'dark');
    }
    isOpen.value = false;
};

const closeDropdown = (e) => {
    if (!e.target.closest('.theme-dropdown-trigger')) {
        isOpen.value = false;
    }
};

onMounted(() => {
    const savedTheme = localStorage.getItem('theme') || 'system';
    theme.value = savedTheme;
    window.addEventListener('click', closeDropdown);
    
    // Listen for system changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (theme.value === 'system') {
            document.documentElement.classList.toggle('dark', e.matches);
        }
    });
});

onUnmounted(() => {
    window.removeEventListener('click', closeDropdown);
});

</script>

<template>
    <div class="relative">
        <button 
            @click.stop="isOpen = !isOpen"
            class="theme-dropdown-trigger flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white/50 dark:bg-slate-900/50 backdrop-blur-md hover:border-indigo-500/30 transition-all group shadow-sm"
            :title="`Theme: ${theme}`"
        >
            <Sun v-if="theme === 'light'" class="w-4 h-4 text-amber-500" />
            <Moon v-else-if="theme === 'dark'" class="w-4 h-4 text-indigo-400" />
            <Monitor v-else class="w-4 h-4 text-slate-400" />
            <ChevronDown class="w-3 h-3 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300 transition-transform duration-300" :class="{ 'rotate-180': isOpen }" />
        </button>

        <!-- Dropdown -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 scale-95 translate-y-2"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition ease-in duration-100"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-2"
        >
            <div v-if="isOpen" class="absolute right-0 mt-3 w-40 bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl py-2 overflow-hidden z-[100] transform-gpu">
                <button 
                    @click="updateTheme('light')"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-bold transition-colors"
                    :class="[theme === 'light' ? 'text-indigo-600 bg-indigo-500/5 dark:bg-indigo-500/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-white']"
                >
                    <Sun class="w-4 h-4" />
                    Light
                </button>
                <button 
                    @click="updateTheme('dark')"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-bold transition-colors"
                    :class="[theme === 'dark' ? 'text-indigo-500 bg-indigo-500/5 dark:bg-indigo-500/10' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-white']"
                >
                    <Moon class="w-4 h-4" />
                    Dark
                </button>
                <button 
                    @click="updateTheme('system')"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-xs font-bold transition-colors border-t border-slate-100 dark:border-slate-800/50 mt-1 pt-3"
                    :class="[theme === 'system' ? 'text-slate-900 dark:text-white bg-slate-100/50 dark:bg-white/5' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-white']"
                >
                    <Monitor class="w-4 h-4" />
                    System
                </button>
            </div>
        </Transition>
    </div>
</template>

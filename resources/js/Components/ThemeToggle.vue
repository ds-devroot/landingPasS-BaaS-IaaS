<script setup>
import { ref, onMounted, watch } from 'vue';
import { Sun, Moon, Monitor } from 'lucide-vue-next';

const theme = ref('system');

const updateTheme = (newTheme) => {
    theme.value = newTheme;
    localStorage.setItem('theme', newTheme);
    
    if (newTheme === 'system') {
        const isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', isDark);
    } else {
        document.documentElement.classList.toggle('dark', newTheme === 'dark');
    }
};

onMounted(() => {
    const savedTheme = localStorage.getItem('theme') || 'system';
    theme.value = savedTheme;
    
    // Listen for system changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        if (theme.value === 'system') {
            document.documentElement.classList.toggle('dark', e.matches);
        }
    });
});

</script>

<template>
    <div class="flex items-center bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-0.5 rounded-xl shadow-sm">
        <button 
            @click="updateTheme('light')"
            class="p-1.5 rounded-[10px] transition-all duration-200 relative group"
            :class="[theme === 'light' ? 'bg-white dark:bg-slate-800 text-indigo-600 shadow-sm' : 'text-slate-400 hover:text-slate-900 dark:hover:text-slate-200']"
            title="Light Mode"
        >
            <Sun class="w-3.5 h-3.5" />
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[9px] font-bold px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Light</div>
        </button>

        <button 
            @click="updateTheme('dark')"
            class="p-1.5 rounded-[10px] transition-all duration-200 relative group"
            :class="[theme === 'dark' ? 'bg-white dark:bg-slate-800 text-indigo-500 shadow-sm' : 'text-slate-400 hover:text-slate-900 dark:hover:text-slate-200']"
            title="Dark Mode"
        >
            <Moon class="w-3.5 h-3.5" />
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[9px] font-bold px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">Dark</div>
        </button>

        <button 
            @click="updateTheme('system')"
            class="p-1.5 rounded-[10px] transition-all duration-200 relative group"
            :class="[theme === 'system' ? 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 shadow-sm' : 'text-slate-400 hover:text-slate-900 dark:hover:text-slate-200']"
            title="System Mode"
        >
            <Monitor class="w-3.5 h-3.5" />
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[9px] font-bold px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">System</div>
        </button>
    </div>
</template>

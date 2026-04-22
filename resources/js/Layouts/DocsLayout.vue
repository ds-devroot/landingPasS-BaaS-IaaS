<script setup>
import { ref, onMounted, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { 
    Globe, 
    Lock, 
    Cpu, 
    MessageSquare, 
    Send, 
    ChevronRight,
    Zap,
    ExternalLink,
    Database,
    Webhook,
    HardDrive,
    Timer,
    Link as LinkIcon,
    BarChart,
    Search,
    Menu,
    X,
    LayoutDashboard,
    Layout,
    Radio,
    Bot,
    User,
    Activity,
    Bell,
    UserPlus,
    LogIn,
    ChevronDown,
    BookOpen
} from 'lucide-vue-next';
import ThemeToggle from '../Components/ThemeToggle.vue';

const props = defineProps({
    currentSegment: String
});

const page = usePage();
const user = computed(() => page.props.auth?.user);

const isMobileMenuOpen = ref(false);

const menuItems = [
    { 
        category: 'Core Infrastructure',
        items: [
            { id: 'prolog', label: 'Prolog & Core Node', icon: Globe, link: '/docs/prolog' },
            { id: 'authentication', label: 'Auth & Protocols', icon: Lock, link: '/docs/authentication' },
            { id: 'database', label: 'Virtual SQL Engine', icon: Database, link: '/docs/database' },
            { id: 'storage', label: 'S3 Storage Node', icon: HardDrive, link: '/docs/storage' },
        ]
    },
    { 
        category: 'Communication Nodes',
        items: [
            { id: 'whatsapp', label: 'WhatsApp Gateway', icon: MessageSquare, link: '/docs/whatsapp' },
            { id: 'telegram', label: 'Telegram Gateway', icon: Send, link: '/docs/telegram' },
            { id: 'webhooks', label: 'Event Webhooks', icon: Webhook, link: '/docs/webhooks' },
        ]
    },
    { 
        category: 'Operations',
        items: [
            { id: 'projects', label: 'Infrastructure API', icon: Cpu, link: '/docs/projects' },
            { id: 'rate-limits', label: 'Traffic Controls', icon: Timer, link: '/docs/rate-limits' },
            { id: 'short-url', label: 'Global Short Links', icon: LinkIcon, link: '/docs/short-url' },
            { id: 'analytics', label: 'Analytics Matrix', icon: BarChart, link: '/docs/analytics' },
        ]
    }
];

const isJoinDropdownOpen = ref(false);

const toggleMobileMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

onMounted(() => {
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.join-dropdown-trigger')) {
            isJoinDropdownOpen.value = false;
        }
    });
});
</script>

<template>
    <div class="min-h-screen bg-slate-50 dark:bg-[#020617] text-slate-900 dark:text-slate-200 font-sans transition-colors duration-300">
        
        <!-- --- HEADER --- -->
        <header class="fixed top-0 z-[60] w-full border-b border-slate-200/60 dark:border-slate-800/50 bg-white/80 dark:bg-[#020617]/80 backdrop-blur-xl transition-colors duration-500">
            <div class="flex items-center justify-between h-16 px-4 lg:px-10">
                <div class="flex items-center gap-8">
                    <!-- Brand -->
                    <Link href="/" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-all">
                            <Zap class="text-white w-4.5 h-4.5 fill-current" />
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-sm font-black tracking-tighter italic leading-none text-slate-900 dark:text-white">Hubasic <span class="text-indigo-500 font-bold">Docs</span></h1>
                            <p class="text-[8px] font-bold text-slate-400 dark:text-slate-500 tracking-[0.2em] mt-1">Infrastructure Hub</p>
                        </div>
                    </Link>

                    <div class="hidden md:flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 border border-emerald-100 dark:border-emerald-800 transition-all hover:scale-105">
                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[10px] font-bold tracking-tight">System Operational</span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <ThemeToggle />
                    
                    <button @click="toggleMobileMenu" class="lg:hidden p-2 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <Menu v-if="!isMobileMenuOpen" class="w-5 h-5" />
                        <X v-else class="w-5 h-5" />
                    </button>
                    
                    <Link v-if="user" :href="route('dashboard')" class="hidden sm:flex items-center gap-3 px-5 py-2 bg-slate-950 dark:bg-white text-white dark:text-slate-950 rounded-2xl text-[11px] font-black tracking-widest transition-all hover:scale-[1.02] active:scale-[0.98] shadow-xl shadow-indigo-600/5">
                        <LayoutDashboard class="w-3.5 h-3.5" />
                        Console
                    </Link>
                    <div v-else class="relative hidden sm:block">
                        <button @click.stop="isJoinDropdownOpen = !isJoinDropdownOpen" 
                            class="join-dropdown-trigger flex items-center gap-3 px-5 py-2 bg-indigo-600 dark:bg-indigo-500 text-white rounded-2xl text-[11px] font-black tracking-widest transition-all hover:scale-[1.02] active:scale-[0.98] shadow-xl shadow-indigo-600/10">
                            <UserPlus class="w-3.5 h-3.5" />
                            Join Now
                            <ChevronDown class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': isJoinDropdownOpen }" />
                        </button>

                        <!-- Dropdown Menu -->
                        <div v-if="isJoinDropdownOpen" 
                            class="absolute right-0 mt-3 w-44 bg-white dark:bg-[#0b1224] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl py-2 overflow-hidden animate-in fade-in slide-in-from-top-2 duration-300">
                            <Link :href="route('login')" class="flex items-center gap-3 px-5 py-2.5 text-[11px] font-black tracking-widest text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all">
                                <LogIn class="w-3.5 h-3.5" />
                                SIGN IN
                            </Link>
                            <Link :href="route('register')" class="flex items-center gap-3 px-5 py-2.5 text-[11px] font-black tracking-widest text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all border-t border-slate-100 dark:border-slate-800/50">
                                <UserPlus class="w-3.5 h-3.5" />
                                SIGN UP
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- --- SIDE NAVIGATION --- -->
        <aside 
            class="fixed inset-y-0 left-0 w-72 pt-16 bg-slate-50 dark:bg-[#0b1224] border-r border-slate-200 dark:border-slate-800/60 transition-transform duration-300 z-50 overflow-y-auto no-scrollbar"
            :class="[isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
        >
            <nav class="p-6 space-y-10 mt-4">
                <!-- Search Zone -->
                <div class="px-2">
                    <div class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 shadow-sm group cursor-text transition-all hover:border-indigo-500/30">
                        <Search class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-500 transition-colors" />
                        <span class="text-[11px] font-bold text-slate-400 flex-1">Quick search...</span>
                        <kbd class="text-[9px] font-mono text-slate-400 bg-slate-50 dark:bg-slate-900 px-1 rounded border border-slate-200 dark:border-slate-800 shadow-sm">⌘K</kbd>
                    </div>
                </div>

                <div v-for="section in menuItems" :key="section.category" class="space-y-3">
                    <div class="px-3">
                        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 tracking-[0.2em] font-mono italic">{{ section.category }}</span>
                    </div>
                    
                    <div class="space-y-1">
                        <Link v-for="item in section.items" :key="item.id" :href="item.link"
                            @click="isMobileMenuOpen = false"
                            class="flex items-center gap-4 px-4 py-2.5 rounded-xl transition-all duration-300 group relative"
                            :class="[currentSegment === item.id 
                                ? 'bg-indigo-600/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/10 dark:border-indigo-500/20 shadow-sm' 
                                : 'text-slate-500 dark:text-slate-500 hover:text-slate-900 dark:hover:text-slate-300 hover:bg-slate-100/50 dark:hover:bg-slate-800/30']"
                        >
                            <div class="transition-colors"
                                :class="[currentSegment === item.id ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-400']"
                            >
                                <component :is="item.icon" class="w-4 h-4" />
                            </div>
                            <span class="text-xs font-bold tracking-tight">{{ item.label }}</span>
                            
                            <ChevronRight v-if="currentSegment === item.id" class="w-3.5 h-3.5 ml-auto text-indigo-500 animate-pulse" />
                        </Link>
                    </div>
                </div>
            </nav>

            <div class="px-8 pb-10 mt-10">
                <div class="p-5 rounded-2xl bg-indigo-600/5 border border-indigo-500/10 dark:border-indigo-500/10">
                    <p class="text-[10px] font-bold text-indigo-500 dark:text-indigo-400 tracking-widest mb-2 font-mono italic leading-none">Status: Connected</p>
                    <p class="text-[10px] text-slate-500 dark:text-slate-500 leading-relaxed mb-4 font-medium italic">Latency stable at 14ms across global nodes.</p>
                </div>
            </div>
        </aside>

        <!-- --- MAIN CONTENT --- -->
        <main 
            class="lg:pl-72 pt-16 flex flex-col min-h-screen bg-white dark:bg-[#020617] transition-all duration-300"
            :class="{'blur-sm lg:blur-none pointer-events-none lg:pointer-events-auto': isMobileMenuOpen}"
        >
            <div class="flex-1 px-6 py-12 lg:px-20 lg:py-16 max-w-5xl">
                <!-- Breadcrumbs -->
                <nav class="flex items-center gap-2 mb-8 text-[11px] font-bold text-slate-400 dark:text-slate-600 tracking-tight italic">
                    <BookOpen class="w-3 h-3" />
                    <span class="hover:text-indigo-500 transition-colors cursor-pointer">Documentation</span>
                    <ChevronRight class="w-3 h-3" />
                    <span class="text-slate-900 dark:text-slate-400 capitalize">{{ currentSegment.replace('-', ' ') }}</span>
                </nav>

                <slot />
            </div>

            <!-- Global Footer -->
            <footer class="px-6 py-12 lg:px-20 border-t border-slate-200 dark:border-slate-900/50 mt-20">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 dark:text-slate-600 tracking-widest italic leading-none">&copy; 2026 Hubasic Infrastructure Inc. / All Rights Reserved.</p>
                    </div>
                    <div class="flex items-center gap-6">
                        <a href="#" class="text-[10px] font-bold text-slate-400 hover:text-indigo-500 transition-colors italic">Privacy Policy</a>
                        <a href="#" class="text-[10px] font-bold text-slate-400 hover:text-indigo-500 transition-colors italic">Service Terms</a>
                    </div>
                </div>
            </footer>
        </main>

        <!-- Mobile Overlay -->
        <div v-if="isMobileMenuOpen" @click="toggleMobileMenu" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden"></div>
    </div>
</template>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* Base transitions for dark mode */
.dark body {
    background-color: #020617;
}

/* Animations */
@keyframes fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

main > div {
    animation: fade-in 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
</style>

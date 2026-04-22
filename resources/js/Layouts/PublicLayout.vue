<script setup>
import { ref, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ThemeDropdown from '@/Components/ThemeDropdown.vue';
import { 
    ShieldCheck, 
    Globe, 
    Activity, 
    ExternalLink,
    ArrowRight,
    ChevronDown,
    LogIn,
    UserPlus,
    LayoutDashboard,
    BookOpen
} from 'lucide-vue-next';

const page = usePage();
const isJoinDropdownOpen = ref(false);

onMounted(() => {
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.join-dropdown-trigger')) {
            isJoinDropdownOpen.value = false;
        }
    });
});
</script>

<template>
<template>
    <div class="min-h-screen bg-slate-50 dark:bg-[#020617] text-slate-900 dark:text-slate-200 font-sans selection:bg-indigo-500/30 overflow-x-hidden scroll-smooth transition-colors duration-500">
        <!-- BACKGROUND AMBIENCE -->
        <div class="fixed inset-0 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-indigo-500/5 dark:bg-indigo-500/10 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-blue-500/5 dark:bg-blue-500/10 blur-[120px] rounded-full"></div>
        </div>

        <!-- NAVBAR -->
        <nav class="relative z-50 flex items-center justify-between px-6 py-8 max-w-7xl mx-auto">
            <Link href="/" class="flex items-center gap-3 group cursor-pointer border-none">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform duration-300">
                    <ShieldCheck class="text-white w-6 h-6" />
                </div>
                <span class="text-2xl font-black tracking-tight italic text-slate-950 dark:text-white leading-none">
                    Hu<span class="text-indigo-500">basic</span>
                </span>
            </Link>

            <div class="hidden md:flex items-center gap-8">
                <Link href="/#features" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Architecture</Link>
                <Link href="/#pricing" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Pricing</Link>
                <Link href="/changelog" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Changelog</Link>
            </div>

            <div class="flex items-center gap-4 relative">
                <ThemeDropdown />
                
                <Link :href="route('docs')" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors px-4 flex items-center gap-2">
                    <BookOpen class="w-4 h-4" />
                    Docs
                </Link>

                <div v-if="page.props.auth.user">
                    <Link :href="route('dashboard')" class="text-sm font-bold bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-500/20 flex items-center gap-2">
                        <LayoutDashboard class="w-4 h-4" />
                        Console
                    </Link>
                </div>

                <div v-else class="relative">
                    <button @click.stop="isJoinDropdownOpen = !isJoinDropdownOpen" 
                        class="join-dropdown-trigger text-sm font-bold bg-white dark:bg-white text-slate-950 hover:bg-slate-200 px-6 py-2.5 rounded-xl transition-all flex items-center gap-2">
                        Join Now
                        <ChevronDown class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': isJoinDropdownOpen }" />
                    </button>

                    <!-- Dropdown Menu -->
                    <div v-if="isJoinDropdownOpen" 
                        class="absolute right-0 mt-3 w-48 bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl py-3 overflow-hidden animate-in fade-in slide-in-from-top-2 duration-300">
                        <Link :href="route('login')" class="flex items-center gap-3 px-6 py-3 text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-800 transition-all">
                            <LogIn class="w-4 h-4" />
                            Sign In
                        </Link>
                        <Link :href="route('register')" class="flex items-center gap-3 px-6 py-3 text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-800 transition-all border-t border-slate-100 dark:border-slate-800/50">
                            <UserPlus class="w-4 h-4" />
                            Sign Up
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- CONTENT -->
        <main class="relative z-10 px-6 py-20 min-h-[60vh]">
            <slot />
        </main>

        <!-- FOOTER -->
        <footer class="relative z-10 pt-32 pb-12 border-t border-slate-200 dark:border-slate-900 bg-white dark:bg-[#01030a] transition-colors duration-500">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-16 mb-32">
                <div class="space-y-8">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-600/30">
                            <ShieldCheck class="text-white w-6 h-6" />
                        </div>
                        <span class="text-2xl font-black italic text-slate-950 dark:text-white leading-none">Hu<span class="text-indigo-500">basic</span></span>
                    </div>
                    <p class="text-slate-500 dark:text-slate-500 font-medium leading-relaxed">
                        Precision engineering for the modern backend. Scale your ecosystem with a click.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 dark:text-slate-500 hover:text-indigo-600 dark:hover:text-white hover:border-indigo-500/50 transition-all">
                            <Globe class="w-4 h-4" />
                        </a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-400 dark:text-slate-500 hover:text-indigo-600 dark:hover:text-white hover:border-indigo-500/50 transition-all">
                            <Activity class="w-4 h-4" />
                        </a>
                    </div>
                </div>
                <div class="space-y-8">
                    <h4 class="text-slate-900 dark:text-white font-bold text-xs uppercase tracking-[0.2em]">Product Hub</h4>
                    <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-500 font-bold tracking-widest">
                        <li><Link href="/#features" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Architecture</Link></li>
                        <li><Link href="/#pricing" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Pricing Plan</Link></li>
                        <li><Link href="/#faq" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Common FAQ</Link></li>
                    </ul>
                </div>
                <div class="space-y-8">
                    <h4 class="text-slate-900 dark:text-white font-bold text-xs uppercase tracking-[0.2em]">Resources</h4>
                    <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-500 font-bold tracking-widest">
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors flex items-center gap-2">API Docs <ExternalLink class="w-3 h-3" /></a></li>
                        <li><Link :href="route('changelog')" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Changelog</Link></li>
                        <li><Link href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Status Board</Link></li>
                    </ul>
                </div>
                <div class="space-y-8">
                    <h4 class="text-slate-900 dark:text-white font-bold text-xs uppercase tracking-[0.2em]">Enterprise</h4>
                    <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-500 font-bold tracking-widest">
                        <li><a href="mailto:support@hubasic.com" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Contact Expert</a></li>
                        <li><Link href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Legal Notice</Link></li>
                    </ul>
                </div>
            </div>
            
            <div class="max-w-7xl mx-auto px-6 pt-12 border-t border-slate-100 dark:border-slate-900 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <p class="text-slate-400 dark:text-slate-600 text-[10px] font-bold uppercase tracking-[0.3em]">
                        &copy; 2026 HUBASIC INFRASTRUCTURE INC.
                    </p>
                    <div class="flex gap-6 text-[9px] font-bold uppercase tracking-[0.2em] text-slate-400 dark:text-slate-700">
                        <Link :href="route('privacy')" class="hover:text-indigo-600 dark:hover:text-slate-500 transition-colors">Privacy Policy</Link>
                        <Link :href="route('terms')" class="hover:text-indigo-600 dark:hover:text-slate-500 transition-colors">Terms of Use</Link>
                        <Link :href="route('legal')" class="hover:text-indigo-600 dark:hover:text-slate-500 transition-colors">Legal Notice</Link>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-slate-300 dark:text-slate-800">
                    <span class="text-[9px] font-bold italic uppercase tracking-widest">Engineered by</span>
                    <span class="text-[9px] font-bold italic text-indigo-400 dark:text-indigo-900 uppercase tracking-widest">Gravity Labs</span>
                </div>
            </div>
        </footer>
    </div>
</template>

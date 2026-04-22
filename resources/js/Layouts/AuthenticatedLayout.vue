<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ThemeDropdown from '@/Components/ThemeDropdown.vue';
import { 
    LayoutDashboard, 
    CreditCard, 
    History, 
    User, 
    LogOut, 
    Rocket,
    ShieldCheck,
    Bell,
    Menu,
    X,
    Loader2,
    BookOpen
} from 'lucide-vue-next';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import axios from 'axios';

const page = usePage();
const isSidebarOpen = ref(true);
const isLaunching = ref(false);

const toggleSidebar = () => {
    isSidebarOpen.value = !isSidebarOpen.value;
};

const launchWorkstation = async () => {
    if (isLaunching.value) return;
    isLaunching.value = true;
    
    try {
        const { data } = await axios.get(route('sso.launch'));
        
        // Pure redirect is the most reliable way across all browsers
        window.location.href = data.url;
    } catch (error) {
        console.error('SSO handshaking failed:', error);
        alert('SSO Error: ' + (error.response?.data?.message || error.message));
        isLaunching.value = false;
    }
};
</script>

<template>
    <div class="min-h-screen bg-[#0a0c10] text-slate-100 font-sans selection:bg-indigo-500/30">
        
        <!-- SIDEBAR -->
        <aside 
            class="fixed top-0 left-0 z-40 h-screen transition-transform duration-300 ease-in-out border-r border-slate-800/50 bg-[#0d1017]/80 backdrop-blur-xl"
            :class="[isSidebarOpen ? 'w-64 translate-x-0' : 'w-20 -translate-x-full lg:translate-x-0']"
        >
            <div class="flex flex-col h-full px-4 py-8">
                <!-- LOGO -->
                <Link href="/" class="flex items-center gap-3 px-2 mb-12 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform">
                        <ShieldCheck class="text-white w-6 h-6" />
                    </div>
                    <span v-show="isSidebarOpen" class="text-xl font-black tracking-tight italic">
                        Hu<span class="text-indigo-500">basic</span>
                    </span>
                </Link>

                <!-- NAV LINKS -->
                <nav class="flex-1 space-y-2">
                    <Link 
                        :href="route('dashboard')" 
                        :class="[route().current('dashboard') ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50']"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group"
                    >
                        <LayoutDashboard class="w-5 h-5" />
                        <span v-show="isSidebarOpen" class="text-sm font-bold">Dashboard Hub</span>
                    </Link>

                    <Link 
                        :href="route('billing.index')" 
                        :class="[route().current('billing.*') ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50']"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group"
                    >
                        <CreditCard class="w-5 h-5" />
                        <span v-show="isSidebarOpen" class="text-sm font-bold">Subscription</span>
                    </Link>

                    <!-- Transaction Placeholder -->
                    <Link 
                        :href="route('transactions.index')" 
                        :class="[route().current('transactions.*') ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50']"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group"
                    >
                        <History class="w-5 h-5" />
                        <span v-show="isSidebarOpen" class="text-sm font-bold">Transactions</span>
                    </Link>

                    <Link 
                        :href="route('docs')" 
                        :class="[route().current('docs') ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-slate-800/50']"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 group"
                    >
                        <BookOpen class="w-5 h-5" />
                        <span v-show="isSidebarOpen" class="text-sm font-bold">API Documentation</span>
                    </Link>
                </nav>

                <!-- FOOTERNAV -->
                <div class="pt-6 border-t border-slate-800/50 flex flex-col gap-2">
                    <Link 
                        :href="route('profile.edit')" 
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-slate-400 hover:text-indigo-400 group"
                        :class="{'text-indigo-400 bg-indigo-500/5': route().current('profile.*')}"
                    >
                        <User class="w-5 h-5" />
                        <span v-show="isSidebarOpen" class="text-sm font-bold">Profile Info</span>
                    </Link>

                    <Link 
                        :method="'post'" 
                        :href="route('logout')" 
                        as="button"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 text-slate-500 hover:text-rose-400 group"
                    >
                        <LogOut class="w-5 h-5 group-hover:-translate-x-1 transition-transform" />
                        <span v-show="isSidebarOpen" class="text-sm font-bold">Sign Out</span>
                    </Link>
                </div>
            </div>
        </aside>

        <!-- MAIN AREA -->
        <div class="transition-all duration-300" :class="[isSidebarOpen ? 'lg:ml-64' : 'lg:ml-20']">
            
            <!-- HEADER -->
            <header class="sticky top-0 z-30 flex items-center justify-between h-20 px-4 lg:px-8 border-b border-slate-800/50 bg-[#0a0c10]/80 backdrop-blur-xl">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar" class="p-2 rounded-lg hover:bg-slate-800 transition-colors">
                        <Menu v-if="!isSidebarOpen" class="w-5 h-5" />
                        <X v-else class="w-5 h-5 lg:hidden" />
                        <Menu v-show="isSidebarOpen" class="hidden lg:block w-5 h-5" />
                    </button>
                    
                    <div v-if="$slots.header">
                        <slot name="header" />
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <!-- PRODUCT SWITCHER (GO TO CONSOLE) -->
                    <button 
                        @click="launchWorkstation"
                        :disabled="isLaunching"
                        class="hidden md:flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-70 text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-lg shadow-indigo-600/20 active:scale-95"
                    >
                        <Loader2 v-if="isLaunching" class="w-4 h-4 animate-spin" />
                        <Rocket v-else class="w-4 h-4" />
                        {{ isLaunching ? 'Connecting...' : 'Launch Console' }}
                    </button>

                    <ThemeDropdown />

                    <div class="h-8 w-[1px] bg-slate-800 mx-2 hidden sm:block"></div>

                    <Dropdown align="right" width="48" contentClasses="py-1 bg-[#161b22] border border-slate-800 shadow-2xl">
                        <template #trigger>
                            <div class="flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-slate-800 transition-colors cursor-pointer group">
                                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-black group-hover:scale-105 transition-transform">
                                    {{ page.props.auth.user.name.substring(0, 1) }}
                                </div>
                                <div class="hidden sm:flex flex-col">
                                    <span class="text-xs font-black leading-none">{{ page.props.auth.user.name }}</span>
                                    <span class="text-[10px] text-slate-500 mt-1 uppercase font-bold tracking-tighter">Account Member</span>
                                </div>
                            </div>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')" class="!text-slate-300 hover:!bg-slate-800"> Profile </DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button" class="!text-rose-400 hover:!bg-rose-500/10"> Log Out </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <!-- CONTENT -->
            <main class="p-4 lg:p-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
                <slot />
            </main>
        </div>
    </div>
</template>


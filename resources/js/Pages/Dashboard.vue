<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { 
    Box, 
    Rocket, 
    Zap, 
    LayoutGrid, 
    ShieldCheck, 
    ChevronRight,
    ArrowUpRight,
    Loader2
} from 'lucide-vue-next';
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            workspaces: 0,
            projects: 0,
            max_workspaces: 0,
            max_projects: 0
        })
    },
    currentPlan: {
        type: Object,
        default: () => ({
            name: 'Free',
            slug: 'free'
        })
    }
});

const isLaunching = ref(false);

const launchWorkstation = async () => {
    if (isLaunching.value) return;
    isLaunching.value = true;
    
    try {
        const { data } = await axios.get(route('sso.launch'));
        
        // Create hidden form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = data.url;
        form.target = '_blank'; // Keep console in a new tab if desired

        // Add hidden inputs for each SSO parameter
        Object.entries(data.params).forEach(([key, value]) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    } catch (error) {
        console.error('SSO handshaking failed:', error);
        alert('Gagal menghubungkan ke Workstation. Silakan login ulang.');
    } finally {
        isLaunching.value = false;
    }
};
</script>

<template>
    <Head title="Account Portal" />

    <AuthenticatedLayout>
        <!-- WELCOME HERO -->
        <div class="mb-10">
            <h1 class="text-3xl font-black tracking-tight text-white mb-2 italic">
                Welcome back, <span class="text-indigo-500">{{ $page.props.auth.user.name }}</span>!
            </h1>
            <p class="text-slate-500 font-bold text-xs uppercase tracking-[0.2em]">
                Your Ecosystem Control Center
            </p>
        </div>

        <!-- STATUS GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
            <!-- Launch Console Card -->
            <div 
                class="lg:col-span-2 relative overflow-hidden group rounded-[2.5rem] p-8 transition-all"
                :class="[
                    currentPlan.features?.is_console_access 
                        ? 'bg-gradient-to-br from-indigo-600 to-indigo-800 shadow-2xl shadow-indigo-500/20 active:scale-[0.98]' 
                        : 'bg-slate-900 border border-slate-800 opacity-80 cursor-not-allowed'
                ]"
            >
                <div class="absolute -right-10 -bottom-10 opacity-10 group-hover:scale-110 transition-transform duration-700">
                    <Rocket class="w-64 h-64" />
                </div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div 
                            class="p-2 rounded-xl"
                            :class="[currentPlan.features?.is_console_access ? 'bg-white/20' : 'bg-slate-800 border border-slate-700']"
                        >
                            <ShieldCheck class="w-6 h-6" :class="[currentPlan.features?.is_console_access ? 'text-white' : 'text-slate-500']" />
                        </div>
                        <span class="text-xs font-black uppercase tracking-widest" :class="[currentPlan.features?.is_console_access ? 'text-indigo-100' : 'text-slate-600']">
                            {{ currentPlan.features?.is_console_access ? 'Access Granted' : 'Access Restricted' }}
                        </span>
                    </div>

                    <h2 class="text-4xl font-black italic tracking-tighter mb-4" :class="[currentPlan.features?.is_console_access ? 'text-white' : 'text-slate-400']">
                        Launch Hubasic<br/>User Console
                    </h2>
                    
                    <p class="text-sm font-medium mb-8 max-w-md" :class="[currentPlan.features?.is_console_access ? 'text-indigo-100/70' : 'text-slate-500']">
                        <span v-if="currentPlan.features?.is_console_access">
                            Manage your databases, deployments, and infrastructure in your dedicated workstation.
                        </span>
                        <span v-else>
                            Your current plan does not include Console access. Please upgrade to Pro or Premium to launch your workstation.
                        </span>
                    </p>

                    <template v-if="currentPlan.features?.is_console_access">
                        <button 
                            @click="launchWorkstation"
                            :disabled="isLaunching"
                            class="inline-flex items-center gap-3 px-8 py-4 bg-white text-indigo-700 disabled:opacity-70 disabled:cursor-not-allowed rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-50 transition-all group/btn"
                        >
                            <Loader2 v-if="isLaunching" class="w-4 h-4 animate-spin text-indigo-700" />
                            <ArrowUpRight v-else class="w-4 h-4 group-hover/btn:translate-x-1 group-hover/btn:-translate-y-1 transition-transform" />
                            <span>{{ isLaunching ? 'Connecting...' : 'Enter Workstation' }}</span>
                        </button>
                    </template>
                    <template v-else>
                        <Link 
                            :href="route('billing.index')"
                            class="inline-flex items-center gap-3 px-8 py-4 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-600/20"
                        >
                            Upgrade to Unlock
                            <Zap class="w-4 h-4" />
                        </Link>
                    </template>
                </div>
            </div>

            <!-- Current Plan Card -->
            <div class="bg-[#161b22] border border-slate-800 rounded-[2.5rem] p-8 flex flex-col items-center justify-center text-center">
                <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 mb-4 border border-indigo-500/20">
                    <Zap class="w-8 h-8" />
                </div>
                <h3 class="text-slate-400 font-black text-[10px] uppercase tracking-[0.2em] mb-2 leading-none">Your Privilege Level</h3>
                <div class="text-3xl font-black text-white italic tracking-tighter mb-4">{{ currentPlan.name }}</div>
                
                <Link 
                    v-if="currentPlan.slug === 'free'"
                    :href="route('billing.index')" 
                    class="text-indigo-400 text-xs font-black uppercase tracking-widest hover:text-indigo-300 transition-colors flex items-center gap-2"
                >
                    Upgrade Now <ChevronRight class="w-4 h-4" />
                </Link>
                <div v-else class="text-emerald-500 text-[10px] font-black uppercase tracking-widest border border-emerald-500/30 px-3 py-1 rounded-full bg-emerald-500/5">
                    Premium Active
                </div>
            </div>
        </div>

        <!-- STATS & LIMITS -->
        <h3 class="text-white font-black text-[10px] uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
            <LayoutGrid class="w-4 h-4 text-indigo-400" /> Infrastructure Overview
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Workspaces Counter -->
            <div class="bg-[#0d1017] border border-slate-800 rounded-3xl p-6 flex items-center justify-between group hover:border-indigo-500/30 transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-400 group-hover:text-indigo-400 transition-colors">
                        <Box class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Active Workspaces</div>
                        <div class="text-xl font-bold text-white">{{ stats.workspaces }} <span class="text-xs text-slate-600 font-medium">/ {{ stats.max_workspaces }}</span></div>
                    </div>
                </div>
                <div class="w-12 h-1.5 bg-slate-800 rounded-full overflow-hidden">
                    <div 
                        class="h-full bg-indigo-500" 
                        :style="{ width: (stats.workspaces / (stats.max_workspaces || 1) * 100) + '%' }"
                    ></div>
                </div>
            </div>

            <!-- Projects Counter -->
            <div class="bg-[#0d1017] border border-slate-800 rounded-3xl p-6 flex items-center justify-between group hover:border-indigo-500/30 transition-all">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-400 group-hover:text-indigo-400 transition-colors">
                        <LayoutGrid class="w-6 h-6" />
                    </div>
                    <div>
                        <div class="text-[10px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Deployed Projects</div>
                        <div class="text-xl font-bold text-white">{{ stats.projects }} <span class="text-xs text-slate-600 font-medium">/ {{ stats.max_projects }}</span></div>
                    </div>
                </div>
                <div class="w-12 h-1.5 bg-slate-800 rounded-full overflow-hidden">
                    <div 
                        class="h-full bg-indigo-500" 
                        :style="{ width: (stats.projects / (stats.max_projects || 1) * 100) + '%' }"
                    ></div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>


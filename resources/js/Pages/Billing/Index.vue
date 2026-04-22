<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { 
    Check, 
    ShieldCheck, 
    Zap, 
    Rocket,
    CreditCard,
    ArrowRight,
    Star,
    Layers,
    LayoutPanelTop,
    ShieldAlert,
    X,
    Server,
    Gem
} from 'lucide-vue-next';

const props = defineProps({
    plans: Array,
    currentSubscription: Object,
});

const form = useForm({
    plan_id: null,
});

const selectPlan = (planId) => {
    form.plan_id = planId;
    form.post(route('billing.subscribe'), {
        preserveScroll: true,
    });
};

const formatIDR = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
};

// Filter paid plans for the main grid
const paidPlans = props.plans.filter(p => p.slug !== 'free');
const freePlan = props.plans.find(p => p.slug === 'free');
const isFreeUser = !props.currentSubscription || props.currentSubscription.plan.slug === 'free';

// Check for Lifetime (Ends in 2038 or later)
const isLifetime = props.currentSubscription && new Date(props.currentSubscription.ends_at).getFullYear() >= 2037;
</script>

<template>
    <Head title="Subscription Infrastructure" />

    <AuthenticatedLayout>
        <div class="relative min-h-screen">
            <!-- AMBIENT GLOWS -->
            <div class="absolute -top-24 -left-20 w-[40rem] h-[40rem] bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none animate-pulse"></div>
            <div class="absolute top-1/2 -right-20 w-[30rem] h-[30rem] bg-indigo-500/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="relative z-10 max-w-6xl mx-auto px-6 py-12">
                <!-- HEADER SECT -->
                <header class="mb-20 text-center space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-[10px] font-black uppercase tracking-widest">
                        <Layers class="w-3 h-3" /> System Tiers
                    </div>
                    <h1 class="text-5xl md:text-6xl font-black text-white italic tracking-tighter uppercase leading-none">
                        Membership <span class="text-indigo-500">Infrastructure.</span>
                    </h1>
                    <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-xs">Architect your privileges across the Hubasic ecosystem</p>
                </header>

                <!-- CURRENT STATUS (IF FREE) -->
                <div v-if="isFreeUser" class="mb-16 p-8 rounded-[2.5rem] bg-slate-900/30 border border-slate-800 backdrop-blur-xl flex flex-col md:flex-row items-center justify-between gap-8 group">
                    <div class="flex items-center gap-6">
                        <div class="w-16 h-16 rounded-2xl bg-slate-800 flex items-center justify-center text-slate-500 shadow-xl group-hover:scale-110 transition-transform">
                            <ShieldAlert class="w-8 h-8" />
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 text-rose-500 text-[10px] font-black uppercase tracking-widest">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span> Offline Mode
                            </div>
                            <h3 class="text-xl font-black text-white italic">Current Plan: {{ freePlan?.name || 'Free Tier' }}</h3>
                            <p class="text-slate-500 text-xs font-medium">Console access is currently restricted. Upgrade to activate workstation features.</p>
                        </div>
                    </div>
                    <div class="px-6 py-3 rounded-xl bg-slate-800/50 border border-slate-700 text-slate-400 text-xs font-black uppercase tracking-widest italic cursor-default">
                        Basic Observation Only
                    </div>
                </div>

                <!-- PAID PLANS GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div 
                        v-for="plan in paidPlans" 
                        :key="plan.id"
                        class="relative group"
                    >
                        <!-- Glow Effect -->
                        <div 
                            class="absolute -inset-[1px] rounded-[3rem] opacity-30 blur-sm transition-all duration-500 group-hover:opacity-100 group-hover:blur-md"
                            :class="plan.slug === 'pro' ? 'bg-indigo-500' : 'bg-amber-500'"
                        ></div>

                        <div 
                            class="relative min-h-[600px] rounded-[3rem] p-10 flex flex-col transition-all duration-500"
                            :class="[
                                props.currentSubscription?.plan_id === plan.id 
                                    ? 'bg-slate-900 border border-indigo-500/50 shadow-2xl' 
                                    : 'bg-[#0a0c10] border border-slate-800 group-hover:bg-[#0d1017]'
                            ]"
                        >
                            <!-- Badge -->
                    <div v-if="props.currentSubscription?.plan_id === plan.id" class="absolute top-8 right-8 flex flex-col items-end gap-2">
                                <div class="px-3 py-1 rounded-full bg-indigo-500 text-white text-[9px] font-black uppercase tracking-[0.2em] shadow-lg shadow-indigo-600/30">
                                    Active Tier
                                </div>
                                <div v-if="isLifetime" class="px-3 py-1 rounded-full bg-amber-500 text-black text-[9px] font-black uppercase tracking-[0.2em] shadow-lg shadow-amber-600/30">
                                    Lifetime
                                </div>
                            </div>

                            <!-- Header -->
                            <div class="mb-10 space-y-4">
                                <div 
                                    class="w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-xl"
                                    :class="plan.slug === 'pro' ? 'bg-indigo-600/20 text-indigo-400' : 'bg-amber-500/20 text-amber-500'"
                                >
                                    <Zap v-if="plan.slug === 'pro'" class="w-8 h-8" />
                                    <Gem v-else class="w-8 h-8" />
                                </div>
                                <h1 class="text-4xl font-black text-white italic tracking-tighter uppercase leading-none">{{ plan.name }}</h1>
                                <p class="text-slate-500 text-sm font-medium pr-10">{{ plan.description }}</p>
                            </div>

                            <div v-if="isLifetime">
                                <span class="text-xs text-amber-500 font-black uppercase tracking-widest italic">Lifetime Access Enabled</span>
                            </div>
                            <div v-else class="mb-10 pb-10 border-b border-slate-800/50 flex items-baseline gap-2">
                                <span class="text-5xl font-black text-white italic tracking-tighter">{{ formatIDR(plan.price) }}</span>
                                <span class="text-slate-500 text-xs font-black uppercase tracking-widest italic">/ {{ plan.interval }}</span>
                            </div>

                            <!-- Features -->
                            <ul class="flex-1 space-y-6 mb-12">
                                <li class="flex items-center gap-4 group/item">
                                    <div class="p-1 px-2 rounded-lg bg-indigo-500/10 text-indigo-400 text-[10px] font-black">UNLOCKED</div>
                                    <span class="text-slate-300 font-bold italic text-sm">Console Access Hubasic</span>
                                </li>
                                <li class="flex items-start gap-4">
                                    <div class="w-5 h-5 rounded-md bg-emerald-500/10 flex items-center justify-center shrink-0 mt-0.5">
                                        <Check class="w-3.5 h-3.5 text-emerald-500" />
                                    </div>
                                    <div class="space-y-0.5">
                                        <p class="text-white text-sm font-bold">{{ plan.features.max_workspaces === 999 ? 'Unlimited' : plan.features.max_workspaces }} Workspace</p>
                                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Resource limits apply</p>
                                    </div>
                                </li>
                                <li class="flex items-start gap-4">
                                    <div class="w-5 h-5 rounded-md bg-emerald-500/10 flex items-center justify-center shrink-0 mt-0.5">
                                        <Check class="w-3.5 h-3.5 text-emerald-500" />
                                    </div>
                                    <div class="space-y-0.5">
                                        <p class="text-white text-sm font-bold">{{ plan.features.max_projects === 999 ? 'Unlimited' : plan.features.max_projects }} Projects</p>
                                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest">Isolated environments</p>
                                    </div>
                                </li>
                                <li v-if="plan.slug === 'enterprise'" class="flex items-start gap-4">
                                    <div class="w-5 h-5 rounded-md bg-emerald-500/10 flex items-center justify-center shrink-0 mt-0.5">
                                        <Check class="w-3.5 h-3.5 text-emerald-500" />
                                    </div>
                                    <div class="space-y-0.5">
                                        <p class="text-white text-sm font-bold">Unlimited Gateway Features</p>
                                        <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest text-emerald-500/70">Full Power Mode</p>
                                    </div>
                                </li>
                            </ul>

                            <!-- Button -->
                            <button
                                @click="selectPlan(plan.id)"
                                :disabled="form.processing || props.currentSubscription?.plan_id === plan.id"
                                class="w-full py-5 rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] transition-all relative overflow-hidden group/btn active:scale-95 disabled:opacity-50 disabled:active:scale-100"
                                :class="[
                                    props.currentSubscription?.plan_id === plan.id
                                        ? 'bg-slate-800 text-slate-500'
                                        : plan.slug === 'pro' 
                                            ? 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-xl shadow-indigo-600/20' 
                                            : 'bg-amber-600 hover:bg-amber-500 text-white shadow-xl shadow-amber-600/20'
                                ]"
                            >
                                <span v-if="form.processing && form.plan_id === plan.id" class="flex items-center justify-center gap-2">
                                    <Loader2 class="w-4 h-4 animate-spin" /> Sychronizing...
                                </span>
                                <span v-else-if="props.currentSubscription?.plan_id === plan.id">Current Tier Active</span>
                                <span v-else class="flex items-center justify-center gap-2">
                                    Subscribe to {{ plan.name }} <ArrowRight class="w-4 h-4" />
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- COMPARISON TABLE (SLIM) -->
                <div class="mt-32 space-y-10">
                    <h2 class="text-2xl font-black text-white italic uppercase tracking-tighter">Feature <span class="text-indigo-500">Matrix.</span></h2>
                    <div class="overflow-x-auto rounded-[2rem] border border-slate-800 bg-slate-900/10 backdrop-blur-md">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-slate-800">
                                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-slate-500">Infrastructure Feature</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-rose-500 text-center">Free</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-indigo-400 text-center">Pro</th>
                                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.3em] text-amber-500 text-center">Enterprise</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs font-bold divide-y divide-slate-800/30">
                                <tr>
                                    <td class="p-6 text-slate-300 italic">Workstation Console Access</td>
                                    <td class="p-6 text-center"><X class="w-4 h-4 text-slate-700 mx-auto" /></td>
                                    <td class="p-6 text-center"><Check class="w-4 h-4 text-emerald-500 mx-auto" /></td>
                                    <td class="p-6 text-center"><Check class="w-4 h-4 text-emerald-500 mx-auto" /></td>
                                </tr>
                                <tr>
                                    <td class="p-6 text-slate-300 italic">Workspace Limit</td>
                                    <td class="p-6 text-center text-slate-600">0</td>
                                    <td class="p-6 text-center text-white">1 Workspace</td>
                                    <td class="p-6 text-center text-white">Unlimited</td>
                                </tr>
                                <tr>
                                    <td class="p-6 text-slate-300 italic">Project Allocation</td>
                                    <td class="p-6 text-center text-slate-600">0</td>
                                    <td class="p-6 text-center text-white">2 Projects</td>
                                    <td class="p-6 text-center text-white">Unlimited</td>
                                </tr>
                                <tr>
                                    <td class="p-6 text-slate-300 italic">Gateway Engine Mode</td>
                                    <td class="p-6 text-center text-slate-600">None</td>
                                    <td class="p-6 text-center text-white">Standard</td>
                                    <td class="p-6 text-center text-amber-500">Unrestricted</td>
                                </tr>
                                <tr>
                                    <td class="p-6 text-slate-300 italic">Priority 24/7 Support</td>
                                    <td class="p-6 text-center"><X class="w-4 h-4 text-slate-700 mx-auto" /></td>
                                    <td class="p-6 text-center text-slate-400">Limited</td>
                                    <td class="p-6 text-center"><Check class="w-4 h-4 text-emerald-500 mx-auto" /></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- SECURITY FOOTER -->
                <div class="mt-24 p-8 rounded-[2rem] bg-indigo-600/5 border border-indigo-500/20 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="w-12 h-12 rounded-xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center">
                            <ShieldCheck class="w-6 h-6" />
                        </div>
                        <div>
                            <h4 class="text-white font-black italic uppercase tracking-tight">Encrypted Infrastructure</h4>
                            <p class="text-slate-500 text-xs font-medium italic">Payments are processed through a strictly isolated security layer.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.selection\:bg-indigo-500\/30 ::selection {
    background-color: rgba(99, 102, 241, 0.3);
}
</style>

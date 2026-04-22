<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { 
    ShieldCheck, 
    Box, 
    Zap, 
    Globe, 
    Database, 
    Activity, 
    Lock, 
    Rocket,
    CheckCircle2,
    Server,
    Cpu,
    Workflow,
    ChevronDown,
    Plus,
    Minus,
    ExternalLink,
    LayoutDashboard,
    BookOpen
} from 'lucide-vue-next';
import ThemeDropdown from '@/Components/ThemeDropdown.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const isJoinDropdownOpen = ref(false);

onMounted(() => {
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.join-dropdown-trigger')) {
            isJoinDropdownOpen.value = false;
        }
    });
});

const faqs = ref([
    {
        question: "What exactly is Hubasic?",
        answer: "Hubasic is an advanced Backend-as-a-Service (BaaS) infrastructure that helps developers manage gateways, projects, and workspaces with a console-first approach. We focus on automation and high-fidelity logging for WhatsApp, Telegram, and other ecosystem tools.",
        open: false
    },
    {
        question: "How does the subscription work?",
        answer: "We offer two premium tiers: Pro and Premium. You can start with a Pro plan for individual developers or go Premium for unlimited access to workspaces and projects across your fleet.",
        open: false
    },
    {
        question: "Is there an Enterprise plan?",
        answer: "Yes, for high-scale operations requiring dedicated management, SLA guarantees, and custom hardware allocation, we offer Enterprise solutions. Please contact our support team for a custom quote.",
        open: false
    },
    {
        question: "Can I migrate my existing data?",
        answer: "Currently, we support seamless integration through our API and control panel. Data migration tools for popular databases are on our immediate roadmap.",
        open: false
    }
]);

const toggleFaq = (index) => {
    faqs.value[index].open = !faqs.value[index].open;
};
</script>

<template>
    <Head title="Ultimate BaaS Platform" />

    <div class="min-h-screen bg-slate-50 dark:bg-[#020617] text-slate-900 dark:text-slate-200 font-sans selection:bg-indigo-500/30 overflow-x-hidden scroll-smooth transition-colors duration-500">
        <!-- BACKGROUND AMBIENCE -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-indigo-500/5 dark:bg-indigo-500/10 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-blue-500/5 dark:bg-blue-500/10 blur-[120px] rounded-full"></div>
        </div>

        <!-- NAVBAR -->
        <nav class="relative z-50 flex items-center justify-between px-6 py-8 max-w-7xl mx-auto">
            <div class="flex items-center gap-12">
                <Link href="/" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center shadow-lg shadow-indigo-500/20 group-hover:scale-105 transition-transform duration-300">
                        <ShieldCheck class="text-white w-6 h-6" />
                    </div>
                    <span class="text-2xl font-black tracking-tight italic text-slate-950 dark:text-white leading-none">
                        Hu<span class="text-indigo-500">basic</span>
                    </span>
                </Link>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Platform</a>
                    <a href="#pricing" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">Pricing</a>
                    <a href="#faq" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">FAQ</a>
                </div>
            </div>

            <div class="flex items-center gap-4 relative">
                <Link :href="route('docs')" class="text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors px-4 flex items-center gap-2">
                    <BookOpen class="w-4 h-4" />
                    Docs
                </Link>

                <div v-if="canLogin" class="flex items-center gap-3">
                    <ThemeDropdown />
                    
                    <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-sm font-bold bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-2.5 rounded-xl transition-all shadow-lg shadow-indigo-500/20 flex items-center gap-2">
                        <LayoutDashboard class="w-4 h-4" />
                        Console
                    </Link>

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
                            <Link v-if="canRegister" :href="route('register')" class="flex items-center gap-3 px-6 py-3 text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-50 dark:hover:bg-slate-800 transition-all border-t border-slate-100 dark:border-slate-800/50">
                                <UserPlus class="w-4 h-4" />
                                Sign Up
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- HERO SECTION -->
                        </Link>
                        <a href="#features" class="w-full sm:w-auto text-center bg-slate-800/30 hover:bg-slate-800 text-white font-bold text-sm px-10 py-5 rounded-2xl border border-slate-700/50 transition-all">
                            View Console
                        </a>
                    </div>
                </div>

                <!-- HERO MOCKUP -->
                <div class="relative group hidden lg:block">
                    <div class="absolute inset-0 bg-indigo-500/10 blur-[60px] rounded-full group-hover:bg-indigo-500/20 transition-all"></div>
                    <div class="relative bg-slate-900/40 backdrop-blur-3xl border border-slate-800 rounded-[2.5rem] p-4 shadow-2xl overflow-hidden group-hover:scale-[1.01] transition-transform duration-700">
                        <!-- MOCKUP HEADER -->
                        <div class="flex items-center justify-between mb-4 px-4 pt-2">
                            <div class="flex gap-2">
                                <div class="w-3 h-3 rounded-full bg-rose-500/30"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500/30"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500/30"></div>
                            </div>
                            <div class="text-[10px] text-indigo-500/50 font-bold uppercase tracking-widest">hubasic-console-v2.ssh</div>
                        </div>
                        <!-- MOCKUP CONTENT -->
                        <div class="space-y-4 p-2">
                            <div class="h-64 bg-black/40 rounded-3xl border border-white/5 overflow-hidden relative group/mockup">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <Activity class="w-16 h-16 text-indigo-500/20 group-hover/mockup:text-indigo-500/40 transition-colors duration-700" />
                                </div>
                                <div class="absolute top-6 left-6 flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                    <span class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest">System Online</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="h-28 bg-black/20 rounded-3xl border border-white/5 p-6 flex flex-col justify-end">
                                    <div class="text-[10px] text-slate-600 font-bold uppercase tracking-widest mb-1">API Requests</div>
                                    <div class="text-2xl font-bold text-white italic">12.4K</div>
                                </div>
                                <div class="h-28 bg-black/20 rounded-3xl border border-white/5 p-6 flex flex-col justify-end">
                                    <div class="text-[10px] text-slate-600 font-bold uppercase tracking-widest mb-1">Active Gateways</div>
                                    <div class="text-2xl font-bold text-white italic">08</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURES SECTION -->
        <section id="features" class="relative z-10 py-32 px-6">
            <div class="max-w-7xl mx-auto space-y-24">
                <div class="text-center space-y-6">
                    <h2 class="text-5xl md:text-6xl font-bold text-slate-950 dark:text-white tracking-tighter italic">Engineering <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-indigo-400">Excellence.</span></h2>
                    <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto text-lg leading-relaxed font-medium">
                        A robust suite of tools built for high-scale operations and complex backend-to-user communications.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="p-10 rounded-[2.5rem] bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800/50 hover:border-indigo-500/30 dark:hover:border-indigo-500/30 transition-all hover:-translate-y-2 group shadow-sm hover:shadow-xl shadow-indigo-500/5">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-500/5 dark:bg-indigo-500/10 flex items-center justify-center mb-8 group-hover:bg-indigo-500 transition-all duration-500">
                            <Box class="w-8 h-8 text-indigo-600 dark:text-indigo-500 group-hover:text-white" />
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white italic mb-4">Workspace First</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed font-medium">
                            Organize your entire ecosystem into workspaces. Share secure gateways and configurations across multiple projects with a single setup.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="p-10 rounded-[2.5rem] bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800/50 hover:border-emerald-500/30 dark:hover:border-emerald-500/30 transition-all hover:-translate-y-2 group shadow-sm hover:shadow-xl shadow-emerald-500/5">
                        <div class="w-16 h-16 rounded-2xl bg-emerald-500/5 dark:bg-emerald-500/10 flex items-center justify-center mb-8 group-hover:bg-emerald-500 transition-all duration-500">
                            <Layers class="w-8 h-8 text-emerald-600 dark:text-emerald-500 group-hover:text-white" />
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white italic mb-4">Smart Hierarchy</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed font-medium">
                            Advanced fallback logic for automated gateways. If a project-level connection fails, the system instantly switches to workspace-level backups.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="p-10 rounded-[2.5rem] bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800/50 hover:border-amber-500/30 dark:hover:border-amber-500/30 transition-all hover:-translate-y-2 group shadow-sm hover:shadow-xl shadow-amber-500/5">
                        <div class="w-16 h-16 rounded-2xl bg-amber-500/5 dark:bg-amber-500/10 flex items-center justify-center mb-8 group-hover:bg-amber-500 transition-all duration-500">
                            <Terminal class="w-8 h-8 text-amber-600 dark:text-amber-500 group-hover:text-white" />
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white italic mb-4">DevOps Ready</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed font-medium">
                            Full API access, real-time logging with high retention, and developer-first documentation. Built by developers, for developers.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- HOW IT WORKS -->
        <section id="how-it-works" class="relative z-10 py-32 px-6 bg-slate-100 dark:bg-[#030712] transition-colors duration-500">
            <div class="max-w-7xl mx-auto">
                <div class="grid lg:grid-cols-2 gap-20 items-center">
                    <div class="space-y-12">
                        <div class="space-y-6">
                            <h2 class="text-5xl font-bold text-slate-950 dark:text-white italic tracking-tighter">Three Steps to <br/><span class="text-indigo-600 dark:text-indigo-500">Production.</span></h2>
                            <p class="text-slate-600 dark:text-slate-400 text-lg font-medium leading-relaxed">
                                Deploy your infrastructure in minutes. No complex configuration or server management needed.
                            </p>
                        </div>

                        <div class="space-y-8">
                            <div class="flex gap-6 group">
                                <div class="shrink-0 w-12 h-12 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-sm font-bold text-indigo-600 dark:text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">01</div>
                                <div>
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Initialize Workspace</h4>
                                    <p class="text-slate-500 text-sm font-medium">Create your first control center. A workspace manages your primary gateways and team permissions in one high-security hub.</p>
                                </div>
                            </div>
                            <div class="flex gap-6 group">
                                <div class="shrink-0 w-12 h-12 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-sm font-bold text-indigo-600 dark:text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">02</div>
                                <div>
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Connect Your Projects</h4>
                                    <p class="text-slate-500 text-sm font-medium">Link your software projects to the workspace. Each project inherits the global hierarchy of gateways and automations.</p>
                                </div>
                            </div>
                            <div class="flex gap-6 group">
                                <div class="shrink-0 w-12 h-12 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-sm font-bold text-indigo-600 dark:text-indigo-500 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">03</div>
                                <div>
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Scale Globally</h4>
                                    <p class="text-slate-500 text-sm font-medium">Launch into production. Monitor real-time traffic, manage billing, and scale your infrastructure as your user base grows.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-indigo-600 rounded-[3rem] p-1 shadow-2xl shadow-indigo-500/20">
                        <div class="bg-slate-50 dark:bg-[#0a0c10] rounded-[2.9rem] p-12 lg:p-16">
                            <div class="space-y-8">
                                <div class="p-6 rounded-2xl bg-white dark:bg-indigo-500/5 border border-slate-200 dark:border-indigo-500/20 shadow-sm">
                                    <div class="flex items-center gap-4 mb-4">
                                        <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                                        <span class="text-[10px] font-bold uppercase text-indigo-600 dark:text-indigo-400 tracking-widest leading-none">Status: Running</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-200 dark:bg-slate-800 rounded-full mb-2">
                                        <div class="h-full w-4/5 bg-indigo-500 rounded-full shadow-[0_0_10px_rgba(99,102,241,0.5)]"></div>
                                    </div>
                                    <div class="flex justify-between text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                        <span>CPU Load</span>
                                        <span class="text-indigo-600 dark:text-indigo-400">82%</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 shadow-sm">
                                        <div class="text-[9px] font-bold text-slate-500 dark:text-slate-600 uppercase tracking-widest mb-1">Queue</div>
                                        <div class="text-lg font-bold text-slate-900 dark:text-white italic">412ms</div>
                                    </div>
                                    <div class="p-6 rounded-2xl bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 shadow-sm">
                                        <div class="text-[9px] font-bold text-slate-500 dark:text-slate-600 uppercase tracking-widest mb-1">Memory</div>
                                        <div class="text-lg font-bold text-slate-900 dark:text-white italic">2.4GB</div>
                                    </div>
                                </div>
                                <button class="w-full py-5 rounded-2xl bg-indigo-600 text-white font-bold uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 hover:bg-indigo-500 transition-all hover:scale-[1.02] active:scale-[0.98]">
                                    Refresh Console Status
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PRICING SECTION -->
        <section id="pricing" class="relative z-10 py-32 px-6">
            <div class="max-w-7xl mx-auto space-y-24">
                <div class="text-center space-y-6">
                    <h2 class="text-5xl md:text-6xl font-bold text-slate-950 dark:text-white tracking-tighter italic">Choose Your <span class="text-indigo-600 dark:text-indigo-500">Tier.</span></h2>
                    <p class="text-slate-600 dark:text-slate-400 max-w-2xl mx-auto text-lg leading-relaxed font-medium">
                        Flexible pricing designed to grow with your applications. Scale to production with professional tools.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <!-- Pro -->
                    <div class="p-10 rounded-[2.5rem] bg-indigo-500/5 dark:bg-indigo-500/5 border-2 border-indigo-500 flex flex-col items-center text-center relative shadow-2xl shadow-indigo-500/10">
                        <div class="absolute -top-4 bg-indigo-500 text-white text-[9px] font-bold uppercase tracking-[0.2em] px-5 py-2 rounded-full shadow-lg">Most Popular</div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400 mb-6">Pro Developer</span>
                        <div class="text-4xl font-bold text-slate-950 dark:text-white italic mb-1">RP 10K</div>
                        <div class="text-[10px] font-bold text-slate-500 dark:text-slate-500 uppercase tracking-widest mb-8">per month</div>
                        <ul class="space-y-4 mb-12 w-full text-left">
                            <li class="flex items-center gap-3 text-sm text-slate-900 dark:text-white font-bold">
                                <CheckCircle2 class="w-4 h-4 text-indigo-600 dark:text-indigo-400" /> 1 Full Workspace
                            </li>
                            <li class="flex items-center gap-3 text-sm text-slate-900 dark:text-white font-bold">
                                <CheckCircle2 class="w-4 h-4 text-indigo-600 dark:text-indigo-400" /> Max 2 High-Speed Projects
                            </li>
                            <li class="flex items-center gap-3 text-sm text-slate-900 dark:text-white font-bold">
                                <CheckCircle2 class="w-4 h-4 text-indigo-600 dark:text-indigo-400" /> Full Console Access
                            </li>
                            <li class="flex items-center gap-3 text-sm text-slate-900 dark:text-white font-bold">
                                <CheckCircle2 class="w-4 h-4 text-indigo-600 dark:text-indigo-400" /> Advanced Log Retention
                            </li>
                        </ul>
                        <Link :href="route('register')" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm py-5 rounded-[1.5rem] transition-all shadow-xl shadow-indigo-600/40 hover:-translate-y-1">
                            Get Pro Access
                        </Link>
                    </div>

                    <!-- Premium -->
                    <div class="p-10 rounded-[2.5rem] bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800 flex flex-col items-center text-center group hover:border-slate-400 dark:hover:border-slate-600 transition-all shadow-sm">
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500 dark:text-slate-500 mb-6">Enterprise Elite</span>
                        <div class="text-4xl font-bold text-slate-950 dark:text-white italic mb-1">RP 100K</div>
                        <div class="text-[10px] font-bold text-slate-400 dark:text-slate-600 uppercase tracking-widest mb-8">per month</div>
                        <ul class="space-y-4 mb-12 w-full text-left">
                            <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400 font-medium">
                                <CheckCircle2 class="w-4 h-4 text-emerald-600 dark:text-emerald-500" /> Unlimited Workspaces
                            </li>
                            <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400 font-medium">
                                <CheckCircle2 class="w-4 h-4 text-emerald-600 dark:text-emerald-500" /> Unlimited Tech Projects
                            </li>
                            <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400 font-medium">
                                <CheckCircle2 class="w-4 h-4 text-emerald-600 dark:text-emerald-500" /> Dedicated SLA Support
                            </li>
                            <li class="flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400 font-medium">
                                <CheckCircle2 class="w-4 h-4 text-emerald-600 dark:text-emerald-500" /> Priority Global Fallback
                            </li>
                        </ul>
                        <Link :href="route('register')" class="w-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-950 dark:text-slate-300 font-bold text-sm py-5 rounded-[1.5rem] transition-all">
                            Go Unlimited
                        </Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ SECTION -->
        <!-- FAQ SECTION -->
        <section id="faq" class="relative z-10 py-32 px-6 bg-slate-50 dark:bg-[#020617] transition-colors duration-500">
            <div class="max-w-3xl mx-auto space-y-16">
                <div class="text-center space-y-4">
                    <h2 class="text-4xl font-bold text-slate-950 dark:text-white italic tracking-tighter">Common <span class="text-indigo-600 dark:text-indigo-500">Questions.</span></h2>
                    <p class="text-slate-500 dark:text-slate-500 font-medium">Everything you need to know about the Hubasic platform.</p>
                </div>

                <div class="space-y-4">
                    <div v-for="(faq, index) in faqs" :key="index" class="p-6 rounded-[2rem] bg-white dark:bg-[#0d111c] border border-slate-200 dark:border-slate-800/50 cursor-pointer transition-all hover:bg-slate-50 dark:hover:bg-[#121724] shadow-sm" @click="toggleFaq(index)">
                        <div class="flex items-center justify-between">
                            <h4 class="text-lg font-bold text-slate-900 dark:text-white italic">{{ faq.question }}</h4>
                            <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-center justify-center text-indigo-600 dark:text-indigo-500">
                                <Plus v-if="!faq.open" class="w-4 h-4" />
                                <Minus v-else class="w-4 h-4" />
                            </div>
                        </div>
                        <div v-show="faq.open" class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-800 animate-in fade-in slide-in-from-top-2 duration-300">
                            <p class="text-slate-500 dark:text-slate-500 font-medium leading-relaxed">{{ faq.answer }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="relative z-10 py-32 px-6">
            <div class="max-w-5xl mx-auto rounded-[4rem] bg-indigo-600 p-12 md:p-24 text-center space-y-12 shadow-2xl shadow-indigo-600/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-80 h-80 bg-white/10 blur-[100px] -mr-40 -mt-40 rounded-full animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-indigo-400/20 blur-[100px] -ml-40 -mb-40 rounded-full animate-pulse"></div>
                
                <h2 class="text-5xl md:text-7xl font-bold text-white leading-tight italic tracking-tighter">Stop Coding, Start <span class="text-indigo-950">Shipping.</span></h2>
                <p class="text-indigo-100 text-lg md:text-xl max-w-2xl mx-auto font-bold opacity-80 italic">
                    Join the elite circle of developers who focus on scaling, not infrastructure maintenance.
                </p>
                <div class="pt-6">
                    <Link :href="route('register')" class="inline-flex items-center gap-4 bg-white text-indigo-700 font-bold px-12 py-6 rounded-[2rem] text-xl hover:bg-slate-50 transition-all hover:scale-105 active:scale-95 shadow-2xl">
                        Deploy Hubasic Now <ArrowRight class="w-6 h-6" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="relative z-10 pt-32 pb-12 border-t border-slate-200 dark:border-slate-900 bg-white dark:bg-[#01030a] transition-colors duration-500">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-16 mb-32">
                <div class="space-y-8">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-600/30">
                            <ShieldCheck class="text-white w-6 h-6" />
                        </div>
                        <span class="text-2xl font-bold italic text-slate-950 dark:text-white leading-none">Hu<span class="text-indigo-500">basic</span></span>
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
                        <li><Link :href="route('docs')" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Architecture</Link></li>
                        <li><Link :href="route('docs')" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Full Guide</Link></li>
                        <li><a href="#pricing" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Pricing Plan</a></li>
                        <li><a href="#faq" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Common FAQ</a></li>
                    </ul>
                </div>
                <div class="space-y-8">
                    <h4 class="text-slate-900 dark:text-white font-bold text-xs uppercase tracking-[0.2em]">Resources</h4>
                    <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-500 font-bold tracking-widest">
                        <li><Link :href="route('docs')" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors flex items-center gap-2">API Docs <ExternalLink class="w-3 h-3" /></Link></li>
                        <li><Link :href="route('changelog')" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Changelog</Link></li>
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Status Board</a></li>
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">System Help</a></li>
                    </ul>
                </div>
                <div class="space-y-8">
                    <h4 class="text-slate-900 dark:text-white font-bold text-xs uppercase tracking-[0.2em]">Enterprise</h4>
                    <ul class="space-y-4 text-sm text-slate-500 dark:text-slate-500 font-bold tracking-widest">
                        <li><a href="mailto:support@hubasic.com" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Contact Expert</a></li>
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Custom Solution</a></li>
                        <li><a href="#" class="hover:text-indigo-600 dark:hover:text-indigo-500 transition-colors">Media Kit</a></li>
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

<style>
html {
    scroll-behavior: smooth;
}

@keyframes pulse-glow {
    0%, 100% { opacity: 0.1; transform: scale(1); }
    50% { opacity: 0.15; transform: scale(1.1); }
}

.no-scrollbar::-webkit-scrollbar {
    display: none;
}

/* Custom transitions */
.animate-in {
    animation-fill-mode: forwards;
}
</style>

<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Zap, Cpu, Network, Globe, Activity, Layers } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});

const nodeLayers = [
    { title: 'Core Node', icon: Cpu, desc: 'Authentication, Database Engine, and S3 Storage Vaults.' },
    { title: 'Gateway Node', icon: Network, desc: 'WhatsApp Proxy, Telegram Bot Tunnels, and Event Webhooks.' },
    { title: 'Operations Node', icon: Activity, desc: 'Traffic Analytics, Rate Limits, and Global Short-linking.' },
];
</script>

<template>
    <Head title="Prolog - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-20">
            <!-- Header -->
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest uppercase italic">
                    <Zap class="w-3.5 h-3.5 fill-current" /> Protocol v1.4.2
                </div>
                <h1 class="text-6xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-[12px]">Infrastructure <span class="text-indigo-500">Node.</span></h1>
                <p class="text-xl text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-4xl">
                    Organized around high-availability REST architecture, Hubasic provides a unified interface for isolated operational nodes and communication gateways.
                </p>
            </div>

            <!-- Global Context Card -->
            <div class="p-10 lg:p-14 rounded-[4rem] bg-indigo-50 dark:bg-indigo-600/5 border border-indigo-100 dark:border-indigo-500/10 shadow-2xl relative overflow-hidden group transition-all">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <h4 class="text-indigo-600 dark:text-indigo-400 font-black italic tracking-widest uppercase text-xs">Infrastructure Context</h4>
                        <div class="space-y-4">
                            <p class="text-lg font-bold text-slate-900 dark:text-white italic tracking-tight">Accessing your nodes requires a dual-context routing strategy:</p>
                            <div class="space-y-3">
                                <div class="flex items-center gap-4 p-5 bg-white dark:bg-black/40 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:scale-[1.02] group/url hover:border-indigo-500/30">
                                    <div class="px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 text-[9px] font-black text-slate-500 uppercase italic">Project</div>
                                    <code class="text-indigo-600 dark:text-indigo-400 font-mono text-sm font-bold tracking-tight">/v1/{ws_slug}/{project_slug}/...</code>
                                </div>
                                <div class="flex items-center gap-4 p-5 bg-white dark:bg-black/40 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm transition-all hover:scale-[1.02] group/url hover:border-indigo-500/30">
                                    <div class="px-2 py-1 rounded bg-slate-100 dark:bg-slate-800 text-[9px] font-black text-slate-500 uppercase italic">Workspace</div>
                                    <code class="text-indigo-600 dark:text-indigo-400 font-mono text-sm font-bold tracking-tight">/v1/gw/{workspace_slug}/...</code>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-indigo-600 rounded-[3rem] p-10 text-white shadow-2xl relative overflow-hidden shadow-indigo-500/20">
                        <Layers class="w-12 h-12 opacity-20 mb-6" />
                        <h5 class="text-2xl font-black italic tracking-tight mb-4 uppercase">Unified Gateway</h5>
                        <p class="text-xs font-medium text-indigo-100 leading-relaxed italic opacity-90">
                            Our gateway protocol ensures that if a Project node is unreachable, the system automatically attempts a workspace-level fallback, maintaining state across the entire cluster.
                        </p>
                        <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-white/5 rounded-full blur-3xl"></div>
                    </div>
                </div>
            </div>

            <!-- Node Layers -->
            <div class="space-y-10 px-4">
                 <div class="flex items-center gap-4">
                    <Globe class="w-6 h-6 text-indigo-500" />
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Operational Layers</h3>
                 </div>
                 <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="layer in nodeLayers" :key="layer.title" class="p-10 rounded-[3rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 hover:border-indigo-500/30 transition-all group">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-all border border-indigo-500/5 group-hover:border-indigo-500/20">
                            <component :is="layer.icon" class="w-7 h-7" />
                        </div>
                        <div class="space-y-2">
                            <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase">{{ layer.title }}</h5>
                            <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">{{ layer.desc }}</p>
                        </div>
                    </div>
                 </div>
            </div>
        </div>
    </DocsLayout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Cpu, Terminal, Database, Code, Activity, ShieldCheck, Settings } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="Infrastructure API - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-indigo-400">
                    <Cpu class="w-5 h-5 group-hover:rotate-90 transition-transform duration-500" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Infrastructure Node</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-8 uppercase">Infrastructure API</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Full programmatic control over your project environments, state synchronization, and operational health nodes.
                </p>
            </div>

            <!-- Project Isolation Info -->
            <div class="p-10 rounded-[3rem] bg-indigo-600 text-white shadow-xl relative overflow-hidden group">
                <div class="relative z-10 flex flex-col md:flex-row gap-10 items-center">
                    <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center border border-white/10">
                        <ShieldCheck class="w-8 h-8" />
                    </div>
                    <div class="flex-1 space-y-2">
                        <h4 class="text-xl font-black italic tracking-tight uppercase">Logical Sandbox</h4>
                        <p class="text-xs font-medium text-indigo-100 leading-relaxed italic opacity-90">
                            Every project in Hubasic is treated as a unique, logically isolated sandbox. Environment variables, database sessions, and gateway configurations are partitioned at the infrastructure level to prevent cross-node interference.
                        </p>
                    </div>
                </div>
                <div class="absolute -top-20 -left-20 w-64 h-64 bg-white/5 blur-[100px] rounded-full"></div>
            </div>

            <!-- Endpoints -->
            <div class="space-y-12">
                <!-- LIST ENVS -->
                <div class="space-y-8 group">
                    <div class="flex flex-col lg:flex-row gap-12 items-start">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest rounded-lg italic uppercase">GET</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Environment Vault</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                    Fetch the current operational environment variables. Hubasic decrypts these only during the lifecycle of this authenticated request.
                                </p>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 group-hover:border-indigo-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/envs</code>
                            </div>
                        </div>

                        <div class="lg:w-[440px]">
                            <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-indigo-500/10 group-hover:border-indigo-500/30">
                                <span class="text-[10px] font-black text-indigo-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-indigo-500/20 underline-offset-4">Vault Response</span>
                                <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "status": "success",
  "envs": {
    "APP_KEY": "base64:xxxx",
    "DB_CONNECTION": "hubasic_virtual",
    "NODE_REGION": "sgp1"
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PROJECT STATUS -->
                <div class="space-y-8 group border-t border-slate-100 dark:border-slate-800/50 pt-12">
                     <div class="flex flex-col lg:flex-row gap-12 items-start">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-black tracking-widest rounded-lg italic uppercase">GET</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Node Status</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                    Inspect the high-level health metrics of your project node, including memory pressure and session uptime.
                                </p>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 group-hover:border-emerald-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/status</code>
                            </div>
                        </div>

                        <div class="lg:w-[440px]">
                            <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-emerald-500/10 group-hover:border-emerald-500/30">
                                <span class="text-[10px] font-black text-emerald-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-emerald-500/20 underline-offset-4">Metrics JSON</span>
                                <pre class="font-mono text-[12px] leading-relaxed text-emerald-400/80 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "status": "online",
  "uptime": "14d 2h 12m",
  "memory": "256MB/512MB",
  "last_synced": "2023-10-01 12:00:00"
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-indigo-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                        <Settings class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Global Config Sync</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Changes made via the Infrastructure API are propagated to all edge gateway nodes within 1.5 seconds.</p>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-indigo-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                        <Activity class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Audit Trail</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Every Infrastructure API call is logged with the origin IP and timestamp, accessible via the Workspace Dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

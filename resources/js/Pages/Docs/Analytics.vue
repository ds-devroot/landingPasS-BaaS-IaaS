<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { BarChart, Activity, Cpu, Search, LineChart, Globe, Zap } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="Analytics Matrix - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-indigo-400">
                    <BarChart class="w-5 h-5 group-hover:scale-y-125 transition-transform origin-bottom" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Operations Hub</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-8 uppercase">Analytics Matrix</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Real-time traffic inspection and performance profiling for your project's Infrastructure and Gateway nodes.
                </p>
            </div>

            <!-- Global Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-8 rounded-[2.5rem] bg-indigo-500/5 border border-indigo-500/10 space-y-4">
                    <Zap class="w-6 h-6 text-indigo-500" />
                    <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white">Live Requests</h4>
                    <p class="text-[10px] text-slate-500 font-medium italic leading-relaxed">Sub-second latency tracking across all communication gateways.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] bg-emerald-500/5 border border-emerald-500/10 space-y-4">
                    <Globe class="w-6 h-6 text-emerald-500" />
                    <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white">Regional Spread</h4>
                    <p class="text-[10px] text-slate-500 font-medium italic leading-relaxed">Geographical distribution of incoming Infrastructure API calls.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] bg-rose-500/5 border border-rose-500/10 space-y-4">
                    <Activity class="w-6 h-6 text-rose-500" />
                    <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white">Error Matrix</h4>
                    <p class="text-[10px] text-slate-500 font-medium italic leading-relaxed">Detailed breakdown of 4xx and 5xx responses by node type.</p>
                </div>
            </div>

            <!-- Endpoints -->
            <div class="space-y-12">
                <!-- TRAFFIC METRICS -->
                <div class="space-y-8 group">
                    <div class="flex flex-col lg:flex-row gap-12 items-start">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest rounded-lg italic uppercase">GET</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Traffic Snapshot</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                    Retrieve a comprehensive summary of request volume and throughput for the last 24 hours.
                                </p>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 group-hover:border-indigo-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/analytics/traffic</code>
                            </div>
                        </div>

                        <div class="lg:w-[440px]">
                            <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-indigo-500/10 group-hover:border-indigo-500/30">
                                <span class="text-[10px] font-black text-indigo-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-indigo-500/20 underline-offset-4">Matrix Response</span>
                                <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "period": "24h",
  "total_requests": 84290,
  "nodes": {
    "sql": "45%",
    "wa_gateway": "30%",
    "auth": "25%"
  },
  "avg_latency": "142ms"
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
                        <LineChart class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Operational Drift</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Monitor performance baseline changes over time to identify resource bottlenecks before they impact production.</p>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-indigo-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                        <Search class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Structured Trace</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Every request includes a unique <code class="text-indigo-500">X-Hub-Trace-ID</code> header, allowing you to correlate gateway traffic with internal engine execution logs.</p>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

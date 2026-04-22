<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Link, Zap, Globe, RefreshCcw, MousePointer2, BarChart3, Fingerprint } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="Short URL Service - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-indigo-400">
                    <Link class="w-5 h-5 group-hover:rotate-45 transition-transform" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Infrastructure Node</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-8 uppercase">Short URL Service</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    High-performance global redirection engine with real-time link-state management and forensic click analytics.
                </p>
            </div>

            <!-- Redirection Logic Info -->
            <div class="p-10 rounded-[3rem] bg-indigo-600 text-white shadow-xl relative overflow-hidden group">
                <div class="relative z-10 flex flex-col md:flex-row gap-10 items-center">
                    <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center border border-white/10">
                        <Zap class="w-8 h-8" />
                    </div>
                    <div class="flex-1 space-y-2">
                        <h4 class="text-xl font-black italic tracking-tight uppercase">Sub-50ms Redirection</h4>
                        <p class="text-xs font-medium text-indigo-100 leading-relaxed italic opacity-90">
                            Our short-link nodes are strategically deployed across 12 global edge regions. Redirection is handled at the network edge, ensuring near-instant handoff to your target destination for worldwide users.
                        </p>
                    </div>
                </div>
                <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-white/5 blur-[100px] rounded-full"></div>
            </div>

            <!-- Endpoints -->
            <div class="space-y-12">
                <!-- CREATE LINK -->
                <div class="space-y-8 group">
                    <div class="flex flex-col lg:flex-row gap-12 items-start">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest rounded-lg italic uppercase">POST</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Generate Link</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                    Create a trackable short URL for any destination. Options include custom slugs and expiration TTLs.
                                </p>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 group-hover:border-indigo-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/short-urls/create</code>
                            </div>
                        </div>

                        <div class="lg:w-[440px]">
                            <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-indigo-500/10 group-hover:border-indigo-500/30">
                                <span class="text-[10px] font-black text-indigo-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-indigo-500/20 underline-offset-4">Payload Spec</span>
                                <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "destination": "https://company.com/blog/article-1",
  "slug": "promo-2024",
  "ttl_days": 30,
  "track_ip": true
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
                        <MousePointer2 class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Smart Tracking</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Capture device type, browser, and approximate geographical location for every click without infringing session privacy.</p>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-indigo-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                        <RefreshCcw class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Dynamic Hot-Swap</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Update the destination of an active short-link instantly via the API. Global edge nodes sync the new target within milliseconds.</p>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

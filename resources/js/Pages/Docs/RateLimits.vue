<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Timer, Zap, Shield, AlertTriangle, ShieldAlert } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="Traffic Control - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-amber-500">
                    <Timer class="w-5 h-5 group-hover:animate-spin" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Infrastructure Safety</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-amber-500/20 underline-offset-8 uppercase">Traffic Control</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Ensuring node stability via intelligent tier-based throttling and real-time operational enforcement.
                </p>
            </div>

            <!-- Policy Table -->
            <div class="overflow-hidden rounded-[3rem] border border-slate-200 dark:border-slate-800 bg-white dark:bg-white/5 shadow-xl relative group">
                <table class="w-full text-left border-collapse relative z-10">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/50 transition-colors">
                            <th class="px-10 py-8 text-[10px] font-black tracking-[0.2em] text-slate-900 dark:text-white italic border-b border-slate-200 dark:border-slate-800 uppercase font-mono">Tier Logic</th>
                            <th class="px-10 py-8 text-[10px] font-black tracking-[0.2em] text-slate-900 dark:text-white italic border-b border-slate-200 dark:border-slate-800 uppercase font-mono">Monthly Cap</th>
                            <th class="px-10 py-8 text-[10px] font-black tracking-[0.2em] text-slate-900 dark:text-white italic border-b border-slate-200 dark:border-slate-800 uppercase font-mono text-indigo-500">Rate (RPM)</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-500 dark:text-slate-400 font-medium italic text-sm">
                        <tr class="hover:bg-amber-500/5 transition-colors group/row">
                            <td class="px-10 py-8 border-b border-slate-100 dark:border-slate-800/50 group-hover/row:text-slate-900 dark:group-hover/row:text-white transition-colors">Infrastructure Core (Free)</td>
                            <td class="px-10 py-8 border-b border-slate-100 dark:border-slate-800/50">50,000</td>
                            <td class="px-10 py-8 border-b border-slate-100 dark:border-slate-800/50 font-mono text-amber-600 dark:text-amber-400 font-black">100</td>
                        </tr>
                        <tr class="hover:bg-amber-500/5 transition-colors group/row">
                            <td class="px-10 py-8 border-b border-slate-100 dark:border-slate-800/50 group-hover/row:text-slate-900 dark:group-hover/row:text-white transition-colors">Advanced Node (Pro)</td>
                            <td class="px-10 py-8 border-b border-slate-100 dark:border-slate-800/50">1,000,000</td>
                            <td class="px-10 py-8 border-b border-slate-100 dark:border-slate-800/50 font-mono text-amber-600 dark:text-amber-400 font-black">2,000</td>
                        </tr>
                        <tr class="hover:bg-amber-500/5 transition-colors group/row">
                            <td class="px-10 py-8 group-hover/row:text-slate-900 dark:group-hover/row:text-white transition-colors uppercase font-black">Enterprise Clusters</td>
                            <td class="px-10 py-8">Unlimited</td>
                            <td class="px-10 py-8 font-mono text-indigo-600 dark:text-indigo-400 font-black tracking-[0.2em]">CUSTOM</td>
                        </tr>
                    </tbody>
                </table>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-amber-500/5 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>

            <!-- Throttling Logic -->
            <div class="space-y-10 group">
                <div class="flex flex-col lg:flex-row gap-12 items-start">
                    <div class="flex-1 space-y-8">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <ShieldAlert class="w-6 h-6 text-amber-500" />
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Throttling Protocol</h3>
                            </div>
                            <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                When you exceed the allocated RPM for your tier, Hubasic nodes will return a <code class="text-amber-500 font-bold">429 Too Many Requests</code> status.
                            </p>
                        </div>

                        <div class="p-8 rounded-[2rem] bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-slate-800 space-y-4 shadow-sm">
                             <h5 class="text-xs font-black text-slate-900 dark:text-white italic tracking-widest uppercase">Inspect Headers</h5>
                             <div class="space-y-3">
                                <div class="flex justify-between items-center text-[11px] font-medium italic">
                                    <span class="text-slate-400 uppercase font-mono">X-RateLimit-Limit</span>
                                    <span class="text-slate-900 dark:text-white font-bold">2000</span>
                                </div>
                                <div class="flex justify-between items-center text-[11px] font-medium italic">
                                    <span class="text-slate-400 uppercase font-mono">X-RateLimit-Remaining</span>
                                    <span class="text-slate-900 dark:text-white font-bold">0</span>
                                </div>
                                <div class="flex justify-between items-center text-[11px] font-medium italic">
                                    <span class="text-slate-400 uppercase font-mono">Retry-After</span>
                                    <span class="text-amber-500 font-bold">45s</span>
                                </div>
                             </div>
                        </div>
                    </div>

                    <div class="lg:w-[440px]">
                        <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl group-hover:border-amber-500/30 transition-all">
                             <span class="text-[10px] font-black text-amber-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-amber-500/20 underline-offset-4">Error Payload</span>
                            <pre class="font-mono text-[12px] leading-relaxed text-amber-400/80 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "status": 429,
  "error": "too_many_requests",
  "message": "Node RPM cap exceeded.",
  "retry_after": 45
}</pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

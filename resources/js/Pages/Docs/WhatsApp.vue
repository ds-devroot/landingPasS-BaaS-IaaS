<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { MessageSquare, Check, Copy, Zap, Image, FileText, Activity, Layers } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});

const copied = ref(false);
const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    copied.value = true;
    setTimeout(() => { copied.value = false; }, 2000);
};

const endpoints = [
    {
        method: 'POST',
        path: '/wa/send',
        name: 'Send Text Message',
        description: 'Send a standard WhatsApp message using the active project or workspace session.',
        payload: `{
  "to": "628123456789",
  "message": "Hello from Hubasic API Node!"
}`
    },
    {
        method: 'POST',
        path: '/wa/send-image',
        name: 'Send Image Media',
        description: 'Broadcast images with optional captions via global edge nodes.',
        payload: `{
  "to": "628123456789",
  "imageUrl": "https://assets.hubasic.com/example.jpg",
  "caption": "Check this update!"
}`
    },
    {
        method: 'POST',
        path: '/wa/send-document',
        name: 'Send Document',
        description: 'Transmit PDFs, Docs, or spreadsheets with custom metadata.',
        payload: `{
  "to": "628123456789",
  "documentUrl": "https://assets.hubasic.com/report.pdf",
  "filename": "Monthly_Report.pdf",
  "mimetype": "application/pdf"
}`
    }
];
</script>

<template>
    <Head title="WhatsApp Gateway - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-emerald-500">
                    <MessageSquare class="w-5 h-5 group-hover:scale-110 transition-transform" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Communication Node</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-emerald-500/20 underline-offset-8">WhatsApp Gateway</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    A high-performance messaging proxy that intelligently routes traffic through isolated project sessions or workspace-level fallback nodes.
                </p>
            </div>

            <!-- Fallback Logic Info -->
            <div class="p-8 rounded-[2.5rem] bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row gap-8 items-center group transition-all hover:bg-white dark:hover:bg-white/10 shadow-sm">
                <div class="w-16 h-16 rounded-3xl bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:rotate-6 transition-transform">
                    <Layers class="w-8 h-8" />
                </div>
                <div class="flex-1 space-y-2 text-center md:text-left">
                    <h4 class="text-sm font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Active Provider Fallback</h4>
                    <p class="text-[11px] text-slate-500 font-medium italic leading-relaxed">
                        Our gateway logic automatically detects if your Project-level session is offline. If so, it seamlessly fails over to your <strong class="text-emerald-500 uppercase">Workspace Node</strong> to ensure 99.9% transmission uptime.
                    </p>
                </div>
            </div>

            <!-- Endpoints Grid -->
            <div class="space-y-12">
                <div v-for="ep in endpoints" :key="ep.path" class="space-y-8 group">
                    <div class="flex flex-col lg:flex-row gap-10">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-[10px] font-black tracking-widest rounded-lg italic">{{ ep.method }}</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight">{{ ep.name }}</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">{{ ep.description }}</p>
                            </div>

                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 flex items-center gap-4 group-hover:border-emerald-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}{{ ep.path }}</code>
                            </div>
                        </div>

                        <div class="lg:w-[420px]">
                            <div class="bg-black rounded-[2.5rem] p-8 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-emerald-500/10 group-hover:border-emerald-500/30">
                                <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-4">
                                    <span class="text-[10px] font-black text-emerald-500 tracking-widest uppercase italic font-mono px-3 py-1 bg-emerald-500/5 rounded-lg border border-emerald-500/10">Payload Spec</span>
                                    <button @click="copyToClipboard(ep.payload)" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl transition-all border border-transparent hover:border-emerald-500/30">
                                        <component :is="copied ? Check : Copy" class="w-4 h-4" :class="copied ? 'text-emerald-500' : 'text-slate-400'" />
                                    </button>
                                </div>
                                <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto whitespace-pre-wrap select-all italic">{{ ep.payload }}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Health Node -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 hover:border-emerald-500/30 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
                        <Activity class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase">Status Tracking</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Monitor node health via <code class="text-emerald-500 font-bold">GET /wa/status</code>. Returns session battery, connection strength, and engine uptime.</p>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 hover:border-emerald-500/30 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-slate-500/10 flex items-center justify-center text-slate-600 dark:text-slate-400 group-hover:scale-110 transition-transform">
                        <Zap class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase">Transmission Latency</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Average message dispatch: <strong class="text-emerald-600">850ms</strong>. Direct tunneling ensures no middle-man delay between Hubasic and your node.</p>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

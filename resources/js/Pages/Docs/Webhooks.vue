<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Webhook, Activity, Radio, Lock, Bell, ShieldCheck, Zap } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="Event Webhooks - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-rose-500">
                    <Webhook class="w-5 h-5 group-hover:rotate-45 transition-transform" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Event Stream</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-rose-500/20 underline-offset-8 uppercase">Event Webhooks</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Asynchronous event notifications pushed directly to your infrastructure via secure HTTPS POST nodes.
                </p>
            </div>

            <!-- Signature Logic -->
            <div class="bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-slate-800 p-10 rounded-[2.5rem] space-y-8 group transition-all hover:bg-white dark:hover:bg-white/10 shadow-sm relative overflow-hidden">
                <div class="relative z-10 flex flex-col lg:flex-row gap-12 items-center">
                    <div class="flex-1 space-y-4">
                        <div class="flex items-center gap-3">
                            <ShieldCheck class="w-6 h-6 text-rose-500" />
                            <h3 class="text-xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">HMAC Verification</h3>
                        </div>
                        <p class="text-xs text-slate-500 font-medium italic leading-relaxed">
                            To ensure authenticity, every payload is signed with your project's secret key. Verify the <code class="text-rose-500 font-bold">X-Hubasic-Signature</code> header using SHA256 HMAC.
                        </p>
                    </div>
                    <div class="lg:w-[400px] bg-black p-6 rounded-2xl border border-white/5 shadow-2xl transition-all group-hover:border-rose-500/30">
                        <pre class="text-[11px] text-rose-400/80 font-mono italic leading-relaxed whitespace-pre-wrap">
# Verification Logic (Node.js)
const hmac = crypto.createHmac('sha256', secret);
const digest = hmac.update(payload).digest('hex');
const isValid = signature === digest;</pre>
                    </div>
                </div>
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-rose-500/5 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
            </div>

            <!-- Payload Spec -->
            <div class="space-y-10 group">
                <div class="flex flex-col lg:flex-row gap-12 items-start">
                    <div class="flex-1 space-y-8">
                        <div class="space-y-4">
                            <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase">Payload Manifest</h3>
                            <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                Unified payload structure for all event types. Includes event metadata and specific resource data.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2">
                                <span class="text-[9px] font-black text-rose-500 uppercase tracking-widest font-mono italic">whatsapp.message</span>
                                <p class="text-[10px] text-slate-500 italic font-medium">Triggered on incoming WA text/media.</p>
                            </div>
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-2">
                                <span class="text-[9px] font-black text-rose-500 uppercase tracking-widest font-mono italic">deploy.success</span>
                                <p class="text-[10px] text-slate-500 italic font-medium">Triggered after successful CI/CD deployment.</p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:w-[440px]">
                        <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl group-hover:border-rose-500/30 transition-all">
                             <span class="text-[10px] font-black text-rose-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-rose-500/20 underline-offset-4">Event JSON Spec</span>
                            <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "event": "whatsapp.message",
  "project_id": "hub-xxxx",
  "timestamp": 1695840000,
  "data": {
    "from": "628xxx",
    "text": "Hello World",
    "is_group": false
  }
}</pre>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-rose-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 flex items-center justify-center text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform">
                        <Zap class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Retry Logic</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic leading-relaxed">Hubasic attempts 3 retries (1m, 5m, 15m) if your node returns anything other than 200 OK. Success rate currently at <strong class="text-rose-500 underline decoration-rose-500/20 underline-offset-2">99.8%</strong>.</p>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-rose-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 flex items-center justify-center text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform">
                        <Bell class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Global Logs</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic leading-relaxed">Full delivery history and response payloads are available in the <strong class="text-rose-500 underline decoration-rose-500/20 underline-offset-2 italic">Operation Hub</strong> for easy debugging.</p>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Send, Check, Copy, Zap, Bot, Users, MessageCircle, Settings2 } from 'lucide-vue-next';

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

const setupSteps = [
    { title: 'Create Bot', desc: 'Message @BotFather to create a new token.' },
    { title: 'Configure Node', desc: 'Paste the token into your Project Settings.' },
    { title: 'Auto-Sync', desc: 'Hubasic will automatically establish a secure tunnel.' },
];
</script>

<template>
    <Head title="Telegram Gateway - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-sky-500">
                    <Send class="w-5 h-5 group-hover:translate-x-1 transition-transform" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Communication Node</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-sky-500/20 underline-offset-8">Telegram Gateway</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Seamless Bot API tunneling with native support for multi-tenant group detection and topic-specific routing.
                </p>
            </div>

            <!-- Configuration Steps -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div v-for="(step, i) in setupSteps" :key="i" class="p-8 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-4 hover:border-sky-500/30 transition-all group">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/10 flex items-center justify-center text-sky-600 dark:text-sky-400 group-hover:scale-110 transition-transform">
                        <span class="text-xs font-black">{{ i + 1 }}</span>
                    </div>
                    <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase">{{ step.title }}</h5>
                    <p class="text-[10px] text-slate-500 leading-relaxed font-medium italic">{{ step.desc }}</p>
                </div>
            </div>

            <!-- Send Message Spec -->
            <div class="space-y-10 group">
                <div class="flex flex-col lg:flex-row gap-12 items-start">
                    <div class="flex-1 space-y-8">
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="px-3 py-1 bg-sky-500/10 border border-sky-500/20 text-sky-600 dark:text-sky-400 text-[10px] font-black tracking-widest rounded-lg italic uppercase">POST</span>
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase leading-none">Dispatch Message</h3>
                            </div>
                            <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                Send rich-text messages (HTML supported) to private chats, groups, or specific sub-topics.
                            </p>
                        </div>

                        <ul class="space-y-3">
                            <li class="flex items-center gap-4">
                                <MessageCircle class="w-4 h-4 text-sky-500" />
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">Support for <code class="text-sky-500">message_thread_id</code> (Topics)</span>
                            </li>
                            <li class="flex items-center gap-4">
                                <Settings2 class="w-4 h-4 text-sky-500" />
                                <span class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">HTML Parse Mode enabled by default</span>
                            </li>
                        </ul>

                        <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 group-hover:border-sky-500/30 transition-colors">
                            <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/tg/send</code>
                        </div>
                    </div>

                    <div class="lg:w-[440px]">
                        <div class="bg-black rounded-[2.5rem] p-8 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-sky-500/10 group-hover:border-sky-500/30">
                            <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-4">
                                <span class="text-[10px] font-black text-sky-500 tracking-widest uppercase italic font-mono px-3 py-1 bg-sky-500/5 rounded-lg border border-sky-500/10">Payload Spec</span>
                                <button @click="copyToClipboard(payloadSpec)" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl transition-all border border-transparent hover:border-sky-500/30">
                                    <component :is="copied ? Check : Copy" class="w-4 h-4" :class="copied ? 'text-emerald-500' : 'text-slate-400'" />
                                </button>
                            </div>
                            <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto whitespace-pre-wrap select-all italic">{
  "to": "-100123456789",
  "message": "<b>Alert:</b> Infrastructure anomaly detected.",
  "thread_id": 42
}</pre>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Group Discovery -->
            <div class="p-10 rounded-[3rem] bg-sky-600 text-white shadow-xl relative overflow-hidden group">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <Users class="w-8 h-8 opacity-50 group-hover:opacity-100 transition-opacity" />
                            <h4 class="text-2xl font-black italic tracking-tight uppercase">Group Discovery</h4>
                        </div>
                        <p class="text-xs font-medium text-sky-100 leading-relaxed italic opacity-95">
                            Our node protocol automatically captures meta-data of groups where your bot is present. 
                            Use <code class="text-white font-bold">GET /tg/groups</code> to retrieve IDs, names, and detected topic threads.
                        </p>
                    </div>
                    <div class="bg-black/20 backdrop-blur-md rounded-2xl p-6 border border-white/10">
                        <pre class="text-[10px] text-sky-200 font-mono italic leading-relaxed">
{
  "success": true,
  "total": 12,
  "groups": [
    { "chat_id": -1004, "name": "Ops Hub", "is_topic": true }
  ]
}</pre>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

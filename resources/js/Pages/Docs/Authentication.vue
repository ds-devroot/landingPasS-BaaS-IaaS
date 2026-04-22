<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Lock, Key, Copy, Check, Shield, Globe, Zap, Fingerprint, MessageSquare } from 'lucide-vue-next';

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

const curlCommand = `curl -X GET "https://hubasic.com/api/v1/{workspace}/{project}/sql/tables" \\
  -H "X-API-KEY: your_project_api_key_here" \\
  -H "Content-Type: application/json"`;

const identityFlow = [
    { name: '1. Request OTP', icon: MessageSquare, description: 'Send a code to the user via WhatsApp Gateway.' },
    { name: '2. Verification', icon: Shield, description: 'Verify the OTP code and receive a temporary identity token.' },
    { name: '3. Access Protocol', icon: Lock, description: 'Use the Bearer token for all subsequent Identity-locked requests.' },
];
</script>

<template>
    <Head title="Authentication - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-indigo-400">
                    <Lock class="w-5 h-5 transition-transform group-hover:rotate-12" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Security Protocol</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-8">Authentication</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Hubasic uses a header-based authentication system for Infrastructure Nodes and a Bearer Token system for Identity Protocols.
                </p>
            </div>

            <!-- Header Instruction -->
            <div class="bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-slate-800 p-10 rounded-[2.5rem] space-y-10 shadow-sm group">
                <div class="flex items-center justify-between">
                    <div class="space-y-1">
                        <h4 class="text-xl font-bold text-slate-900 dark:text-white italic tracking-tight">Infrastructure Header</h4>
                        <p class="text-xs text-slate-500 font-medium italic">Standard authorization for all Project and Workspace API nodes.</p>
                    </div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest uppercase">
                        <Zap class="w-3.5 h-3.5 fill-current" /> API v1.0
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-[300px] p-6 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-3">
                            <span class="text-[10px] font-black text-slate-400 tracking-widest uppercase">Required Header</span>
                            <div class="flex items-center justify-between">
                                <code class="text-sm font-bold text-indigo-500">X-API-KEY</code>
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-[9px] font-bold text-slate-500 italic uppercase">Mandatory</span>
                            </div>
                        </div>
                        <div class="flex-1 min-w-[300px] p-6 rounded-2xl bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 space-y-3">
                            <span class="text-[10px] font-black text-slate-400 tracking-widest uppercase">Endpoint Base</span>
                            <div class="flex items-center justify-between">
                                <code class="text-sm font-bold text-indigo-500">/api/v1/{ws}/{project}</code>
                            </div>
                        </div>
                    </div>

                    <div class="relative group">
                        <div class="absolute -inset-1 bg-indigo-500/10 rounded-[2rem] blur opacity-0 group-hover:opacity-100 transition duration-500"></div>
                        <div class="relative bg-black p-8 rounded-[2rem] border border-slate-800 shadow-2xl">
                            <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-4">
                                <div class="flex gap-2">
                                    <div class="w-2 h-2 rounded-full bg-rose-500/50"></div>
                                    <div class="w-2 h-2 rounded-full bg-amber-500/50"></div>
                                    <div class="w-2 h-2 rounded-full bg-emerald-500/50"></div>
                                </div>
                                <button @click="copyToClipboard(curlCommand)" class="p-2.5 bg-white/5 hover:bg-white/10 rounded-xl transition-all active:scale-90 group-hover:border-indigo-500/30 border border-transparent">
                                    <component :is="copied ? Check : Copy" class="w-4 h-4" :class="copied ? 'text-emerald-500' : 'text-slate-400'" />
                                </button>
                            </div>
                            <pre class="font-mono text-[13px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto select-all">
<span class="text-slate-500 italic"># Authorizing a request to any project node</span>
curl -X GET "https://hubasic.com/api/v1/workspace-slug/project-slug/sql/tables" \
  -H "X-API-KEY: <span class="text-white italic">your_project_api_key_here</span>" \
  -H "Content-Type: application/json"</pre>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Identity Protocol Detail -->
            <div class="space-y-8">
                <div class="flex items-center gap-3">
                    <Fingerprint class="w-6 h-6 text-indigo-500" />
                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight">Identity Protocol</h3>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div v-for="step in identityFlow" :key="step.name" class="p-8 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-4 hover:border-indigo-500/30 transition-all group">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                            <component :is="step.icon" class="w-6 h-6" />
                        </div>
                        <h5 class="text-base font-black text-slate-900 dark:text-white tracking-tight italic">{{ step.name }}</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">{{ step.description }}</p>
                    </div>
                </div>
            </div>

            <!-- Security Guidelines -->
            <div class="p-10 rounded-[2.5rem] bg-indigo-600 text-white shadow-xl relative overflow-hidden group">
                <div class="relative z-10 space-y-6">
                    <div class="flex items-center gap-4">
                        <Shield class="w-8 h-8 opacity-30 group-hover:opacity-100 transition-opacity" />
                        <h4 class="text-2xl font-black italic tracking-tight">Security Hardening</h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                             <p class="text-xs font-black uppercase tracking-widest text-indigo-200 italic">Key Rotation</p>
                             <p class="text-xs font-medium text-indigo-100 leading-relaxed italic opacity-80">Rotate your keys immediately if they are exposed. All previous sessions using the old key will be invalidated within 15ms.</p>
                        </div>
                        <div class="space-y-2">
                             <p class="text-xs font-black uppercase tracking-widest text-indigo-200 italic">Environment Vault</p>
                             <p class="text-xs font-medium text-indigo-100 leading-relaxed italic opacity-80">Store keys using our built-in ENV Vault node to ensure encryption at rest and secure injection during runtime.</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -top-12 -right-12 w-64 h-64 bg-white/5 blur-3xl rounded-full"></div>
            </div>
        </div>
    </DocsLayout>
</template>

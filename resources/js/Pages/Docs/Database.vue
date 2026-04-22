<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { Database, Server, Terminal, Shield, Cpu, Code2 } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="Virtual SQL Engine - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-indigo-400">
                    <Database class="w-5 h-5 group-hover:rotate-12 transition-transform" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Data Protocol</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-8">Virtual SQL Engine</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    High-performance JSON-centric architecture that virtualizes relational data into high-integrity API nodes.
                </p>
            </div>

            <!-- Core Logic Info -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-8 rounded-[2.5rem] bg-indigo-500/5 border border-indigo-500/10 space-y-4">
                    <Cpu class="w-6 h-6 text-indigo-500" />
                    <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white">Compute Node</h4>
                    <p class="text-[10px] text-slate-500 font-medium italic leading-relaxed">Dedicated query execution environment for every project.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] bg-emerald-500/5 border border-emerald-500/10 space-y-4">
                    <Code2 class="w-6 h-6 text-emerald-500" />
                    <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white">Structured JSON</h4>
                    <p class="text-[10px] text-slate-500 font-medium italic leading-relaxed">Schema-on-read flexibility with optional relational enforcement.</p>
                </div>
                <div class="p-8 rounded-[2.5rem] bg-amber-500/5 border border-amber-500/10 space-y-4">
                    <Shield class="w-6 h-6 text-amber-500" />
                    <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white">Logic Isolation</h4>
                    <p class="text-[10px] text-slate-500 font-medium italic leading-relaxed">Physical data partitioning across federated infrastructure nodes.</p>
                </div>
            </div>

            <!-- Endpoints -->
            <div class="space-y-12">
                <!-- LIST TABLES -->
                <div class="space-y-8 group">
                    <div class="flex flex-col lg:flex-row gap-10">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest rounded-lg italic">GET</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight">List Virtual Tables</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">Retrieve a manifest of all available virtualized tables within your project node.</p>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 flex items-center gap-4 group-hover:border-indigo-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/sql/tables</code>
                            </div>
                        </div>
                        <div class="lg:w-[420px]">
                            <div class="bg-black rounded-[2rem] p-8 border border-slate-800 shadow-2xl relative">
                                <span class="text-[10px] font-black text-indigo-500 tracking-widest uppercase italic font-mono mb-4 block">Engine Response</span>
                                <pre class="text-[12px] text-indigo-300 font-mono italic leading-relaxed">
{
  "project": "MyProject",
  "status": "success",
  "tables": ["users", "logs", "orders"]
}</pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FETCH DATA -->
                <div class="space-y-8 group">
                    <div class="flex flex-col lg:flex-row gap-10">
                        <div class="flex-1 space-y-6">
                            <div class="space-y-4">
                                <div class="flex items-center gap-4">
                                    <span class="px-3 py-1 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest rounded-lg italic">GET</span>
                                    <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight">Fetch Table Data</h3>
                                </div>
                                <p class="text-sm text-slate-500 font-medium italic leading-relaxed">Query a specific virtual table. Returns the data payload along with its schema if defined.</p>
                            </div>
                            <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 flex items-center gap-4 group-hover:border-indigo-500/30 transition-colors">
                                <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/sql/{tableName}</code>
                            </div>
                        </div>
                        <div class="lg:w-[420px]">
                            <div class="bg-black rounded-[2rem] p-8 border border-slate-800 shadow-2xl relative">
                                <span class="text-[10px] font-black text-emerald-500 tracking-widest uppercase italic font-mono mb-4 block">Engine Response</span>
                                <pre class="text-[12px] text-emerald-400/80 font-mono italic leading-relaxed whitespace-pre-wrap">
{
  "project": "MyProject",
  "table": "users",
  "is_structured": true,
  "data": [
    {"id": 1, "name": "John Doe"},
    {"id": 2, "name": "Jane Smith"}
  ]
}</pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

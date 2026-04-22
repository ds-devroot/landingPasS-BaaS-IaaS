<script setup>
import { Head } from '@inertiajs/vue3';
import DocsLayout from '../../Layouts/DocsLayout.vue';
import { HardDrive, Upload, Image, Shield, Globe, Zap, FolderSearch } from 'lucide-vue-next';

const props = defineProps({
    currentSegment: String,
    baseUrl: String
});
</script>

<template>
    <Head title="S3 Storage Node - Hubasic Documentation" />

    <DocsLayout :currentSegment="currentSegment">
        <div class="space-y-16">
            <!-- Header -->
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-indigo-400">
                    <HardDrive class="w-5 h-5 group-hover:scale-110 transition-transform" />
                    <span class="text-[10px] font-black tracking-[0.2em] font-mono italic uppercase">Object Store</span>
                </div>
                <h1 class="text-4xl font-black text-slate-900 dark:text-white italic tracking-tighter leading-none underline decoration-indigo-500/20 underline-offset-8 uppercase">S3 Storage Node</h1>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed font-medium italic max-w-3xl">
                    Scalable, S3-compatible infrastructure for managing binary assets with native CDN optimization and encrypted private vaults.
                </p>
            </div>

            <!-- Protocol Support -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="p-10 rounded-[2.5rem] bg-indigo-500/5 border border-indigo-500/10 space-y-6 group transition-all hover:bg-white dark:hover:bg-white/10 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center gap-3">
                            <Globe class="w-6 h-6 text-indigo-500" />
                            <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white leading-none">Public Bucket</h4>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium italic leading-relaxed">Assets stored here are served via global CDN edge nodes for maximum performance. Ideal for UI images and public downloads.</p>
                        <div class="p-4 bg-slate-100 dark:bg-slate-900/50 rounded-xl border border-slate-200 dark:border-slate-800">
                             <code class="text-[10px] font-bold text-indigo-400 italic">https://cdn.hubasic.com/{project}/public/*</code>
                        </div>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] bg-slate-500/5 border border-slate-500/10 space-y-6 group transition-all hover:bg-white dark:hover:bg-white/10 shadow-sm relative overflow-hidden">
                    <div class="relative z-10 space-y-4">
                        <div class="flex items-center gap-3">
                            <Shield class="w-6 h-6 text-slate-500" />
                            <h4 class="text-xs font-black uppercase italic tracking-widest text-slate-900 dark:text-white leading-none">Private Vault</h4>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium italic leading-relaxed">Encrypted at rest. Access is restricted and requires temporary signed URLs or internal Infrastructure Node authentication.</p>
                         <div class="p-4 bg-slate-100 dark:bg-slate-900/50 rounded-xl border border-slate-200 dark:border-slate-800">
                             <code class="text-[10px] font-bold text-slate-400 italic">Auth: X-API-KEY required</code>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Spec -->
            <div class="space-y-10 group">
                <div class="flex flex-col lg:flex-row gap-12 items-start">
                    <div class="flex-1 space-y-8">
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <span class="px-3 py-1 bg-indigo-500/10 border border-indigo-500/20 text-indigo-600 dark:text-indigo-400 text-[10px] font-black tracking-widest rounded-lg italic uppercase leading-none">POST</span>
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white italic tracking-tight uppercase leading-none">Ingest Asset</h3>
                            </div>
                            <p class="text-sm text-slate-500 font-medium italic leading-relaxed">
                                standard multipart/form-data upload for binary transmission to your project's storage node.
                            </p>
                        </div>
                        
                        <div class="p-5 rounded-2xl bg-slate-100 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-800 group-hover:border-indigo-500/30 transition-colors">
                            <code class="text-xs font-bold text-slate-600 dark:text-slate-400 italic">/api/v1/{ws}/{project}/storage/upload</code>
                        </div>

                        <div class="space-y-4">
                            <h5 class="text-xs font-black text-slate-900 dark:text-white italic tracking-widest uppercase">Params</h5>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between p-4 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl">
                                    <span class="text-[11px] font-bold text-indigo-500">file</span>
                                    <span class="text-[10px] text-slate-400 italic">Binary (Required)</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl">
                                    <span class="text-[11px] font-bold text-indigo-500">path</span>
                                    <span class="text-[10px] text-slate-400 italic">String (Default: /)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:w-[440px]">
                        <div class="bg-black rounded-[2.5rem] p-10 border border-slate-800 shadow-2xl relative transition-all duration-500 hover:shadow-indigo-500/10 group-hover:border-indigo-500/30">
                            <span class="text-[10px] font-black text-indigo-500 tracking-widest uppercase italic font-mono mb-4 block underline decoration-indigo-500/20 underline-offset-4">Success Payload</span>
                            <pre class="font-mono text-[12px] leading-relaxed text-indigo-300 no-scrollbar overflow-x-auto select-all italic whitespace-pre-wrap">{
  "status": "success",
  "url": "https://cdn.hubasic.com/hub-xxx/public/img.png",
  "size": "1.2MB",
  "mimetype": "image/png",
  "hash": "sha256_xxxx"
}</pre>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8">
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-indigo-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                        <Image class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Image Matrix</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Apply on-the-fly transformations using URL parameters. Resize, crop, and re-encode to WebP automatically at the edge.</p>
                    </div>
                </div>
                <div class="p-10 rounded-[2.5rem] border border-slate-200 dark:border-slate-800/50 bg-white dark:bg-[#050b1a]/30 shadow-sm space-y-6 group hover:border-indigo-500/30 transition-all">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform">
                        <FolderSearch class="w-6 h-6" />
                    </div>
                    <div class="space-y-2">
                        <h5 class="text-sm font-black text-slate-900 dark:text-white tracking-tight italic uppercase leading-none">Node Sync</h5>
                        <p class="text-[11px] text-slate-500 leading-relaxed font-medium italic">Integrated with our Database Engine to store large binary blobs as reference URLs, maintaining lean JSON states.</p>
                    </div>
                </div>
            </div>
        </div>
    </DocsLayout>
</template>

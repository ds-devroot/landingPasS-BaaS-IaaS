<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Rocket, Zap, Bug, Sparkles } from 'lucide-vue-next';

const releases = [
    {
        version: "v2.0.4",
        date: "April 09, 2026",
        title: "Billing & Transactions Module",
        changes: [
            { type: 'feature', bg: 'bg-indigo-500/10', text: 'text-indigo-400', icon: Sparkles, label: 'Feature', description: 'Complete Billing System with Pro & Premium tiers.' },
            { type: 'feature', bg: 'bg-indigo-500/10', text: 'text-indigo-400', icon: Sparkles, label: 'Feature', description: 'New Transaction History page with High-End SaaS design.' },
            { type: 'improvement', bg: 'bg-emerald-500/10', text: 'text-emerald-400', icon: Zap, label: 'Improvement', description: 'Enhanced Landing Page with premium animations and ambience.' },
            { type: 'fix', bg: 'bg-rose-500/10', text: 'text-rose-400', icon: Bug, label: 'Fix', description: 'Resolved blank page issue caused by missing dependencies.' },
        ]
    },
    {
        version: "v2.0.0",
        date: "April 01, 2026",
        title: "Engine Overhaul",
        changes: [
            { type: 'feature', bg: 'bg-indigo-500/10', text: 'text-indigo-400', icon: Rocket, label: 'Major', description: 'Re-engineered the core communication engine for faster gateway responses.' },
            { type: 'feature', bg: 'bg-indigo-500/10', text: 'text-indigo-400', icon: Sparkles, label: 'Feature', description: 'Introduced Workspace-first architecture.' },
        ]
    }
];
</script>

<template>
    <Head title="Changelog - Hubasic" />

    <PublicLayout>
        <div class="max-w-4xl mx-auto">
            <header class="mb-20 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-[10px] font-black uppercase tracking-widest">
                    <Zap class="w-3 h-3" /> Latest Updates
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-white italic tracking-tighter uppercase leading-none">
                    System <span class="text-indigo-500">Changelog.</span>
                </h1>
                <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-xs">Tracking our path to perfection</p>
            </header>

            <div class="space-y-24">
                <div v-for="release in releases" :key="release.version" class="relative pl-12 border-l border-slate-800">
                    <!-- Dot -->
                    <div class="absolute -left-1.5 top-2 w-3 h-3 rounded-full bg-indigo-600 shadow-[0_0_15px_rgba(79,70,229,0.5)]"></div>

                    <div class="space-y-6">
                        <div class="flex flex-col md:flex-row md:items-center gap-4 justify-between">
                            <div>
                                <h2 class="text-3xl font-black text-white italic leading-none">{{ release.version }} — {{ release.title }}</h2>
                                <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-2">{{ release.date }}</p>
                            </div>
                        </div>

                        <div class="grid gap-4">
                            <div 
                                v-for="(change, idx) in release.changes" 
                                :key="idx"
                                class="p-6 rounded-3xl bg-slate-900/30 border border-slate-800/50 flex gap-6 items-start hover:bg-slate-900/50 transition-all"
                            >
                                <div :class="[change.bg, change.text]" class="shrink-0 w-10 h-10 rounded-xl flex items-center justify-center">
                                    <component :is="change.icon" class="w-5 h-5" />
                                </div>
                                <div class="space-y-1">
                                    <span :class="change.text" class="text-[9px] font-black uppercase tracking-widest">{{ change.label }}</span>
                                    <p class="text-slate-200 text-sm font-medium leading-relaxed">{{ change.description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PublicLayout>
</template>

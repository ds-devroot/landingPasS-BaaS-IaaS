<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Landmark, ShieldAlert, Scale } from 'lucide-vue-next';
</script>

<template>
    <Head title="Legal Notice - Hubasic" />

    <PublicLayout>
        <div class="max-w-4xl mx-auto">
            <header class="mb-16 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-500/10 border border-slate-500/20 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                    <Landmark class="w-3 h-3" /> Compliance
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-white italic tracking-tighter uppercase">
                    Legal <span class="text-indigo-500">Notice.</span>
                </h1>
                <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-xs">Information in accordance with legal requirements</p>
            </header>

            <div class="space-y-12 text-slate-400 leading-relaxed font-medium">
                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic flex items-center gap-3">
                        <Scale class="w-6 h-6 text-indigo-500" /> Company Information
                    </h2>
                    <div class="p-8 rounded-[2rem] bg-slate-900/50 border border-slate-800 space-y-4">
                        <p><strong class="text-white">Company Name:</strong> Hubasic Infrastructure Inc.</p>
                        <p><strong class="text-white">Registered Office:</strong> Gravity Tower, Suite 404, Tech District, SV</p>
                        <p><strong class="text-white">Registration Number:</strong> SG-123456789</p>
                        <p><strong class="text-white">Email:</strong> legal@hubasic.com</p>
                    </div>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic flex items-center gap-3">
                        <ShieldAlert class="w-6 h-6 text-indigo-500" /> Dispute Resolution
                    </h2>
                    <p>
                        The European Commission provides a platform for online dispute resolution (OS), which you can find at <a href="https://ec.europa.eu/consumers/odr" class="text-indigo-500 hover:underline">https://ec.europa.eu/consumers/odr</a>. We are neither obligated nor willing to participate in a dispute settlement procedure before a consumer arbitration board.
                    </p>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic">Liability for Content</h2>
                    <p>
                        As a service provider, we are responsible for our own content on these pages in accordance with general laws. However, we are not obligated to monitor transmitted or stored third-party information or to search for circumstances that indicate illegal activity.
                    </p>
                </section>
            </div>
        </div>
    </PublicLayout>
</template>

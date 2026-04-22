<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
import { FileText, CheckCircle2, AlertCircle } from 'lucide-vue-next';
</script>

<template>
    <Head title="Terms of Use - Hubasic" />

    <PublicLayout>
        <div class="max-w-4xl mx-auto">
            <header class="mb-16 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-black uppercase tracking-widest">
                    <FileText class="w-3 h-3" /> Agreement
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-white italic tracking-tighter uppercase">
                    Terms of <span class="text-indigo-500">Use.</span>
                </h1>
                <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-xs">Effective Date: April 09, 2026</p>
            </header>

            <div class="space-y-12 text-slate-400 leading-relaxed font-medium">
                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic">01. Acceptance of Terms</h2>
                    <p>
                        By accessing or using the Hubasic infrastructure, you agree to be bound by these Terms of Use and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited from using or accessing this site.
                    </p>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic">02. Subscription & Billing</h2>
                    <p>
                        We offer several plans (Free, Pro, Premium). By subscribing to a paid plan, you agree to the pricing and billing cycles specified. We reserve the right to modify pricing with prior notice.
                    </p>
                    <div class="p-8 rounded-[2rem] bg-indigo-600/5 border border-indigo-500/20 space-y-4">
                        <div class="flex gap-4">
                            <CheckCircle2 class="w-5 h-5 text-indigo-500 shrink-0 mt-1" />
                            <p class="text-sm">Payments are processed securely via our gateway partners.</p>
                        </div>
                        <div class="flex gap-4">
                            <CheckCircle2 class="w-5 h-5 text-indigo-500 shrink-0 mt-1" />
                            <p class="text-sm">Subscriptions can be cancelled at any time through your dashboard.</p>
                        </div>
                    </div>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic">03. Usage Limits & Responsibility</h2>
                    <p>
                        Users must adhere to the limits (Workspaces, Projects) associated with their plan. Excessive or abusive use of the Hubasic infrastructure may result in temporary or permanent suspension of services.
                    </p>
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-500/5 border border-amber-500/10 text-amber-500/70 text-xs italic">
                        <AlertCircle class="w-4 h-4 shrink-0" />
                        <span>You are solely responsible for the content and traffic transmitted through your gateways and projects.</span>
                    </div>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic">04. Limitation of Liability</h2>
                    <p>
                        Hubasic shall not be held liable for any damages arising out of the use or inability to use the materials on Hubasic's website, even if Hubasic or a Hubasic authorized representative has been notified orally or in writing of the possibility of such damage.
                    </p>
                </section>
            </div>
        </div>
    </PublicLayout>
</template>

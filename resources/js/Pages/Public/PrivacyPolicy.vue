<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ShieldCheck, Lock, Eye, FileText } from 'lucide-vue-next';
</script>

<template>
    <Head title="Privacy Policy - Hubasic" />

    <PublicLayout>
        <div class="max-w-4xl mx-auto">
            <header class="mb-16 space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-[10px] font-black uppercase tracking-widest">
                    <ShieldCheck class="w-3 h-3" /> Data Protection
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-white italic tracking-tighter uppercase">
                    Privacy <span class="text-indigo-500">Policy.</span>
                </h1>
                <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-xs">Last Updated: April 09, 2026</p>
            </header>

            <div class="space-y-12 text-slate-400 leading-relaxed font-medium">
                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic flex items-center gap-3">
                        <span class="text-indigo-500">01.</span> Information Collection
                    </h2>
                    <p>
                        At Hubasic, we value your privacy. We collect information that you provide directly to us, such as when you create an account, subscribe to a service, or communicate with us. This include your name, email address, and payment information.
                    </p>
                    <div class="p-6 rounded-3xl bg-slate-900/50 border border-slate-800">
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3 italic">
                                <Lock class="w-5 h-5 text-indigo-500 shrink-0 mt-0.5" />
                                <span>We use industry-standard encryption to protect your personal data during transmission and storage.</span>
                            </li>
                        </ul>
                    </div>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic flex items-center gap-3">
                        <span class="text-indigo-500">02.</span> How We Use Your Data
                    </h2>
                    <p>
                        The data we collect is used to provide, maintain, and improve our services, including processing transactions, sending technical notices, and responding to your comments or questions.
                    </p>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic flex items-center gap-3">
                        <span class="text-indigo-500">03.</span> Cookies and Tracking
                    </h2>
                    <p>
                        We use cookies and similar tracking technologies to track the activity on our Service and hold certain information. Cookies are files with a small amount of data which may include an anonymous unique identifier.
                    </p>
                </section>

                <section class="space-y-6">
                    <h2 class="text-2xl font-bold text-white italic flex items-center gap-3">
                        <span class="text-indigo-500">04.</span> Your Rights
                    </h2>
                    <p>
                        You have the right to access, update, or delete the personal information we have on you. Whenever made possible, you can access, update or request deletion of your personal information directly within your account settings section.
                    </p>
                </section>
            </div>

            <div class="mt-20 p-10 rounded-[3rem] bg-indigo-600/5 border border-indigo-500/20 text-center space-y-6">
                <h3 class="text-xl font-bold text-white italic">Questions about our Privacy?</h3>
                <p class="text-slate-500 text-sm max-w-lg mx-auto">Our security team is ready to answer any concerns regarding your data safety and sovereignty.</p>
                <a href="mailto:privacy@hubasic.com" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-4 rounded-2xl transition-all shadow-lg shadow-indigo-600/20">
                    Contact Security Team
                </a>
            </div>
        </div>
    </PublicLayout>
</template>

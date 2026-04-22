<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { format } from 'date-fns';
import { 
    History, 
    ArrowUpRight, 
    Calendar, 
    CreditCard, 
    ExternalLink, 
    CheckCircle2, 
    AlertCircle, 
    Clock 
} from 'lucide-vue-next';

const props = defineProps({
    transactions: {
        type: Array,
    },
});

const formatDate = (date) => {
    return date ? format(new Date(date), 'MMM dd, yyyy HH:mm') : '-';
};

const formatCurrencyIDR = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(amount);
};
</script>

<template>
    <Head title="Transaction History" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-400">
                    <History class="w-6 h-6" />
                </div>
                <div>
                    <h2 class="text-2xl font-black tracking-tight text-white uppercase italic">
                        Transactions <span class="text-indigo-500">History</span>
                    </h2>
                    <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">
                        Monitor your subscription billing and payments
                    </p>
                </div>
            </div>
        </template>

        <div class="space-y-8">
            <!-- SUMMARY CARDS (Optional, for premium feel) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-800/50 p-6 rounded-3xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500/5 blur-3xl -mr-12 -mt-12 rounded-full"></div>
                    <div class="relative z-10 flex flex-col gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <CreditCard class="w-5 h-5" />
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500">Total Transactions</p>
                            <h3 class="text-3xl font-black text-white mt-1 italic">{{ transactions.length }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TRANSACTIONS TABLE -->
            <div class="bg-slate-900/50 backdrop-blur-xl border border-slate-800/50 rounded-[40px] overflow-hidden shadow-2xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-800/50">
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Date & Time</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Plan Description</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Amount</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Status</th>
                                <th class="px-8 py-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Reference ID</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/30">
                            <tr 
                                v-for="txn in transactions" 
                                :key="txn.id"
                                class="hover:bg-slate-800/20 transition-colors group"
                            >
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-500 group-hover:text-white transition-colors">
                                            <Calendar class="w-4 h-4" />
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-slate-200">{{ format(new Date(txn.created_at), 'MMM dd, yyyy') }}</span>
                                            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">{{ format(new Date(txn.created_at), 'HH:mm') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-black text-white italic underline decoration-indigo-500/30 decoration-2 underline-offset-4">
                                            {{ txn.plan?.name || 'N/A' }}
                                        </span>
                                        <span class="text-[10px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-full font-bold uppercase tracking-widest px-2">
                                            {{ txn.plan?.interval || 'one-time' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="text-sm font-black text-indigo-400 italic">
                                        {{ formatCurrencyIDR(txn.amount) }}
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div 
                                        v-if="txn.payment_status === 'completed'"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-[10px] font-black uppercase tracking-widest"
                                    >
                                        <CheckCircle2 class="w-3 h-3" /> Completed
                                    </div>
                                    <div 
                                        v-else-if="txn.payment_status === 'pending'"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-black uppercase tracking-widest px-2"
                                    >
                                        <Clock class="w-3 h-3" /> Pending
                                    </div>
                                    <div 
                                        v-else
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/20 text-rose-400 text-[10px] font-black uppercase tracking-widest"
                                    >
                                        <AlertCircle class="w-3 h-3" /> {{ txn.payment_status }}
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2 group/ref">
                                        <span class="text-[10px] font-mono text-slate-500 group-hover/ref:text-slate-300 transition-colors">
                                            {{ txn.transaction_reference }}
                                        </span>
                                        <ArrowUpRight class="w-3 h-3 text-slate-700 group-hover/ref:text-indigo-500 transition-all opacity-0 group-hover/ref:opacity-100" />
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="transactions.length === 0">
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center gap-4 opacity-30">
                                        <History class="w-12 h-12" />
                                        <p class="text-sm font-black uppercase tracking-widest">No transactions found</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

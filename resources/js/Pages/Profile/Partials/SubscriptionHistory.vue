<script setup>
import { Link } from '@inertiajs/vue3';
import { format } from 'date-fns';

const props = defineProps({
    activeSubscription: {
        type: Object,
    },
    transactions: {
        type: Array,
    },
});

const formatDate = (date) => {
    return date ? format(new Date(date), 'MMM dd, yyyy') : '-';
};

const formatCurrency = (amount, currency = 'USD') => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency,
    }).format(amount);
};
</script>

<template>
    <section class="space-y-6">
        <header>
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                Subscription & Billing
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Manage your subscription plans and view your billing history.
            </p>
        </header>

        <!-- Active Subscription Card -->
        <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-700 sm:rounded-lg border border-indigo-100 dark:border-indigo-900">
            <div class="p-6">
                <div v-if="activeSubscription" class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-indigo-600 dark:text-indigo-400">
                            {{ activeSubscription.plan.name }} Plan
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-300">
                            Status: 
                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300">
                                {{ activeSubscription.status }}
                            </span>
                        </p>
                        <p class="mt-2 text-xs text-gray-400 dark:text-gray-500">
                            Renews on: {{ formatDate(activeSubscription.ends_at) }}
                        </p>
                    </div>
                    <div class="text-right">
                        <Link
                            :href="route('billing.index')"
                            class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-indigo-700 focus:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-indigo-900 dark:focus:ring-offset-gray-800"
                        >
                            Change Plan
                        </Link>
                    </div>
                </div>
                <div v-else class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">No active subscription</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Subscribe to a plan to unlock premium features.</p>
                    </div>
                    <div>
                        <Link
                            :href="route('billing.index')"
                            class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-indigo-700"
                        >
                            View Plans
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction History Table -->
        <div class="mt-6">
            <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Transaction History</h4>
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-gray-100 sm:pl-6">Date</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Plan</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Amount</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">Status</th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                <span class="sr-only">Reference</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                        <tr v-for="txn in transactions" :key="txn.id">
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-500 dark:text-gray-400 sm:pl-6">
                                {{ formatDate(txn.created_at) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ txn.plan?.name || 'N/A' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 dark:text-gray-100 font-medium">
                                {{ formatCurrency(txn.amount, txn.currency) }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <span 
                                    :class="{
                                        'text-green-600 dark:text-green-400': txn.payment_status === 'completed',
                                        'text-yellow-600 dark:text-yellow-400': txn.payment_status === 'pending',
                                        'text-red-600 dark:text-red-400': txn.payment_status === 'failed',
                                    }"
                                    class="capitalize"
                                >
                                    {{ txn.payment_status }}
                                </span>
                            </td>
                            <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                <span class="text-xs text-gray-400 dark:text-gray-600 font-mono">{{ txn.transaction_reference }}</span>
                            </td>
                        </tr>
                        <tr v-if="transactions.length === 0">
                            <td colspan="5" class="py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                                No transactions found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</template>

<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    whatsapp: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" value="Name" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="Email Address" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="name@example.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="whatsapp" value="WhatsApp Number" />

                <TextInput
                    id="whatsapp"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.whatsapp"
                    required
                    placeholder="+62812345678"
                />

                <InputError class="mt-2" :message="form.errors.whatsapp" />
            </div>

            <div class="mt-4 grid grid-cols-2 gap-4">
                <div>
                    <InputLabel for="password" value="Password" />

                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                    />

                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <div>
                    <InputLabel
                        for="password_confirmation"
                        value="Confirm"
                    />

                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                    />

                    <InputError
                        class="mt-2"
                        :message="form.errors.password_confirmation"
                    />
                </div>
            </div>

            <div class="mt-4">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        id="terms" 
                        v-model="form.terms"
                        required
                        class="rounded-lg border-slate-700 bg-slate-900/50 text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer"
                    />
                    <span class="text-xs text-slate-400 font-bold group-hover:text-slate-300 transition-colors">
                        Saya memahami dan menyetujui <Link :href="route('terms')" class="text-indigo-400 hover:text-indigo-300 underline">Syarat & Ketentuan</Link> yang berlaku.
                    </span>
                </label>
                <InputError class="mt-2" :message="form.errors.terms" />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <Link
                    :href="route('login')"
                    class="text-sm font-bold text-indigo-600 hover:text-indigo-500 transition-colors"
                >
                    &larr; Back to Login
                </Link>

                <PrimaryButton
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Create Account
                </PrimaryButton>
            </div>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-700"></div>
                    </div>
                    <div class="relative flex justify-center text-xs uppercase">
                        <span class="bg-[#161b22] px-2 text-slate-500">Or join with</span>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3">
                    <a
                        :href="route('social.redirect', 'google')"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/50 py-2.5 text-sm font-bold text-white transition-all hover:bg-slate-700"
                    >
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="h-5 w-5" alt="Google" />
                        Google
                    </a>
                    <a
                        :href="route('social.redirect', 'github')"
                        class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-800/50 py-2.5 text-sm font-bold text-white transition-all hover:bg-slate-700"
                    >
                        <img src="https://www.svgrepo.com/show/512317/github-142.svg" class="h-5 w-5 invert" alt="GitHub" />
                        GitHub
                    </a>
                </div>
            </div>
        </form>
    </GuestLayout>
</template>

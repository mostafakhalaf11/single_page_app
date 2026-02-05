<script setup>
import { useForm } from '@inertiajs/vue3';
import TextInput from '../Components/TextInput.vue';

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null,
    avatar: null,
    preview: null,
});
const change = (e) => {
    form.avatar = e.target.files[0];
    form.preview = URL.createObjectURL(e.target.files[0]);
};
const submitForm = () => {
    // Handle form submission logic here
    form.post(route('register'), {
        onError: () => {
            form.reset(
                'password',
                'password_confirmation'
            );
        }
    });
};
</script>

<!-- Home template -->
<template>

    <Head title="- Register" />
    <div class="w-2/4 mx-auto">
        <h1 class="title">Register new account</h1>
        <form @submit.prevent="submitForm">
            <!-- Upload Avatar -->
            <div class="grid place-items-center">
                <div class="relative w-28 h-28 rounded-full overflow-hidden border border-slate-300">
                    <label for="avatar" class="absolute inset-0 grid content-end cursor-pointer">
                        <span class="bg-white/70 pb-2 text-center">Avatar</span>
                    </label>
                    <input type="file" @input="change" id="avatar" hidden />

                    <img class="object-cover w-28 h-28" :src="form.preview ?? '/storage/avatars/avatar.png'" />
                </div>

                <p class="error mt-2">{{ form.errors.avatar }}</p>
            </div>
            <!-- End Upload Avatar -->
            <TextInput name="name" v-model="form.name" :errorMessages="form.errors.name" />
            <TextInput name="email" type="email" v-model="form.email" :errorMessages="form.errors.email" />
            <TextInput name="password" type="password" v-model="form.password" :errorMessages="form.errors.password" />
            <TextInput name="password_confirmation" type="password" v-model="form.password_confirmation" />
            <div>
                <button class="primary-btn mb-2" :disabled="form.processing">Register</button>
                <p class="text-xs text-slate-600 text-center">Already registered? <a :href="route('login')"
                        class="text-link">Log
                        in</a></p>
            </div>
        </form>
    </div>
</template>

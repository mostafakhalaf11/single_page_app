<script setup>
import { useForm } from '@inertiajs/vue3';
import TextInput from '../Components/TextInput.vue';

const form = useForm({
    email: null,
    password: null,
    remember: null,
});
const submitForm = () => {
    // Handle form submission logic here
    form.post(route('login'), {
        onError: () => {
            form.reset(
                'password',
                'remember'
            );
        }
    });
};
</script>

<!-- Home template -->
<template>

    <Head title="- Login" />
    <div class="w-2/4 mx-auto">
        <h1 class="title">Login to your account</h1>
        <form @submit.prevent="submitForm">
            <TextInput name="Email" type="email" v-model="form.email" :errorMessages="form.errors.email" />
            <TextInput name="Password" type="password" v-model="form.password" :errorMessages="form.errors.password" />
            <div class="flex items-center gap-2 mb-3">
                <input type="checkbox" id="remember" v-model="form.remember" class="accent-blue-500" />
                <label for="remember">Remember me</label>
            </div>
            <div>
                <button class="primary-btn mb-3" :disabled="form.processing">Login</button>
                <p class="text-xs text-slate-600 text-center">Don't have an account? <a :href="route('register')"
                        class="text-link">Register</a></p>
            </div>
        </form>
    </div>
</template>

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
    form.post(route('users.store'), {
        onError: () => {
            form.reset(
                'password',
                'password_confirmation'
            );
        }
    });
};
</script>

<template>
    <div class="max-w-md mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Create User</h2>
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
            <TextInput v-model="form.name" name="Name" :errorMessages="form.errors.name" required />
            <TextInput v-model="form.email" name="Email" type="email" :errorMessages="form.errors.email" required />
            <TextInput v-model="form.password" name="Password" type="password" :errorMessages="form.errors.password"
                required />
            <TextInput v-model="form.password_confirmation" name="Confirm Password" type="password"
                :errorMessages="form.errors.password_confirmation" required />
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create</button>
        </form>
    </div>
</template>

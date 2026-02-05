<script setup>
import { useForm } from '@inertiajs/vue3';
import TextInput from '../Components/TextInput.vue';

// Accept user as a prop
const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    name: props.user.name ?? '',
    email: props.user.email ?? '',
    avatar: null,
    preview: props.user.avatar
        ? (props.user.avatar.startsWith('http') || props.user.avatar.startsWith('/storage/')
            ? props.user.avatar
            : `/storage/${props.user.avatar}`)
        : null,
});

const change = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.avatar = file;
        form.preview = URL.createObjectURL(file);
    }
};

const submitForm = () => {
    form.transform((data) => ({
        ...data,
        _method: 'PUT',
    })).post(route('users.update', props.user.id), {
        onError: () => {
            form.reset();
        },
        forceFormData: true,
    });
};
</script>

<template>
    <div class="max-w-md mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Edit User</h2>
        <form @submit.prevent="submitForm">
            <!-- Upload Avatar -->
            <div class="grid place-items-center">
                <div class="relative w-28 h-28 rounded-full overflow-hidden border border-slate-300">
                    <label for="avatar" class="absolute inset-0 grid content-end cursor-pointer">
                        <span class="bg-white/70 pb-2 text-center">Avatar</span>
                    </label>
                    <input type="file" @input="change" id="avatar" hidden />
                    <img class="object-cover w-28 h-28" :src="form.preview || '/storage/avatars/avatar.png'" />
                </div>

                <p class="error mt-2">{{ form.errors.avatar }}</p>
            </div>
            <!-- End Upload Avatar -->
            <TextInput v-model="form.name" name="Name" :errorMessages="form.errors.name" required />
            <TextInput v-model="form.email" name="Email" type="email" :errorMessages="form.errors.email" required />
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</template>

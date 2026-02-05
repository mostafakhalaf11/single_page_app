<script setup>
const model = defineModel({
    type: null,
    required: true,
});
defineProps({
    name: String,
    required: true,
    type: {
        type: String,
        default: 'text',
    },
    errorMessages: String,
});
</script>

<!-- TextInput component -->
<template>
    <div class="mb-4">
        <label>{{ name }}</label>
        <input :type="type" v-model="model" :class="{ '! ring-red-500': errorMessages }" />
        <small class="error" v-if="errorMessages">{{ errorMessages }}</small>
    </div>
</template>

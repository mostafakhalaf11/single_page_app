<script setup>
defineProps({
    message: {
        type: String,
        default: null,
    },
});
</script>
<template>

    <Head :title="`- ${$page.component}`" />
    <!-- Flash message -->

    <div v-if="$page.props.flash.message">
        <p class="p-4 bg-green-100 text-sm">{{ $page.props.flash.message }}</p>
    </div>
    <div class="p-6 text-center">
        <h1 class="text-3xl font-bold underline">
            {{ $page.component }}
        </h1>
    </div>
</template>

<script setup>
</script>
<!-- Home template -->
<template>

    <Head :title="`- ${$page.component}`" />
    <div class="p-6 text-center">
        <h1 class="text-3xl font-bold underline">
            {{ $page.component }}
        </h1>
        <p>This is a simple Vue component template.</p>
    </div>
    <Link class="mt-350 block" :href="route('home')" preserve-scroll>Refresh</Link>
</template>

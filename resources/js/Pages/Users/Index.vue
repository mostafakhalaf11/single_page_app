<script setup>
import { IconEdit, IconPlus, IconTrash } from "@tabler/icons-vue";
import PaginationLinks from "../Components/PaginationLinks.vue";
import { ref, watch } from "vue";
import { router } from '@inertiajs/vue3';
import { debounce } from "lodash-es";
const props = defineProps({
    users: {
        type: Object,
        required: true
    },
    can: Object,
    message: {
        type: String,
        default: null,
    },
    searchTerm: {
        type: String,
        default: '',
    },
});

const search = ref(props.searchTerm);
watch(search, debounce((value) => {
    router.get(route('users.index'), { search: value }, { preserveState: true, replace: true });
}, 500));
// Format date
const getDate = (date) =>
    new Date(date).toLocaleDateString("en-us", {
        year: "numeric",
        month: "long",
        day: "numeric",
    });

// Create user
function createUser() {
    router.get(route('users.create'));
}

// Edit user
function editUser(userId) {
    router.get(route('users.edit', userId));
}

// Delete user
function deleteUser(userId) {

    if (confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        // Send delete request via Inertia
        router.delete(route('users.destroy', userId));
    }
}

</script>

<template>

    <Head :title="`- users`" />
    <div v-if="$page.props.flash.message">
        <p class="p-4 bg-green-100 text-sm">{{ $page.props.flash.message }}</p>
    </div>
    <div class="p-6 text-center">
        <h1 class="text-3xl font-bold underline">
            Users
        </h1>
        <div v-if="$page.props.auth.can.users.create" class="flex justify-start mb-4">
            <button @click="createUser()" class="btn btn-sm ms-2 bs-pass-para" title="Create">
                <div class="bg-green-500 text-white p-1 rounded flex items-center justify-center hover:bg-green-700">
                    <IconPlus size="18" class="inline" /> <span class="ml-1">Create User</span>
                </div>
            </button>
        </div>
        <div class="flex justify-end mb-4">
            <div class="w-1/4">
                <input type="search" placeholder="Search..." v-model="search">
            </div>
        </div>
        <table>
            <thead>
                <tr class="bg-slate-300">
                    <th>Avatar</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Registration Date</th>
                    <th v-if="$page.props.auth.can.users.delete || $page.props.auth.can.users.update">Actions</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="user in users.data" :key="user.id">
                    <td>
                        <img :src="user.avatar ? 'storage/' + user.avatar : 'storage/avatars/avatar.png'"
                            class="avatar" />
                    </td>
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                    <td>{{ getDate(user.created_at) }}</td>
                    <td v-if="$page.props.auth.can.users.delete || $page.props.auth.can.users.update">
                        <button @click="editUser(user.id)" class="btn btn-sm ms-2 bs-pass-para" title="Edit">
                            <div
                                class="bg-yellow-500 text-white p-1 rounded flex items-center justify-center hover:bg-yellow-700">
                                <IconEdit size="18" class="inline" />
                            </div>
                        </button>

                        <button @click="deleteUser(user.id)" class="btn btn-sm ms-2 bs-pass-para" title="Delete">
                            <div
                                class="bg-red-500 text-white p-1 rounded flex items-center justify-center hover:bg-red-700">
                                <IconTrash size="18" class="inline" />
                            </div>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>


    </div>
    <PaginationLinks :paginator="users" />
</template>

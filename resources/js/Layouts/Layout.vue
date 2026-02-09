<script setup>
</script>

<template>
    <div>
        <header class="bg-gray-800">
            <nav>
                <div class="space-x-6">
                    <Link class="nav-link" :href="route('home')"
                        :class="{ 'bg-slate-700': $page.component === 'Home' }">Home</Link>
                </div>

                <div class="space-x-6" v-if="$page.props.auth.user">
                    <img :src="$page.props.auth.user.avatar ? (`/storage/${$page.props.auth.user.avatar}`) : ('/storage/avatars/avatar.png')"
                        alt="Avatar" class="inline-block h-8 w-8 rounded-full ring-2 ring-white object-cover" />
                    <Link class="nav-link" :href="route('dashboard')"
                        :class="{ 'bg-slate-700': $page.component === 'Dashboard' }">Dashboard</Link>
                    <Link class="nav-link" v-if="$page.props.auth.can.users.viewAny" :href="route('users.index')"
                        :class="{ 'bg-slate-700': $page.component === 'Users/Index' }">Users</Link>
                    <Link class="nav-link" :href="route('logout')" method="post" as="button" type="button">Logout</Link>
                </div>

                <div v-else class="space-x-6">
                    <Link class="nav-link" :href="route('register')"
                        :class="{ 'bg-slate-700': $page.component === 'Auth/Register' }">Register</Link>
                    <Link class="nav-link" :href="route('login')"
                        :class="{ 'bg-slate-700': $page.component === 'Auth/Login' }">Login</Link>
                </div>

            </nav>
        </header>
        <main class="p-4 bg-gray-100 min-h-screen">
            <slot />
        </main>
        <footer class="bg-gray-800 text-white p-4 text-center">
            <slot name="footer">
                <!-- Default footer content -->
                <p>&copy; 2026 Single Page App</p>
            </slot>
        </footer>
    </div>
</template>

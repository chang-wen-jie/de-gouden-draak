<script setup lang="ts">
    import { Link, usePage } from '@inertiajs/vue3';
    import { computed } from 'vue';

    const page = usePage();
    const currentRoute = computed(() => page.url);

    const isLoggedIn = computed(() => !!page.props.auth?.user);
    const user = computed(() => page.props.auth.user);

    const navItems = computed(() => {
        const items = [
            { label: 'Kassa', href: '/app/kassa' },
        ];

        if (user.value?.is_admin) {
            items.push(
                { label: 'Sales', href: '/app/sales' },
                { label: 'Menu', href: '/app/menu' },
                { label: 'Reports', href: '/app/reports' },
            );
        }

        return items;
    });

    const buttonClasses = "w-[180px] py-[5px] text-center rounded-[10px] text-lg font-bold border transition duration-150 block mx-auto md:mx-0";
    const activeClass = "bg-[#0066FF] text-white border-[#0066FF]";
    const inactiveClass = "bg-[#DEEBF7] text-[#0066FF] border-[#0066FF] hover:bg-blue-200";
</script>

<template>
    <div class="min-h-screen bg-white">
        <header class="flex flex-col md:flex-row items-center min-h-[82px] border-b-[3px] border-[#0066FF] bg-white px-4 py-2 md:py-0 flex-wrap">
            <div class="h-[60px] md:h-[75px] flex-shrink-0 mb-4 md:mb-0 mx-auto md:mx-0 md:mr-4">
                <img src="/pictures/logos/goodpay.png" alt="goodpay logo" class="h-full object-contain" />
            </div>

            <nav v-if="isLoggedIn" class="flex-1 flex flex-col md:flex-row justify-center items-center gap-2 md:gap-4 w-full md:w-auto">
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    :class="[buttonClasses, currentRoute.startsWith(item.href) ? activeClass : inactiveClass]"
                >
                    {{ item.label }}
                </Link>

                <Link
                    href="/app/help-requests"
                    :class="[buttonClasses, inactiveClass]"
                >
                    <span class="text-xl mr-3">🛎️</span>
                    <span>Bediening</span>
                </Link>

                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    :class="[buttonClasses, inactiveClass, 'md:ml-[50px]']"
                >
                    Log Uit
                </Link>
            </nav>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>

<style scoped>

</style>

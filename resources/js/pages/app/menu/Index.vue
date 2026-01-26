<script setup lang="ts">
    import { Link, router } from '@inertiajs/vue3';
    import AppLayout from "@/pages/app/AppLayout.vue";
    import Pagination from "@/components/Pagination.vue";

    defineProps<{ menuGroups: { data: any[], links: any[] } }>();

    const deleteMenu = (id: number) => {
        if (confirm('Weet je zeker dat je dit gerecht wilt verwijderen?')) {
            router.delete(`/app/menu/${id}`);
        }
    };
</script>

<template>
    <AppLayout>
        <div class="p-6 max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-[#0066FF]">Menubeheer</h1>
                <Link
                    href="/app/menu/create"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                >
                    Nieuw Gerecht
                </Link>
            </div>

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-[#DEEBF7] text-[#0066FF]">
                    <tr>
                        <th class="p-3">Nr</th>
                        <th class="p-3">Naam</th>
                        <th class="p-3">Categorie</th>
                        <th class="p-3">Prijs</th>
                        <th class="p-3 text-right">Acties</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="menu in menuGroups.data" :key="menu.id" class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ menu.menunummer }}{{ menu.menu_toevoeging }}</td>
                        <td class="p-3 font-medium">{{ menu.naam }}</td>
                        <td class="p-3 text-sm text-gray-600">{{ menu.category?.name }}</td>
                        <td class="p-3">€ {{ Number(menu.price).toFixed(2) }}</td>
                        <td class="p-3 text-right space-x-2">
                            <Link
                                :href="`/app/menu/${menu.id}/edit`"
                                class="text-blue-600 hover:underline"
                            >
                                Bewerk
                            </Link>
                            <button
                                @click="deleteMenu(menu.id)"
                                class="text-red-600 hover:underline"
                            >
                                Verwijder
                            </button>
                        </td>
                    </tr>
                    </tbody>
                </table>

                <div class="p-4 border-t">
                    <Pagination :links="menuGroups.links" />
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>

</style>

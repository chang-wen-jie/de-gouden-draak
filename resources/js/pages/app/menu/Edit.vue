<script setup lang="ts">
    import { useForm, Link } from '@inertiajs/vue3';
    import AppLayout from "@/pages/app/AppLayout.vue";

    const props = defineProps<{ menu: any, categories: any[] }>();

    const form = useForm({
        menunummer: props.menu.menunummer,
        menu_toevoeging: props.menu.menu_toevoeging,
        naam: props.menu.naam,
        category_id: props.menu.category_id,
        price: props.menu.price,
        beschrijving: props.menu.beschrijving,
    });

    const submit = () => {
        form.put(`/app/menu/${props.menu.id}`);
    };
</script>

<template>
    <AppLayout>
        <div class="p-6 max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold text-[#0066FF] mb-6">Gerecht Bewerken</h1>

            <form @submit.prevent="submit" class="bg-white p-6 shadow rounded-lg space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold mb-1">Nummer</label>
                        <input v-model="form.menunummer" type="number" class="w-full border p-2 rounded" required />
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Toevoeging</label>
                        <input v-model="form.menu_toevoeging" type="text" class="w-full border p-2 rounded" />
                    </div>
                </div>

                <div>
                    <label class="block font-bold mb-1">Naam</label>
                    <input v-model="form.naam" type="text" class="w-full border p-2 rounded" required />
                </div>

                <div>
                    <label class="block font-bold mb-1">Categorie</label>
                    <select v-model="form.category_id" class="w-full border p-2 rounded" required>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                            {{ cat.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold mb-1">Prijs (€)</label>
                    <input v-model="form.price" type="number" step="0.01" class="w-full border p-2 rounded" required />
                </div>

                <div>
                    <label class="block font-bold mb-1">Beschrijving</label>
                    <textarea v-model="form.beschrijving" class="w-full border p-2 rounded h-24"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <Link href="/app/menu" class="px-4 py-2 text-gray-600 hover:underline">Annuleren</Link>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" :disabled="form.processing">
                        Opslaan
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<style scoped>

</style>

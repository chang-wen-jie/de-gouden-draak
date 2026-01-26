<script setup lang="ts">
    import { useForm, Link } from '@inertiajs/vue3';
    import AppLayout from "@/pages/app/AppLayout.vue";

    defineProps<{ categories: any[] }>();

    const form = useForm({
        menunummer: '',
        menu_toevoeging: '',
        naam: '',
        category_id: '',
        price: '',
        beschrijving: '',
    });

    const submit = () => {
        form.post('/app/menu');
    };
</script>

<template>
    <AppLayout>
        <div class="p-6 max-w-2xl mx-auto">
            <h1 class="text-2xl font-bold text-[#0066FF] mb-6">Nieuw Gerecht Toevoegen</h1>

            <form @submit.prevent="submit" class="bg-white p-6 shadow rounded-lg space-y-4">

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold mb-1">Nummer</label>
                        <input v-model="form.menunummer" type="number" class="w-full border p-2 rounded" required />
                        <div v-if="form.errors.menunummer" class="text-red-500 text-sm">{{ form.errors.menunummer }}</div>
                    </div>
                    <div>
                        <label class="block font-bold mb-1">Toevoeging (optioneel)</label>
                        <input v-model="form.menu_toevoeging" type="text" class="w-full border p-2 rounded" placeholder="bijv. a" />
                    </div>
                </div>

                <div>
                    <label class="block font-bold mb-1">Naam Gerecht</label>
                    <input v-model="form.naam" type="text" class="w-full border p-2 rounded" required />
                    <div v-if="form.errors.naam" class="text-red-500 text-sm">{{ form.errors.naam }}</div>
                </div>

                <div>
                    <label class="block font-bold mb-1">Categorie</label>
                    <select v-model="form.category_id" class="w-full border p-2 rounded" required>
                        <option disabled value="">Selecteer een categorie...</option>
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

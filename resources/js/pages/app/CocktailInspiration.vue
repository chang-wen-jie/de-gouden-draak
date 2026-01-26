<script setup lang="ts">
    import { ref, onMounted, watch } from 'vue';
    import axios from 'axios';

    const props = defineProps<{
        isOpen: boolean
    }>();

    const cocktails = ref<any[]>([]);
    const loading = ref(false);
    const searchQuery = ref('');
    const filterType = ref('Alcoholic');

    const buyCocktail = (drinkName: string) => {
        alert(`Je hebt ${drinkName} besteld`);
    };

    const fetchCocktails = async () => {
        loading.value = true;
        try {
            let url = '';

            if (searchQuery.value.length > 0) {
                url = `https://www.thecocktaildb.com/api/json/v1/1/search.php?s=${searchQuery.value}`;
            }
            else {
                url = `https://www.thecocktaildb.com/api/json/v1/1/filter.php?a=${filterType.value}`;
            }

            const response = await axios.get(url);
            cocktails.value = response.data.drinks || [];
        } catch (error) {
            console.error("Cocktail API Error:", error);
        } finally {
            loading.value = false;
        }
    };

    // 2. Watchers to trigger fetch on changes
    watch(searchQuery, () => {
        // Simple debounce could be added here
        fetchCocktails();
    });

    watch(filterType, () => {
        // Clear search when switching filters to avoid confusion
        searchQuery.value = '';
        fetchCocktails();
    });

    // Initial fetch when component opens
    onMounted(() => {
        fetchCocktails();
    });
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4 backdrop-blur-sm">
        <div class="bg-white w-full max-w-4xl h-[80vh] rounded-xl shadow-2xl flex flex-col overflow-hidden">

            <div class="p-6 bg-[#0066FF] text-white flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold">Bedankt voor uw bestelling!</h2>
                    <p class="text-blue-100 text-sm">Hier zijn wat cocktailinspiraties voor tijdens het wachten</p>
                </div>
            </div>

            <div class="p-4 bg-gray-50 border-b flex flex-col md:flex-row gap-4">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Zoek een cocktail..."
                    class="flex-1 p-2 border border-gray-300 rounded focus:border-[#0066FF] focus:ring-1 focus:ring-[#0066FF]"
                >

                <div class="flex bg-white rounded border border-gray-300 overflow-hidden">
                    <button
                        @click="filterType = 'Alcoholic'"
                        class="px-4 py-2 text-sm font-bold transition"
                        :class="filterType === 'Alcoholic' ? 'bg-[#0066FF] text-white' : 'hover:bg-gray-100 text-gray-600'"
                    >
                        Met alcohol
                    </button>
                    <button
                        @click="filterType = 'Non_Alcoholic'"
                        class="px-4 py-2 text-sm font-bold transition"
                        :class="filterType === 'Non_Alcoholic' ? 'bg-[#0066FF] text-white' : 'hover:bg-gray-100 text-gray-600'"
                    >
                        Alcoholvrij
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-6 bg-gray-100">
                <div v-if="loading" class="flex justify-center items-center h-full text-gray-500">
                    Cocktailinspiraties laden...
                </div>

                <div v-else-if="cocktails.length === 0" class="text-center text-gray-500 mt-10">
                    Geen cocktails gevonden...
                </div>

                <div v-else class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    <div
                        v-for="drink in cocktails"
                        :key="drink.idDrink"
                        class="rounded-lg shadow-sm "
                    >
                        <div class="relative overflow-hidden aspect-square">
                            <img
                                :src="drink.strDrinkThumb"
                                :alt="drink.strDrink"
                                class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                            >
                        </div>
                        <div class="p-3 text-center">
                            <h3 class="font-bold text-gray-800 text-sm truncate" :title="drink.strDrink">
                                {{ drink.strDrink }}
                            </h3>

                            <button
                                @click="buyCocktail(drink.strDrink)"
                                class="w-full py-2 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded text-sm"
                            >
                                Bestel
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t bg-gray-50 text-right">
                <button
                    @click="$emit('close')"
                    class="px-6 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold rounded"
                >
                    Meer gerechten bestellen
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>

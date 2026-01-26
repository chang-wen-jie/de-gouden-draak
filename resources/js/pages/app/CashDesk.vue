<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { ref, computed, onMounted, onUnmounted } from "vue";
    import AppLayout from "@/pages/app/AppLayout.vue";
    import axios from "axios";
    import CocktailInspiration from "@/pages/app/CocktailInspiration.vue";

    interface MenuItem {
        id: number;
        menunummer: number;
        menu_toevoeging?: string;
        naam: string;
        beschrijving?: string;
        price: number;
        soortgerecht: string;
    }

    interface OrderItem extends MenuItem {
        count: number;
        comment: string;
    }

    const props = defineProps<{
        menuGroups: Record<string, MenuItem[]>
        frequentComments: string[]
        tableId: number
    }>();

    const helpActive = ref(false);
    let helpPollInterval: any = null;

    const searchQuery = ref('');
    const selectedCategory = ref('');

    const favorites = ref<number[]>([]);
    const favoritesSortMode = ref<'numeric' | 'alpha'>('numeric');

    const toggleHelp = async () => {
        try {
            if (!helpActive.value) {
                helpActive.value = true;
                await axios.post('/help/request', { table_id: props.tableId });
            } else {
                helpActive.value = false;
                await axios.post('/help/cancel', { table_id: props.tableId });
            }
        } catch (error) {
            console.error("Failed to toggle help", error);
            helpActive.value = !helpActive.value;
        }
    };

    const toggleFavorite = (id: number) => {
        if (favorites.value.includes(id)) {
            favorites.value = favorites.value.filter(favId => favId !== id);
        } else {
            favorites.value.push(id);
        }
        // Save to storage
        localStorage.setItem('menu_favorites', JSON.stringify(favorites.value));
    };

    const checkHelpStatus = async () => {
        try {
            const response = await axios.get('/help/open-requests');
            const myRequest = response.data.find((r: any) => r.table_id === props.tableId);

            helpActive.value = !!myRequest;
        } catch (error) {
            console.error("Polling error", error);
        }
    };

    const filteredMenuItems = computed(() => {
        let activeCategory = props.menuGroups;

        if (selectedCategory.value) {
            activeCategory = {
                [selectedCategory.value]: props.menuGroups[selectedCategory.value]
            };
        }

        const result: Record<string, MenuItem[]> = {};
        const query = searchQuery.value.toLowerCase();

        for (const [category, items] of Object.entries(activeCategory)) {
            const matchingItems = items.filter((item) => {
                const matchNumberFull = (item.menunummer || '') + (item.menu_toevoeging || '').toLowerCase();
                const matchNumber = matchNumberFull.toString().includes(query);
                const matchName = item.naam.toLowerCase().includes(query);

                return matchName || matchNumber;
            });

            if (matchingItems.length > 0) {
                const favItems = matchingItems.filter(item => favorites.value.includes(item.id));
                const otherItems = matchingItems.filter(item => !favorites.value.includes(item.id));

                if (favoritesSortMode.value === 'alpha') {
                    favItems.sort((a, b) => a.naam.localeCompare(b.naam));
                } else {
                    favItems.sort((a, b) => a.menunummer - b.menunummer);
                }
                otherItems.sort((a, b) => a.menunummer - b.menunummer);

                result[category] = [...favItems, ...otherItems]; // Favorieten en dan de rest in array stoppen
            }
        }

        return result;
    });

    const order = ref<Record<number, OrderItem>>({});
    const orderItems = computed<OrderItem[]>(() =>
        Object.values(order.value)
    );
    const lastAddedItemId = ref<number | null>(null);

    const addToOrder = (menuItem: MenuItem) => {
        if (!order.value[menuItem.id]) {
            order.value[menuItem.id] = { ...menuItem, count: 0, comment: ''};
        }
        order.value[menuItem.id].count++;
        lastAddedItemId.value = menuItem.id;
    };

    const decreaseAmount = (item: OrderItem) => {
        if (order.value[item.id].count > 1) {
            order.value[item.id].count--;
        }
    };

    const removeItem = (item: OrderItem) => {
        delete order.value[item.id];

        if (lastAddedItemId.value === item.id) {
            lastAddedItemId.value = null;
        }
    };

    const appendComment = (item: OrderItem, text: string) => {
        if (item.comment) {
            item.comment += `, ${text}`;
        } else {
            item.comment = text;
        }
    };

    const total = computed(() => {
        return Object.values(order.value).reduce(
            (sum: number, item: OrderItem) => sum + (Number(item.price) * item.count),
            0
        );
    });

    const form = useForm<{
        order: { id: number; amount: number }[]
    }>({
        order: []
    });

    const showCocktailPopup = ref(false);

    const submitOrder = () => {
        form.order = Object.values(order.value).map((item: OrderItem) => ({
            id: item.id,
            amount: item.count,
            comment: item.comment,
        }));

        form.post('/app/kassa/pay', {
            onSuccess: () => {
                order.value = {};
                favorites.value = [];
                localStorage.removeItem('menu_favorites');
                showCocktailPopup.value = true;
            },
        });
    };

    onMounted(() => {
        const stored = localStorage.getItem('menu_favorites');
        if (stored) {
            favorites.value = JSON.parse(stored);
        }

        checkHelpStatus();
        helpPollInterval = setInterval(checkHelpStatus, 5000); // Check every 5 seconds
    });

    onUnmounted(() => {
        if (helpPollInterval) clearInterval(helpPollInterval);
    });
</script>

<template>
    <AppLayout>
        <div class="flex h-screen p-4 gap-0">
            <div class="w-3/5 h-full border-r-2 border-[#0066FF] pr-4 flex flex-col overflow-hidden">
                <div class="mb-4 flex gap-2">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Zoek een gerecht (naam/nummer)..."
                        class="w-full p-2 border border-gray-300 rounded focus:border-[#0066FF] focus:ring-1 focus:ring-[#0066FF]"
                        autofocus
                    />

                    <select
                        v-model="selectedCategory"
                        class="w-1/3 p-2 border border-gray-300 rounded focus:border-[#0066FF] focus:ring-1 focus:ring-[#0066FF] bg-white"
                    >
                        <option value="">Alle Categorieën</option>
                        <option
                            v-for="(items, cat) in menuGroups"
                            :key="cat"
                            :value="cat"
                        >
                            {{ cat }}
                        </option>
                    </select>
                </div>

                <div v-if="favorites.length > 0" class="mb-4 flex items-center justify-between bg-yellow-50 p-2 rounded border border-yellow-200 shadow-sm mx-1">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-yellow-800">
                            Sorteer favorieten
                        </span>
                    </div>

                    <div class="flex items-center text-xs">
                        <div class="flex rounded shadow-sm">
                            <button
                                @click="favoritesSortMode = 'numeric'"
                                class="px-3 py-1 rounded-l border border-yellow-400"
                                :class="favoritesSortMode === 'numeric' ? 'bg-yellow-400 text-white font-bold' : 'bg-white text-yellow-600 hover:bg-yellow-100'"
                            >
                                1-2
                            </button>
                            <button
                                @click="favoritesSortMode = 'alpha'"
                                class="px-3 py-1 rounded-r border border-l-0 border-yellow-400"
                                :class="favoritesSortMode === 'alpha' ? 'bg-yellow-400 text-white font-bold' : 'bg-white text-yellow-600 hover:bg-yellow-100'"
                            >
                                A-Z
                            </button>
                        </div>
                    </div>
                </div>

                <div class="overflow-y-auto h-full pr-2">
                    <div
                        v-for="(items, category) in filteredMenuItems"
                        :key="category"
                        class="mb-6"
                    >
                        <h2 class="mb-2 text-xl font-bold text-center text-[#0066FF] border-b border-gray-300">
                            {{ category }}
                        </h2>

                        <table class="w-full">
                            <tbody>
                            <tr
                                v-for="item in items"
                                :key="item.id"
                                :class="{
                                    'bg-yellow-50': favorites.includes(item.id),
                                    'hover:bg-[#DEEBF7]': !favorites.includes(item.id)
                                }"
                            >
                                <td class="p-2 w-[5%]">
                                    <button @click.stop="toggleFavorite(item.id)" class="focus:outline-none">
                                        <svg v-if="favorites.includes(item.id)" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" />
                                        </svg>
                                        <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-300 hover:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </td>

                                <td class="p-2 font-bold w-[10%] align-top">
                                    {{ item.menunummer }}{{ item.menu_toevoeging }}.
                                </td>
                                <td class="p-2 w-[70%]">
                                    {{ item.naam }}
                                    <span v-if="item.beschrijving" class="block text-xs text-gray-500 italic">
                                        ({{ item.beschrijving }})
                                    </span>
                                </td>
                                <td class="p-2 text-right w-[10%]">€ {{ Number(item.price).toFixed(2) }}</td>
                                <td class="p-2 text-right w-[10%]">
                                    <button
                                        class="px-3 py-1 bg-[#DEEBF7] text-[#0066FF] font-bold border border-[#0066FF] rounded hover:bg-blue-200"
                                        @click="addToOrder(item)"
                                    >
                                        +
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="Object.keys(filteredMenuItems).length === 0" class="text-center text-gray-500 mt-10">
                        Geen gerechten gevonden...
                    </div>
                </div>
            </div>

            <div class="w-2/5 h-full pl-4 flex flex-col bg-gray-50 border-l border-gray-200">
                <div class="py-3 px-4 bg-white border-b shadow-sm flex justify-between items-center mb-2">
                    <h2 class="py-3 text-2xl font-bold text-center text-[#0066FF]">
                        Bestelling
                    </h2>

                    <button
                        @click="toggleHelp"
                        class="w-12 h-12 flex items-center justify-center rounded-lg border-2 transition-all duration-300 shadow-sm"
                        :class="helpActive ? 'bg-red-500 border-red-600 text-white' : 'bg-white border-gray-300 text-gray-400'"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11" />
                        </svg>
                    </button>
                </div>


                <div class="flex-grow overflow-y-auto p-2 space-y-2">

                    <div
                        v-for="item in orderItems"
                        :key="item.id"
                        class="bg-white border rounded-md shadow-sm p-3"
                    >
                        <div class="flex justify-between items-start mb-2">
                            <div class="w-[50%] font-bold text-gray-800 leading-tight">
                                {{ item.naam }}
                            </div>

                            <div class="flex items-center gap-2">
                                <button @click="decreaseAmount(item)" class="w-6 h-6 bg-gray-200 rounded font-bold hover:bg-gray-300">-</button>
                                <span class="w-4 text-center font-bold">{{ item.count }}</span>
                                <button @click="addToOrder(item)" class="w-6 h-6 bg-[#DEEBF7] text-[#0066FF] rounded font-bold hover:bg-blue-200">+</button>
                            </div>

                            <div class="w-[15%] text-right font-bold">
                                € {{ (Number(item.price) * item.count).toFixed(2) }}
                            </div>

                            <button @click="removeItem(item)" class="text-red-400 hover:text-red-600 font-bold px-1">✕</button>
                        </div>

                        <div>
                            <input
                                v-model="item.comment"
                                type="text"
                                placeholder="Opmerking"
                                class="w-full text-sm p-1 border-b border-gray-300 focus:border-[#0066FF] focus:outline-none bg-transparent placeholder-gray-400 text-[#0066FF]"
                            />
                        </div>
                    </div>
                </div>

                <div v-if="frequentComments && frequentComments.length > 0 && lastAddedItemId && order[lastAddedItemId]">
                    <span class="text-gray-400 font-bold block mb-1">Opmerking toevoegen laatste item:</span>
                    <div class="flex flex-wrap gap-1 mb-2">
                        <button
                            v-for="tag in frequentComments"
                            :key="tag"
                            @click="appendComment(order[lastAddedItemId!], tag)"
                            class="px-2 py-1 bg-[#DEEBF7] text-[#0066FF] rounded-full hover:bg-[#0066FF] hover:text-white transition"
                        >
                            {{ tag }}
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-white border-t shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
                    <div class="flex justify-between text-2xl font-bold text-[#0066FF] mb-3">
                        <span>Totaal:</span>
                        <span>€ {{ total.toFixed(2) }}</span>
                    </div>

                    <button
                        @click="submitOrder"
                        :disabled="form.processing"
                        class="w-full py-3 text-lg font-bold text-white bg-green-600 rounded-lg hover:bg-green-700 shadow-md transition disabled:opacity-50"
                    >
                        Afrekenen
                    </button>
                </div>
            </div>
        </div>

        <CocktailInspiration
            v-if="showCocktailPopup"
            :isOpen="showCocktailPopup"
            @close="showCocktailPopup = false"
        />
    </AppLayout>
</template>

<style scoped>

</style>

<script setup lang="ts">
import WebsiteLayout from '@/pages/website/WebsiteLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

interface MenuItem {
    id: number;
    menunummer: number;
    naam: string;
    price: number;
}

interface CartItem extends MenuItem {
    amount: number;
}

const props = defineProps<{ menuGroups: Record<string, MenuItem[]> }>();
const categories = computed(() => Object.keys(props.menuGroups));
const activeCategory = ref<string>('');
const favorites = ref<number[]>([]);
const favoritesSortMode = ref<'numeric' | 'alpha'>('numeric');

const toggleFavorite = (id: number) => {
    if (favorites.value.includes(id)) {
        favorites.value = favorites.value.filter((favId) => favId !== id);
    } else {
        favorites.value.push(id);
    }
    localStorage.setItem('takeaway_favorites', JSON.stringify(favorites.value));
};

const sortedActiveItems = computed(() => {
    if (!activeCategory.value || !props.menuGroups[activeCategory.value])
        return [];

    const items = props.menuGroups[activeCategory.value];
    const favItems = items.filter((item) => favorites.value.includes(item.id));
    const otherItems = items.filter((item) => !favorites.value.includes(item.id));

    if (favoritesSortMode.value === 'alpha') {
        favItems.sort((a, b) => a.naam.localeCompare(b.naam));
    } else {
        favItems.sort((a, b) => a.menunummer - b.menunummer);
    }
    otherItems.sort((a, b) => a.menunummer - b.menunummer);

    return [...favItems, ...otherItems];
});

onMounted(() => {
    if (categories.value.length > 0) {
        activeCategory.value = categories.value[0];
    }
    const stored = localStorage.getItem('takeaway_favorites');
    if (stored) {
        favorites.value = JSON.parse(stored);
    }
});

const order = ref<Record<number, CartItem>>({});
const orderItems = computed<CartItem[]>(() => Object.values(order.value));

const addToCart = (item: MenuItem) => {
    if (!order.value[item.id]) {
        order.value[item.id] = { ...item, amount: 0 };
    }
    order.value[item.id].amount++;
};

const removeFromCart = (id: number) => {
    delete order.value[id];
};

const total = computed(() => {
    return Object.values(order.value).reduce(
        (sum, i) => sum + i.price * i.amount,
        0,
    );
});

const form = useForm<{
    cart: { id: number; amount: number }[];
}>({
    cart: [],
});

const submitOrder = () => {
    form.cart = Object.values(order.value).map((i) => ({
        id: i.id,
        amount: i.amount,
    }));
    form.post('/takeaway');
};
</script>

<template>
    <WebsiteLayout>
        <div class="min-h-screen p-6">
            <div class="mx-auto flex max-w-4xl flex-col gap-6 md:flex-row">
                <div class="rounded bg-white p-6 shadow md:w-2/3">
                    <div
                        class="mb-4 flex gap-2 overflow-x-auto border-b border-gray-100 pb-4"
                    >
                        <button
                            v-for="category in categories"
                            :key="category"
                            @click="activeCategory = category"
                            class="rounded-full px-4 py-2 text-sm font-bold whitespace-nowrap transition-colors"
                            :class="
                                activeCategory === category
                                    ? 'bg-yellow-600 text-white shadow-md'
                                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                            "
                        >
                            {{ category }}
                        </button>
                    </div>

                    <div v-if="activeCategory && menuGroups[activeCategory]">
                        <h2 class="mb-4 text-2xl font-bold text-gray-800">
                            {{ activeCategory }}
                        </h2>

                        <div
                            v-if="favorites.length > 0"
                            class="mb-4 flex items-center justify-between rounded border border-yellow-200 bg-yellow-50 p-2 shadow-sm"
                        >
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-yellow-800"
                                    >Sorteer favorieten</span
                                >
                            </div>
                            <div class="flex items-center text-xs">
                                <div class="flex rounded shadow-sm">
                                    <button
                                        @click="favoritesSortMode = 'numeric'"
                                        class="rounded-l border border-yellow-400 px-3 py-1"
                                        :class="
                                            favoritesSortMode === 'numeric'
                                                ? 'bg-yellow-400 font-bold text-white'
                                                : 'bg-white text-yellow-600 hover:bg-yellow-100'
                                        "
                                    >
                                        1-2
                                    </button>
                                    <button
                                        @click="favoritesSortMode = 'alpha'"
                                        class="rounded-r border border-l-0 border-yellow-400 px-3 py-1"
                                        :class="
                                            favoritesSortMode === 'alpha'
                                                ? 'bg-yellow-400 font-bold text-white'
                                                : 'bg-white text-yellow-600 hover:bg-yellow-100'
                                        "
                                    >
                                        A-Z
                                    </button>
                                </div>
                            </div>
                        </div>

                        <table class="w-full">
                            <tbody>
                                <tr
                                    v-for="item in sortedActiveItems"
                                    :key="item.id"
                                    class="flex items-center justify-between rounded border-b border-gray-100 px-2 py-3"
                                    :class="{
                                        'bg-yellow-50': favorites.includes(
                                            item.id,
                                        ),
                                    }"
                                >
                                    <td
                                        class="flex items-center gap-2 font-bold"
                                    >
                                        <button
                                            @click="toggleFavorite(item.id)"
                                            class="focus:outline-none"
                                        >
                                            <svg
                                                v-if="
                                                    favorites.includes(item.id)
                                                "
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-6 w-6 text-yellow-400"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            <svg
                                                v-else
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-6 w-6 text-gray-300 hover:text-yellow-400"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"
                                                />
                                            </svg>
                                        </button>
                                        {{ item.menunummer }}. {{ item.naam }}
                                    </td>

                                    <td class="flex items-center gap-4 p-2">
                                        <span
                                            class="font-bold whitespace-nowrap"
                                        >
                                            €{{ Number(item.price).toFixed(2) }}
                                        </span>

                                        <button
                                            class="rounded bg-blue-100 px-3 py-1 font-bold text-blue-600 hover:bg-blue-200"
                                            @click="addToCart(item)"
                                        >
                                            +
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="md:w-1/3">
                    <div class="sticky top-6 rounded bg-white p-6 shadow">
                        <h2 class="mb-4 text-2xl font-bold">Jouw Bestelling</h2>

                        <div
                            v-if="Object.keys(order).length === 0"
                            class="text-gray-400"
                        >
                            Nog geen gerechten gekozen.
                        </div>

                        <div v-else class="mb-6 space-y-3">
                            <div
                                v-for="item in orderItems"
                                :key="item.id"
                                class="flex justify-between"
                            >
                                <span>{{ item.amount }}x {{ item.naam }}</span>
                                <div class="flex gap-2">
                                    <span class="font-bold"
                                        >€
                                        {{
                                            (item.price * item.amount).toFixed(
                                                2,
                                            )
                                        }}</span
                                    >
                                    <button
                                        @click="removeFromCart(item.id)"
                                        class="text-red-500"
                                    >
                                        ✕
                                    </button>
                                </div>
                            </div>
                            <div
                                class="flex justify-between border-t pt-4 text-xl font-bold"
                            >
                                <span>Totaal</span>
                                <span>€ {{ total.toFixed(2) }}</span>
                            </div>
                        </div>

                        <button
                            @click="submitOrder"
                            :disabled="
                                Object.keys(order).length === 0 ||
                                form.processing
                            "
                            class="w-full rounded bg-green-600 py-3 font-bold text-white hover:bg-green-700 disabled:opacity-50"
                        >
                            Bestelling Plaatsen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </WebsiteLayout>
</template>

<style scoped></style>

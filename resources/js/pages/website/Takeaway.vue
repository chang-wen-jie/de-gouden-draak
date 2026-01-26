<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
    import { useForm } from '@inertiajs/vue3';
    import WebsiteLayout from "@/pages/website/WebsiteLayout.vue";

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

    onMounted(() => {
      if (categories.value.length > 0) {
        activeCategory.value = categories.value[0];
      }
    });

    const order = ref<Record<number, CartItem>>({});
    const orderItems = computed<CartItem[]>(() =>
        Object.values(order.value)
    );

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
    return Object.values(order.value).reduce((sum, i) => sum + (i.price * i.amount), 0);
    });

    const form = useForm<{
        cart: { id: number; amount: number }[]
    }>({
        cart: []
    });

    const submitOrder = () => {
        form.cart = Object.values(order.value).map(i => ({ id: i.id, amount: i.amount }));
        form.post('/takeaway');
    };
</script>

<template>
    <WebsiteLayout>
        <div class="min-h-screen p-6">
            <div class="max-w-4xl mx-auto flex flex-col md:flex-row gap-6">
                <div class="md:w-2/3 bg-white p-6 rounded shadow">
                  <div class="flex gap-2 overflow-x-auto pb-4 mb-4 border-b border-gray-100">
                    <button
                        v-for="category in categories"
                        :key="category"
                        @click="activeCategory = category"
                        class="px-4 py-2 rounded-full whitespace-nowrap text-sm font-bold transition-colors"
                        :class="activeCategory === category
                                ? 'bg-yellow-600 text-white shadow-md'
                                : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                    >
                      {{ category }}
                    </button>
                  </div>

                  <div v-if="activeCategory && menuGroups[activeCategory]">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">
                      {{ activeCategory }}
                    </h2>

                        <table class="w-full">
                            <tbody>
                                <tr
                                v-for="item in menuGroups[activeCategory]"
                                :key="item.id"
                                class="flex justify-between items-center py-3 border-b border-gray-100"
                                >
                                    <td class="font-bold">
                                    {{ item.menunummer }}. {{ item.naam }}
                                    </td>

                                    <td class="flex items-center gap-4 p-2">
                                        <span class="font-bold whitespace-nowrap">
                                            €{{ Number(item.price).toFixed(2) }}
                                        </span>

                                        <button
                                            class="bg-blue-100 text-blue-600 px-3 py-1 rounded hover:bg-blue-200 font-bold"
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
                    <div class="bg-white p-6 rounded shadow sticky top-6">
                        <h2 class="text-2xl font-bold mb-4">Jouw Bestelling</h2>

                        <div v-if="Object.keys(order).length === 0" class="text-gray-400">
                            Nog geen gerechten gekozen.
                        </div>

                        <div v-else class="space-y-3 mb-6">
                            <div v-for="item in orderItems" :key="item.id" class="flex justify-between">
                                <span>{{ item.amount }}x {{ item.naam }}</span>
                                <div class="flex gap-2">
                                    <span class="font-bold">€ {{ (item.price * item.amount).toFixed(2) }}</span>
                                    <button @click="removeFromCart(item.id)" class="text-red-500">✕</button>
                                </div>
                            </div>
                            <div class="border-t pt-4 flex justify-between font-bold text-xl">
                                <span>Totaal</span>
                                <span>€ {{ total.toFixed(2) }}</span>
                            </div>
                        </div>

                        <button
                            @click="submitOrder"
                            :disabled="Object.keys(order).length === 0 || form.processing"
                            class="w-full bg-green-600 text-white py-3 rounded font-bold hover:bg-green-700 disabled:opacity-50"
                        >
                            Bestelling Plaatsen
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </WebsiteLayout>
</template>

<style scoped>

</style>

<script setup lang="ts">
    import { useForm } from '@inertiajs/vue3';
    import { ref, computed } from 'vue';
    import AppLayout from "@/pages/app/AppLayout.vue";

    interface MenuItem {
        id: number;
        menunummer: string;
        menu_toevoeging?: string;
        naam: string;
        beschrijving?: string;
        price: number;
        soortgerecht: string;
    }

    interface OrderItem extends MenuItem {
        count: number;
    }

    const props = defineProps<{
        menuGroups: Record<string, MenuItem[]>
    }>();

    const order = ref<Record<number, OrderItem>>({});

    const addToOrder = (menuItem: MenuItem) => {
        if (!order.value[menuItem.id]) {
            order.value[menuItem.id] = { ...menuItem, count: 0 };
        }
        order.value[menuItem.id].count++;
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

    const submitOrder = () => {
        form.order = Object.values(order.value).map((item: OrderItem) => ({
            id: item.id,
            amount: item.count,
        }));

        form.post('/kassa/pay', {
            onSuccess: () => {
                order.value = {};
                alert('Bestelling opgeslagen!');
            },
        });
    };
</script>

<template>
    <AppLayout>
        <div class="flex h-screen p-4 gap-0">
            <div class="w-3/5 h-full border-r-2 border-[#0066FF] pr-4 flex flex-col overflow-hidden">
                <div class="overflow-y-auto h-full pr-2">
                    <div
                        v-for="(items, category) in menuGroups"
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
                                class="border-b hover:bg-[#DEEBF7]"
                            >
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
                                        @click="addToOrder(item)"
                                        class="px-3 py-1 bg-[#DEEBF7] text-[#0066FF] font-bold border border-[#0066FF] rounded hover:bg-blue-200"
                                    >
                                        +
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="w-2/5 h-full pl-4 flex flex-col">
                <h2 class="mb-4 text-2xl font-bold text-center text-[#0066FF]">Bestelling</h2>

                <div class="flex-grow overflow-y-auto border border-[#0066FF] rounded-t-md p-2 mb-0">
                    <table class="w-full">
                        <tbody>
                        <tr
                            v-for="item in order"
                            :key="item.id"
                            class="border-b"
                        >
                            <td class="p-2 w-[65%]">{{ item.naam }}</td>
                            <td class="p-2 text-right w-[10%]">
                                <span class="border px-2 py-1 rounded bg-gray-50">{{ item.count }}x</span>
                            </td>
                            <td class="p-2 text-right font-bold w-[25%]">
                                € {{ (Number(item.price) * item.count).toFixed(2) }}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="h-[150px] border border-t-0 border-[#0066FF] rounded-b-md p-4 bg-gray-50">
                    <div class="flex justify-between text-2xl font-bold text-[#0066FF] mb-4">
                        <span>Totaal:</span>
                        <span>€ {{ total.toFixed(2) }}</span>
                    </div>

                    <button
                        @click="submitOrder"
                        :disabled="form.processing"
                        class="w-full py-3 text-lg font-bold text-white bg-green-600 rounded hover:bg-green-700 disabled:opacity-50"
                    >
                        Afrekenen
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>

</style>

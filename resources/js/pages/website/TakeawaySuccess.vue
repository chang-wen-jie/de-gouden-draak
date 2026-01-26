<script setup lang="ts">
    import WebsiteLayout from "@/pages/website/WebsiteLayout.vue";

    interface Menu {
        menunummer: number;
        naam: string;
        price: number;
    }

    interface OrderItem {
        id: number;
        amount: number;
        price: number;
        menu: Menu;
    }

    interface Order {
        id: number;
        total_price: number;
        items: OrderItem[];
    }

    defineProps<{
        order: Order,
        qrCode: string
    }>();

    const printPage = () => {
        window.print();
    };
</script>
<template>
    <WebsiteLayout>
        <div class="flex flex-col items-center">
            <div class="bg-white p-10 rounded-xl shadow-xl max-w-lg w-full text-center print:shadow-none print:w-full">
                <h1 class="text-3xl text-black font-bold mb-2">Bedankt voor uw bestelling!</h1>

                <div class="mb-8 flex justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                    <img :src="qrCode" alt="QR Code" class="w-64 h-64" />
                </div>

                <div class="text-left border-t border-gray-200 py-4 mb-4">
                    <h3 class="font-bold text-gray-800 mb-2">Gerechten:</h3>
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li v-for="item in order.items" :key="item.id" class="flex justify-between">
                            <span>
                                <span class="font-bold">{{ item.amount }}x</span>
                                 ({{ item.menu.menunummer }}) {{ item.menu.naam }}
                            </span>
                            <span class="text-gray-500">€ {{ (Number(item.price) * item.amount).toFixed(2) }}</span>
                        </li>
                    </ul>
                </div>

                <div class="text-left text-black bg-gray-50 p-4 rounded mb-8">
                    <p><strong>Bestelnummer:</strong> #{{ order.id }}</p>
                    <p><strong>Totaal:</strong> € {{ Number(order.total_price).toFixed(2) }}</p>
                </div>

                <button
                    @click="printPage"
                    class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700"
                >
                    Print
                </button>
            </div>
        </div>
    </WebsiteLayout>
</template>

<style scoped>

</style>

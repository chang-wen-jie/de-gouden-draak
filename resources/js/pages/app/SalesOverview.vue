<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/pages/app/AppLayout.vue';

interface Menu {
    id: number;
    naam: string;
    price: number;
}

interface Sale {
    id: number;
    order_id: number;
    amount: number;
    sale_date: string;
    menu: Menu;
}

interface Totals {
    revenue: number;
    vat: number;
    ex_vat: number;
}

const props = defineProps<{
    sales: Sale[];
    filters: { start_date: string; end_date: string; };
    totals: Totals;
}>();

const dateForm = ref({
    start_date: props.filters.start_date,
    end_date: props.filters.end_date,
});

const fetchOverview = () => {
    router.get(('/app/sales'), {
        start_date: dateForm.value.start_date,
        end_date: dateForm.value.end_date
    }, { preserveState: true, replace: true });
};

const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('nl-NL', { style: 'currency', currency: 'EUR' }).format(value);
};

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleString('nl-NL');
};
</script>

<template>
    <AppLayout>
        <div class="flex flex-col h-screen p-4 gap-4 bg-white">
            <div class="flex flex-col md:flex-row gap-4 h-[140px]">
                <div class="w-full md:w-1/3 p-4 border-b-2 border-[#0066FF] flex flex-col justify-center">
                    <div class="flex gap-2 items-center mb-2">
                        <input type="date" v-model="dateForm.start_date" class="border border-[#0066FF] p-1 rounded text-sm w-full" />
                        <span class="text-[#0066FF] font-bold">-</span>
                        <input type="date" v-model="dateForm.end_date" class="border border-[#0066FF] p-1 rounded text-sm w-full" />
                    </div>

                    <button
                        @click="fetchOverview"
                        class="w-full py-2 bg-[#DEEBF7] text-[#0066FF] font-bold border border-[#0066FF] rounded-[10px] hover:bg-blue-100 transition"
                    >
                        Maak Overzicht
                    </button>
                </div>

                <div class="w-full md:w-2/3 p-4 border-b-2 border-[#0066FF] flex items-center">
                    <div class="w-full grid grid-cols-3 divide-x-2 divide-[#0066FF] text-center">
                        <div>
                            <div class="text-[#0066FF] font-bold text-lg uppercase">Omzet</div>
                            <div class="text-2xl font-bold text-black">
                                {{ formatCurrency(props.totals.revenue) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-[#0066FF] font-bold text-lg uppercase">BTW (6%)</div>
                            <div class="text-2xl font-bold text-black">
                                {{ formatCurrency(props.totals.vat) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-[#0066FF] font-bold text-lg uppercase">Excl. BTW</div>
                            <div class="text-2xl font-bold text-black">
                                {{ formatCurrency(props.totals.ex_vat) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-grow border border-[#0066FF] rounded-md overflow-hidden">
                <div class="overflow-y-auto h-full p-2">
                    <table class="w-full md:w-3/4 mx-auto border-collapse">
                        <thead class="sticky top-0 bg-white">
                        <tr>
                            <th class="p-2 border-b-2 border-r border-[#0066FF] text-[#0066FF] text-center">Order #</th>
                            <th class="p-2 border-b-2 border-r border-[#0066FF] text-[#0066FF] text-center w-[15%]">Datum</th>
                            <th class="p-2 border-b-2 border-r border-[#0066FF] text-[#0066FF] text-left">Gerecht</th>
                            <th class="p-2 border-b-2 border-r border-[#0066FF] text-[#0066FF] text-center w-[10%]">Prijs</th>
                            <th class="p-2 border-b-2 border-r border-[#0066FF] text-[#0066FF] text-center w-[10%]">Aantal</th>
                            <th class="p-2 border-b-2 border-l-2 border-[#0066FF] text-[#0066FF] text-right w-[10%]">Subtotaal</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-100">
                        <tr v-if="sales.length === 0">
                            <td colspan="5" class="p-8 text-center text-gray-500 italic">
                                Geen verkopen gevonden voor deze periode.
                            </td>
                        </tr>
                        <tr v-for="sale in sales" :key="sale.id" class="hover:bg-[#DEEBF7] transition">
                            <td class="p-2 border-r border-gray-200 text-center text-sm">
                                {{ sale.order_id }}
                            </td>
                            <td class="p-2 border-r border-gray-200 text-center text-sm">
                                {{ formatDate(sale.sale_date) }}
                            </td>
                            <td class="p-2 border-r border-gray-200 font-medium">
                                {{ sale.menu.naam }}
                            </td>
                            <td class="p-2 border-r border-gray-200 text-center">
                                {{ formatCurrency(Number(sale.menu.price)) }}
                            </td>
                            <td class="p-2 border-r border-gray-200 text-center font-bold">
                                {{ sale.amount }}
                            </td>
                            <td class="p-2 text-right font-bold">
                                {{ formatCurrency(sale.amount * Number(sale.menu.price)) }}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </AppLayout>
</template>

<style scoped>

</style>

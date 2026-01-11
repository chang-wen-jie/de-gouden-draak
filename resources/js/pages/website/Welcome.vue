<script setup lang="ts">

import AppLayout from "@/pages/website/WebsiteLayout.vue";
</script>

<template>
    <AppLayout>
        <div class="flex justify-center my-12">
            <div class="bg-[#FFF8DC] border border-black p-6 max-w-4xl w-full text-center text-black">
                <h3 class="font-bold mb-4">
                    Al jaren is De Gouden Draak een begrip als het gaat om de beste afhaalgerechten in 's-Hertogenbosch.<br>
                    Graag trakteren we u op authentieke gerechten uit de Cantonese keuken.
                </h3>

                <h2 class="text-xl underline font-bold mt-6">Speciale Studentenaanbieding</h2>
                <h1 class="text-3xl font-bold mb-4">Chinese Rijsttafel (2 personen)</h1>

                <div class="text-lg">
                    Maak een keuze uit 3 van onderstaande keuzegerechten:<br><br>

                    <div class="grid grid-cols-2 gap-4 text-left max-w-lg mx-auto">
                        <div class="text-right">Koe Loe Yuk</div>
                        <div>Foe Yong Hai</div>
                        <div class="text-right">Tjap Tjoy</div>
                        <div>Garnalen met Gebakken Knoflook</div>
                        <div class="text-right">Babi Pangang</div>
                        <div>Kipfilet in Zwarte Bonen saus</div>
                    </div>

                    <div class="mt-6">Met witte rijst. (Nasi of bami voor meerprijs mogelijk.)</div>
                </div>

                <h1 class="text-3xl font-bold mt-6">Prijs: €21,00</h1>
            </div>
        </div>
    </AppLayout>
</template>

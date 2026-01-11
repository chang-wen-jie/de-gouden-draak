<script setup lang="ts">

import AppLayout from "@/pages/website/WebsiteLayout.vue";
</script>

<template>
    <AppLayout>
        <div class="flex flex-col items-center gap-12 my-12">
            <div class="bg-[#FFF8DC] border border-black p-6 text-center text-black w-full max-w-2xl">
                <h3 class="font-bold text-lg">
                    De Gouden Draak is eenvoudig te vinden, vlak bij het centrum, 5 minuten lopen achter het centraal station.
                </h3>
                <br>
                <div class="text-lg">
                    Onderwijsboulevard 215, kamer OG112<br>
                    5223 DE 's-Hertogenbosch
                </div>
            </div>

            <div class="w-full max-w-4xl">
                <iframe
                    src="https://maps.google.com/maps?q=Onderwijsboulevard+215&output=embed"
                    class="w-full h-[450px] border-0"
                    allowfullscreen
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>

</style>

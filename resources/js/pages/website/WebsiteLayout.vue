<script setup lang="ts">

import { Link } from '@inertiajs/vue3';
import MarqueeText from "@/components/MarqueeText.vue";
</script>

<template>
    <div class="min-h-screen text-yellow-400 font-sans">
        <table class="w-full border-collapse p-1">
            <tbody>
                <tr class="h-[50px] bg-red-600">
                    <td class="w-[30%] text-center text-[30px]">
                        <img class="inline align-middle h-[50px]" src="/pictures/dragons/dragon-small.png" alt="Golden Dragon">
                        <span class="font-chinese px-2">De Gouden Draak</span>
                        <img class="inline align-middle h-[50px]" src="/pictures/dragons/dragon-small-flipped.png" alt="Golden Dragon">
                    </td>
                    <td>
                        <Link href="/aanbiedingen" class="font-bold text-yellow-400 hover:text-white transition">
                            <MarqueeText>
                                Welkom bij De Gouden Draak. Klik op deze tekst om de aanbiedingen van deze week te zien!
                            </MarqueeText>
                        </Link>
                    </td>
                    <td class="w-[30%] text-center text-[30px]">
                        <img class="inline align-middle h-[50px]" src="/pictures/dragons/dragon-small.png" alt="Golden Dragon">
                        <span class="font-chinese px-2">De Gouden Draak</span>
                        <img class="inline align-middle h-[50px]" src="/pictures/dragons/dragon-small-flipped.png" alt="Golden Dragon">
                    </td>
                </tr>
            </tbody>
        </table>

        <table class="w-full border-collapse p-1">
            <tbody>
                <tr class="h-[7px] bg-red-600"><td colspan="9"></td></tr>

                <tr class="h-[25px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-l-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-b-4 border-yellow-400"></td>
                    <td class="border-t-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-l-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-l-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>
                <tr class="h-[25px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-l-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>
                <tr class="h-[25px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-r-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px]"></td>
                    <td></td>
                    <td class="w-[25px]"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-b-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>

                <tr class="h-[50px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-r-4 border-l-4 border-yellow-400"></td>
                    <td class="w-[25px]"></td>
                    <td class="w-[25px]"></td>

                    <td class="text-center align-top">

                        <div class="mb-8">
                            <img src="/pictures/dragons/dragon-small.png" class="float-left h-[200px]" alt="Golden Dragon">
                            <img src="/pictures/dragons/dragon-small-flipped.png" class="float-right h-[200px]" alt="Golden Dragon">
                            <div class="text-[40px] font-bold text-yellow-400 leading-tight">Chinees Indische Specialiteiten</div>
                            <div class="text-[50px] font-bold text-yellow-400 leading-tight">De Gouden Draak</div>
                        </div>

                        <div class="flex justify-center mb-12">
                            <div class="border border-white text-[20px] text-white bg-[url('/pictures/menus/menu_bg_gradient.png')] flex">
                                <Link href="/menu" class="px-6 py-2 hover:text-yellow-200 border-l border-white">Menukaart</Link>
                                <Link href="/news" class="px-6 py-2 hover:text-yellow-200 border-l border-white">Nieuws</Link>
                                <Link href="/contact" class="px-6 py-2 hover:text-yellow-200 border-l border-white">Contact</Link>
                                <Link href="/takeaway" class="px-6 py-2 hover:text-yellow-200 border-l border-white">Afhalen</Link>
                            </div>
                        </div>

                        <slot />

                        <div class="mt-8 mb-4">
                            <Link href="/contact" class="text-yellow-400 hover:underline">Naar Contact</Link>
                        </div>
                    </td>

                    <td class="w-[25px]"></td>
                    <td class="w-[25px]"></td>
                    <td class="w-[25px] border-r-4 border-l-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>

                <tr class="h-[25px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-r-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px]"></td>
                    <td></td>
                    <td class="w-[25px]"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-t-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>
                <tr class="h-[25px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-l-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-t-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>
                <tr class="h-[25px] bg-red-600">
                    <td class="w-[7px]"></td>
                    <td class="w-[25px] border-l-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-yellow-400"></td>
                    <td class="border-t-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-l-4 border-yellow-400"></td>
                    <td class="w-[25px] border-l-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[25px] border-r-4 border-b-4 border-yellow-400"></td>
                    <td class="w-[7px]"></td>
                </tr>
                <tr class="h-[7px] bg-red-600"><td colspan="9"></td></tr>
            </tbody>
        </table>
    </div>
</template>

<style scoped>

</style>

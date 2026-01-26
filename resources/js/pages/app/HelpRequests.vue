<script setup lang="ts">
    import { ref, onMounted, onUnmounted } from 'vue';
    import AppLayout from "@/pages/app/AppLayout.vue";
    import axios from 'axios';

    interface HelpRequest {
        id: number;
        table_id: number;
        created_at: string;
        status: string;
        table?: {
            id: number;
        };
    }

    const requests = ref<HelpRequest[]>([]);
    let pollInterval: ReturnType<typeof setInterval> | null = null;

    const fetchRequests = async () => {
        try {
            const response = await axios.get('/help/open-requests');
            requests.value = response.data;
        } catch (error) {
            console.error("Error fetching requests:", error);
        }
    };

    const resolveRequest = async (id: number) => {
        const previousRequests = [...requests.value];
        requests.value = requests.value.filter(req => req.id !== id);

        try {
            await axios.post(`/help/resolve/${id}`);
        } catch (error) {
            console.error("Failed to resolve:", error);
            requests.value = previousRequests;
            alert("Er ging iets mis bij het afmelden.");
        }
    };

    onMounted(() => {
        fetchRequests();
        pollInterval = setInterval(fetchRequests, 5000);
    });

    onUnmounted(() => {
        if (pollInterval) clearInterval(pollInterval);
    });

    const formatTime = (dateString: string) => {
        const date = new Date(dateString);
        return date.toLocaleTimeString('nl-NL', { hour: '2-digit', minute: '2-digit' });
    };
</script>

<template>
    <AppLayout>
        <div class="p-6 max-w-7xl mx-auto h-screen flex flex-col">
            <div class="flex justify-between items-center mb-8 border-b pb-4">
                <h1 class="text-3xl font-bold text-gray-800">
                    Hulpvragen
                </h1>
            </div>

            <div v-if="requests.length === 0" class="flex-grow flex flex-col items-center justify-center text-gray-400 opacity-60">
                <p class="text-xl">Geen openstaande hulpvragen...</p>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="req in requests"
                    :key="req.id"
                    class="bg-white shadow-lg rounded-lg p-6 flex flex-col"
                >
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <h2 class="text-2xl font-bold text-gray-800">
                                Tafel {{ req.table_id }}
                            </h2>
                        </div>
                        <p class="text-gray-500 mb-6 flex items-center gap-2">
                            Gevraagd om: <span class="text-gray-800">{{ formatTime(req.created_at) }}</span>
                        </p>
                    </div>

                    <button
                        @click="resolveRequest(req.id)"
                        class="py-4 bg-blue-500 hover:bg-blue-600 text-white font-bold rounded justify-center"
                    >
                        Afmelden
                    </button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>

</style>

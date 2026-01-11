<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Form, useForm } from "@inertiajs/vue3";
import AppLayout from "@/pages/app/AppLayout.vue";

defineProps<{
    status?: string;
    canResetPassword?: boolean;
}>();

const form = useForm({
    id: '',
    password: '',
});

const submit = () => {
    form.post('/login', {
        onFinish: () => {
            form.reset('password');
        },
    });
};
</script>

<template>
    <AppLayout>
        <div class="w-[310px] mt-[100px] mx-auto border border-gray-500 rounded-[20px] p-[30px] text-center bg-white">
            <div v-if="status" class="mb-4 text-sm font-medium text-green-600">
                {{ status }}
            </div>

            <div v-if="Object.keys(form.errors).length > 0" class="mb-4 text-red-600 font-bold text-sm">
                {{ form.errors.id || form.errors.password || 'Onbekende combinatie medewerker nummer en wachtwoord' }}
            </div>

            <form @submit.prevent="submit">
                <input
                    id="id"
                    type="text"
                    inputmode="numeric"
                    v-model="form.id"
                    class="w-full m-[2px] p-2 border border-gray-400 rounded"
                    placeholder="Medewerker Nummer"
                    required
                    autofocus
                />

                <input
                    id="password"
                    type="password"
                    v-model="form.password"
                    class="w-full m-[2px] p-2 border border-gray-400 rounded"
                    placeholder="Wachtwoord"
                    required
                />

                <button
                    type="submit"
                    class="w-[60%] mt-4 py-1 bg-gray-200 border border-gray-400 rounded hover:bg-gray-300 cursor-pointer"
                    :disabled="form.processing"
                >
                    Inloggen
                </button>

            </form>
        </div>
    </AppLayout>
</template>

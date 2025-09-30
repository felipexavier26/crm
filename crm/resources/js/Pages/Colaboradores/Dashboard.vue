<script setup>
import { ref, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    contratados: Number,
    demitidos: Number,
    total: Number,
});

const total = ref(0);

onMounted(() => {
    const duration = 1000;
    const steps = 30;
    const increment = props.total / steps;
    let count = 0;

    const interval = setInterval(() => {
        count += increment;
        total.value = Math.floor(count);

        if (count >= props.total) {
            total.value = props.total;
            clearInterval(interval);
        }
    }, duration / steps);
});
</script>

<template>
    <div>

        <Head title="Dashboard" />

        <AuthenticatedLayout>
            <template #header>
                <h2 class="text-xl font-semibold text-gray-800">
                    Dashboard de colaboradores
                </h2>
            </template>

            <div class="px-0 py-0">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Card: contratados -->
                    <Link :href="route('colaboradores.contratados')"
                        class="block hover:scale-[1.02] transition-transform duration-200">
                    <div
                        class="bg-white rounded-xl shadow-md p-6 text-center min-h-[230px] flex flex-col justify-between">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 text-left">
                            Colaboradores contratados
                        </h3>
                        <div class="flex justify-between items-center px-4">
                            <p class="text-4xl font-bold text-black">{{ props.contratados }}</p>
                            <span class="text-sm text-gray-950 mt-1 block bg-lime-600 p-1 rounded-xl">Este mês</span>
                        </div>
                    </div>
                    </Link>

                    <!-- Card: Demitidos -->
                    <Link :href="route('colaboradores.demitidos')"
                        class="block hover:scale-[1.02] transition-transform duration-200">
                    <div
                        class="bg-white rounded-xl shadow-md p-6 text-center min-h-[230px] flex flex-col justify-between">
                        <h3 class="text-lg font-semibold text-gray-700 mb-2 text-left">
                            Colaboradores demitidos
                        </h3>
                        <div class="flex justify-between items-center px-4">
                            <p class="text-4xl font-bold text-black">{{ props.demitidos }}</p>
                            <span class="text-sm text-gray-950 mt-1 block bg-lime-600 p-1 rounded-xl">Este mês</span>
                        </div>
                    </div>
                    </Link>

                    <!-- Card: Total -->
                    <Link href="/colaboradores" class="block hover:scale-[1.02] transition-transform">
                    <div
                        class="bg-white rounded-xl shadow-md p-6 text-center min-h-[230px] flex flex-col justify-between">
                        <h3 class="text-lg font-semibold text-gray-700 mb-2 text-left">
                            Total de colaboradores
                        </h3>
                        <div class="flex justify-between items-center px-4">
                            <p class="text-4xl font-bold text-black">{{ total }}</p>
                        </div>
                    </div>
                    </Link>

                </div>
            </div>
        </AuthenticatedLayout>
    </div>
</template>
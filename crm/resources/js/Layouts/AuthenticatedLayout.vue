<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { router, Link } from '@inertiajs/vue3';
import { Squares2X2Icon, UsersIcon } from '@heroicons/vue/24/outline';
import { useLogout } from '@/Composables/useLogout';

const { confirmarLogout } = useLogout();
</script>

<template>
  <div class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between">
      <div>
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 border-b">
          <Link :href="route('dashboard')">
          <p class="font-bold">Minha empresa</p>
          </Link>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 px-4 space-y-2">
          <Link :href="route('dashboard')"
            class="flex items-center gap-2 px-4 py-2 rounded-full text-gray-700 hover:bg-blue-600 transition duration-200"
            :class="{ 'bg-blue-700 font-semibold text-white': route().current('dashboard') }">
          <Squares2X2Icon class="w-5 h-5" />
          Início
          </Link>

          <Link :href="route('colaboradores.index')"
            class="flex items-center gap-2 px-4 py-2 rounded-full text-gray-700 hover:bg-blue-600 transition duration-200"
            :class="{ 'bg-blue-700 font-semibold text-white': route().current('colaboradores.index') }">
          <UsersIcon class="w-5 h-5" />
          Colaboradores
          </Link>
        </nav>
      </div>

      <!-- Logout -->
      <div class="px-4 py-6">
        <button @click="confirmarLogout"
          class="w-full text-center block px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
          Sair
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
      <header class="bg-white shadow px-6 py-4">
        <h2 class="text-xl font-semibold text-gray-800">
          <slot name="header" />
        </h2>
        <p class="text-sm text-gray-500">Acompanhe os números da sua empresa</p>
      </header>

      <!-- Page Content -->
      <main class="flex-1 px-6 py-8">
        <slot />
      </main>
    </div>
  </div>
</template>
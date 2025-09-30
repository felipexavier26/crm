<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<template>
  <div class="flex min-h-screen">
    <div class="flex w-1/2 items-center bg-gray-100">
        <div class="mb-8 flex justify-center">
          <Link href="/">
            <!-- <ApplicationLogo class="h-14 w-14 text-gray-500" /> -->
          </Link>
        </div>
        <slot />
    </div>

    <div
      class="hidden w-1/2 items-center bg-gradient-to-br from-blue-600 to-blue-800 p-12 text-white md:flex"
    >
      <div class="max-w-md">
        <h1 class="mb-6 text-4xl font-bold leading-tight">
          CRM <br />
          <span class="text-blue-200">Laravel + Inertia + Vue</span>
        </h1>
        <p class="text-lg leading-relaxed text-blue-100">
          Organize seus colaboradores e otimize operações com praticidade. <br />
          Tudo em um só lugar, com alto desempenho e segurança para o seu negócio.
        </p>
      </div>
    </div>
  </div>
</template>

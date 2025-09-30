<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { CadastroColaborador } from '@/Pages/Colaboradores/CadastroColaborador.js';
import { RemoverColaborador } from '@/Pages/Colaboradores/RemoverColaborador.js';
import { EditarColaborador } from '@/Pages/Colaboradores/EditarColaborador.js';

const props = defineProps({
  colaboradores: Object,
  filtros: Object,
});

const busca = ref(props.filtros?.busca ?? '');

function filtrarPorBusca() {
  router.get(route('colaboradores.index'), {
    busca: busca.value,
  }, { preserveState: true });
}
</script>

<template>
  <div>
    <Head title="Colaboradores" />

    <AuthenticatedLayout>
      <template #header>
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-xl font-semibold text-gray-800">Colaboradores</h2>
          <button @click="CadastroColaborador"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Cadastrar colaborador
          </button>
        </div>
      </template>

      <!-- Campo de busca -->
      <div class="px-6 py-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Buscar por nome</label>
        <input
          type="text"
          v-model="busca"
          @input="filtrarPorBusca"
          placeholder="Digite o nome"
          class="border rounded px-3 py-2 w-64"
        />
      </div>

      <!-- Tabela -->
      <div class="px-0 py-0">
        <div class="overflow-x-auto bg-white rounded-xl shadow-md border border-gray-200">
          <table class="min-w-full table-auto">
            <thead class="bg-gray-100 text-gray-700 text-left">
              <tr>
                <th class="px-6 py-3">Nome</th>
                <th class="px-6 py-3">Telefone</th>
                <th class="px-6 py-3">Email</th>
                <th class="px-6 py-3">Criado em</th>
                <th class="px-6 py-3 text-center">Editar</th>
                <th class="px-6 py-3 text-center">Remover</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="colaborador in props.colaboradores.data" :key="colaborador.id" class="border-t">
                <td class="px-6 py-4">{{ colaborador.name }}</td>
                <td class="px-6 py-4">{{ colaborador.phone }}</td>
                <td class="px-6 py-4">{{ colaborador.email }}</td>
                <td class="px-6 py-4">{{ new Date(colaborador.created_at).toLocaleDateString() }}</td>
                <td class="px-6 py-4">
                  <div class="flex justify-center">
                    <button @click="EditarColaborador(colaborador)"
                      class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15.232 5.232l3.536 3.536M9 13l6.536-6.536a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-1.414.586H9v-2.414a2 2 0 01.586-1.414z" />
                      </svg>
                    </button>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex justify-center">
                    <button @click="RemoverColaborador(colaborador.id)"
                      class="flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Paginação -->
          <div class="flex justify-between items-center px-6 py-4 text-sm text-gray-600">
            <span>
              Mostrando {{ props.colaboradores.from }} a {{ props.colaboradores.to }} de {{ props.colaboradores.total }}
            </span>
            <div class="space-x-2">
              <button :disabled="!props.colaboradores.prev_page_url"
                @click="router.get(props.colaboradores.prev_page_url)"
                class="px-3 py-1 rounded"
                :class="props.colaboradores.prev_page_url ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-500'">
                « Anterior
              </button>
              <button :disabled="!props.colaboradores.next_page_url"
                @click="router.get(props.colaboradores.next_page_url)"
                class="px-3 py-1 rounded"
                :class="props.colaboradores.next_page_url ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-500'">
                Próximo »
              </button>
            </div>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  </div>
</template>
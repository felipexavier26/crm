<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
  colaboradores: Object,
  filtros: Object,
});

const meses = [
  'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
  'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
];

const mesAtual = new Date().getMonth() + 1;
const mesSelecionado = ref(props.filtros.mes ?? mesAtual);

function filtrarPorMes() {
  router.get(route('colaboradores.demitidos'), {
    mes: mesSelecionado.value,
    busca: busca.value,
  }, { preserveState: true });
}

function filtrarPorBusca() {
  router.get(route('colaboradores.demitidos'), {
    mes: mesSelecionado.value,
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
          <h2 class="text-xl font-semibold text-gray-800">Colaboradores demitidos</h2>
        </div>
      </template>

      <!-- Filtros -->
      <div class="flex items-center justify-between px-2 mb-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Filtrar por mês de demissão</label>
          <select v-model="mesSelecionado" @change="filtrarPorMes" class="border rounded px-3 py-2 w-48">
            <option v-for="(mes, index) in meses" :key="index" :value="index + 1">
              {{ mes }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Buscar por nome</label>
          <input
            type="text"
            v-model="busca"
            @input="filtrarPorBusca"
            placeholder="Digite o nome"
            class="border rounded px-3 py-2 w-64"
          />
        </div>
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
                <th class="px-6 py-3">Demitido em</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="colaborador in props.colaboradores.data" :key="colaborador.id" class="border-t">
                <td class="px-6 py-4">{{ colaborador.name }}</td>
                <td class="px-6 py-4">{{ colaborador.phone }}</td>
                <td class="px-6 py-4">{{ colaborador.email }}</td>
                <td class="px-6 py-4">{{ new Date(colaborador.created_at).toLocaleDateString() }}</td>
                <td class="px-6 py-4">{{ new Date(colaborador.deleted_at).toLocaleDateString() }}</td>
              </tr>
            </tbody>
          </table>

          <!-- Paginação -->
          <div class="flex justify-between items-center px-6 py-4 text-sm text-gray-600">
            <span>
              Mostrando {{ props.colaboradores.from }} a {{ props.colaboradores.to }} de {{ props.colaboradores.total }}
            </span>
            <div class="space-x-2">
              <button
                :disabled="!props.colaboradores.prev_page_url"
                @click="router.get(props.colaboradores.prev_page_url)"
                class="px-3 py-1 rounded"
                :class="props.colaboradores.prev_page_url ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-500'"
              >
                « Anterior
              </button>
              <button
                :disabled="!props.colaboradores.next_page_url"
                @click="router.get(props.colaboradores.next_page_url)"
                class="px-3 py-1 rounded"
                :class="props.colaboradores.next_page_url ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-500'"
              >
                Próximo »
              </button>
            </div>
          </div>
        </div>
      </div>
    </AuthenticatedLayout>
  </div>
</template>
<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const form = useForm({
  tax_id: '',
  password: '',
});

// Máscara visual de CNPJ
const formatCNPJ = (value) => {
  const digits = value.replace(/\D/g, '').slice(0, 14);

  return digits
    .replace(/^(\d{2})(\d)/, '$1.$2')
    .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
    .replace(/^(\d{2})\.(\d{3})\.(\d{3})(\d)/, '$1.$2.$3/$4')
    .replace(/^(\d{2})\.(\d{3})\.(\d{3})\/(\d{4})(\d)/, '$1.$2.$3/$4-$5');
};

// Validação de formato
const isValidCNPJFormat = (cnpj) => {
  const regex = /^\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}$/;
  return regex.test(cnpj);
};

const submit = () => {
  if (!isValidCNPJFormat(form.tax_id)) {
    Swal.fire({
      icon: 'error',
      title: 'CNPJ inválido',
      text: 'O formato deve ser 00.000.000/0000-00',
    });
    return;
  }

  form.post(route('login'), {
    onFinish: () => {
      form.reset('password');

      if (form.hasErrors) {
        Swal.fire({
          icon: 'error',
          title: 'Erro ao fazer login',
          text: form.errors.tax_id || 'Verifique seus dados e tente novamente.',
        });
      }
    },
    onSuccess: () => {
      Swal.fire({
        icon: 'success',
        title: 'Login realizado com sucesso!',
        showConfirmButton: false,
        timer: 2000,
      });
    },
  });
};
</script>

<template>
  <GuestLayout>
    <Head title="Login" />

    <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-2xl shadow-md mx-auto">
      <h2 class="text-2xl font-bold text-gray-900 text-center">
        Faça login para gerenciar sua empresa
      </h2>
      <p class="text-sm text-gray-500 text-center">
        Visualize todos os seus colaboradores com performance e segurança
      </p>

      <form @submit.prevent="submit" class="mt-6 space-y-4">
        <!-- CNPJ -->
        <div>
          <InputLabel for="tax_id" value="CNPJ" />
          <TextInput
            id="tax_id"
            type="text"
            v-model="form.tax_id"
            placeholder="00.000.000/0000-00"
            class="mt-1 block w-full"
            required
            autofocus
            @input="form.tax_id = formatCNPJ(form.tax_id)"
          />
          <InputError class="mt-2" :message="form.errors.tax_id" />
        </div>

        <!-- Senha -->
        <div>
          <InputLabel for="password" value="Senha" />
          <TextInput
            id="password"
            type="password"
            v-model="form.password"
            class="mt-1 block w-full"
            required
            autocomplete="current-password"
            placeholder="********"
          />
          <InputError class="mt-2" :message="form.errors.password" />
        </div>

        <!-- Botão -->
        <div class="pt-4">
          <PrimaryButton
            class="w-full justify-center bg-gradient-to-br from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white border border-white rounded-xl h-11 transition duration-300 ease-in-out hover:shadow-md hover:scale-105 transform"
            :class="{ 'opacity-25': form.processing }"
            :disabled="form.processing"
          >
            Entrar
          </PrimaryButton>
        </div>
      </form>

      <p class="text-center text-sm text-gray-500">
        <span class="block mb-7">Não tem login?</span>
        <Link
          :href="route('register')"
          class="block w-60 mx-auto text-center text-sm text-white bg-gradient-to-br from-blue-600 to-blue-800 border border-white rounded-xl p-4 transition duration-300 ease-in-out hover:shadow-md hover:scale-105 transform"
        >
          Registre-se agora
        </Link>
      </p>
    </div>
  </GuestLayout>
</template>
<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

const form = useForm({
    name: '',
    email: '',
    tax_id: '',
    trade_name: '',
    legal_name: '',
    password: '',
    password_confirmation: '',
});

const formatCNPJ = (value) => {
    const digits = value.replace(/\D/g, '').slice(0, 14);

    return digits
        .replace(/^(\d{2})(\d)/, '$1.$2')
        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
        .replace(/^(\d{2})\.(\d{3})\.(\d{3})(\d)/, '$1.$2.$3/$4')
        .replace(/^(\d{2})\.(\d{3})\.(\d{3})\/(\d{4})(\d)/, '$1.$2.$3/$4-$5');
};

const submit = () => {
    form.post(route('register'), {
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: 'Cadastro realizado com sucesso!',
                showConfirmButton: false,
                timer: 2000,
            });
        },
        onFinish: () => {
            form.reset('password', 'password_confirmation');

            if (form.hasErrors) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erro ao cadastrar',
                    text: Object.values(form.errors)[0] || 'Verifique os campos e tente novamente.',
                });
            }
        },
    });
};
</script>


<template>
    <GuestLayout>

        <Head title="Registre sua empresa" />

        <div class="flex w-full items-center justify-center">
            <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-2xl shadow-md">
                <h2 class="text-2xl font-bold text-gray-900 text-center">
                    Registre sua empresa
                </h2>
                <p class="text-sm text-gray-500 text-center">
                    Gerencie colaboradores com segurança e eficiência
                </p>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Nome -->
                    <div>
                        <InputLabel for="name" value="Gerencia" />
                        <TextInput id="name" type="text" v-model="form.name" placeholder="Gerencia" class="mt-1 block w-full" required />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <!-- Email -->
                    <div>
                        <InputLabel for="email" value="Email Cooperativa" />
                        <TextInput id="email" type="email" v-model="form.email" placeholder="Email Cooperativa" class="mt-1 block w-full" required />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <!-- Tax ID -->
                    <div>
                        <InputLabel for="tax_id" value="CNPJ" />
                        <TextInput id="tax_id" type="text" v-model="form.tax_id" placeholder="00.000.000/0000-00"
                            class="mt-1 block w-full" required @input="form.tax_id = formatCNPJ(form.tax_id)" />
                        <InputError class="mt-2" :message="form.errors.tax_id" />
                    </div>

                    <!-- Senha -->
                    <div>
                        <InputLabel for="password" value="Senha" />
                        <TextInput id="password" type="password" v-model="form.password" class="mt-1 block w-full"
                            required autocomplete="new-password" placeholder="********" />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <!-- Confirmar Senha -->
                    <div>
                        <InputLabel for="password_confirmation" value="Confirmar Senha" />
                        <TextInput id="password_confirmation" type="password" v-model="form.password_confirmation"
                            class="mt-1 block w-full" required autocomplete="new-password" placeholder="********" />
                        <InputError class="mt-2" :message="form.errors.password_confirmation" />
                    </div>

                    <!-- Trade Name -->
                    <div>
                        <InputLabel for="trade_name" value="Nome Fantasia" />
                        <TextInput id="trade_name" type="text" v-model="form.trade_name" class="mt-1 block w-full"
                            required placeholder="Nome Fantasia" />
                        <InputError class="mt-2" :message="form.errors.trade_name" />
                    </div>

                    <!-- Legal Name -->
                    <div>
                        <InputLabel for="legal_name" value="Razão Social" />
                        <TextInput id="legal_name" type="text" v-model="form.legal_name" class="mt-1 block w-full"
                            required placeholder="Razão Social" />
                        <InputError class="mt-2" :message="form.errors.legal_name" />
                    </div>

                    <!-- Botão -->
                    <div class="pt-4">
                        <PrimaryButton
                            class="w-full justify-center bg-gradient-to-br from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white border border-white rounded-xl h-11 transition duration-300 ease-in-out hover:shadow-md hover:scale-105 transform"
                            :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            Registrar
                        </PrimaryButton>
                    </div>
                </form>

                <p
                    class="w-60 mx-auto text-center text-sm text-white bg-gradient-to-br from-blue-600 to-blue-800 border border-white rounded-xl p-4 transition duration-300 ease-in-out hover:shadow-md hover:scale-105">
                    <Link :href="route('login')" class="text-white font-semibold">
                    Voltar para login
                    </Link>
                </p>
            </div>
        </div>
    </GuestLayout>
</template>
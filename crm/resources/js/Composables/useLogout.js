// resources/js/Composables/useLogout.js
import Swal from 'sweetalert2';
import { router } from '@inertiajs/vue3';

export function useLogout() {
  function confirmarLogout() {
    Swal.fire({
      title: 'Deseja realmente sair?',
      text: 'Você será desconectado da sua conta.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Sim, sair',
      cancelButtonText: 'Cancelar',
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
    }).then((result) => {
      if (result.isConfirmed) {
        router.post(route('logout'));
      }
    });
  }

  return { confirmarLogout };
}
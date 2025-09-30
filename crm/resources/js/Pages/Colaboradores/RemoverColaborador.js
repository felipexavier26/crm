import Swal from 'sweetalert2';
import { router } from '@inertiajs/vue3';

export function RemoverColaborador(id) {
  Swal.fire({
    html: `
      <div style="text-align: center;">
        <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 12px;">Tem certeza?</h3>
        <p style="margin-bottom: 16px;">Tem certeza que deseja remover esse colaborador?</p>
      </div>
    `,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Sim, remover!',
    cancelButtonText: 'Cancelar',
    reverseButtons: true,
    buttonsStyling: false,
    customClass: {
      popup: 'rounded-xl',
      actions: 'flex justify-end gap-6 mt-4',
      confirmButton: 'bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition',
      cancelButton: 'bg-transparent border border-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-100 transition',
    },
    didOpen: () => {
      const popup = document.querySelector('.swal2-popup');
      if (popup) popup.style.borderRadius = '12px';
    },
  }).then((result) => {
    if (result.isConfirmed) {
      router.delete(`/colaboradores/${id}`, {
        onSuccess: () => {
          Swal.fire({
            icon: 'success',
            title: 'Removido!',
            text: 'O colaborador foi removido com sucesso.',
            confirmButtonColor: '#16a34a',
          });
        },
        onError: () => {
          Swal.fire({
            icon: 'error',
            title: 'Erro!',
            text: 'Houve um problema ao remover o colaborador.',
            confirmButtonColor: '#d33',
          });
        },
      });
    }
  });
}
import Inputmask from 'inputmask';
import Swal from 'sweetalert2';
import { router } from '@inertiajs/vue3';

export function EditarColaborador(colaborador) {
  Swal.fire({
    title: '<h3 style="font-size: 18px; margin: 0; text-align:left; font-weight: bold;">Editar colaborador</h3>',
    html: `
      <div style="display: flex; flex-direction: column; gap: 12px; text-align: left;">
        <div>
          <label style="font-weight: 600; display: block; margin-bottom: 4px;">Nome</label>
          <input id="name" value="${colaborador.name}" style="width: 100%; border-radius: 10px; border:1px solid #ccc; padding: 8px;">
        </div>
        <div>
          <label style="font-weight: 600; display: block; margin-bottom: 4px;">Telefone</label>
          <input id="phone" value="${colaborador.phone}" style="width: 100%; border-radius: 10px; border:1px solid #ccc; padding: 8px;">
        </div>
        <div>
          <label style="font-weight: 600; display: block; margin-bottom: 4px;">Email</label>
          <input id="email" value="${colaborador.email}" style="width: 100%; border-radius: 10px; border:1px solid #ccc; padding: 8px;">
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Atualizar',
    cancelButtonText: 'Cancelar',
    reverseButtons: true,
    buttonsStyling: false,
    customClass: {
      popup: 'rounded-xl',
      actions: 'flex justify-end gap-6 mt-4',
      confirmButton: 'bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition',
      cancelButton: 'bg-transparent border border-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-100 transition',
    },
    didOpen: () => {
      document.querySelector('.swal2-popup').style.borderRadius = '12px';

      // Aplica a máscara de telefone
      const phoneInput = document.getElementById('phone');
      Inputmask({ mask: '(99) 99999-9999' }).mask(phoneInput);
    },
    preConfirm: () => {
      const name = document.getElementById('name').value;
      const phone = document.getElementById('phone').value;
      const email = document.getElementById('email').value;

      if (!name || !phone || !email) {
        Swal.showValidationMessage('Preencha todos os campos');
        return false;
      }

      return { name, phone, email };
    },
  }).then((result) => {
    if (result.isConfirmed) {
      const { name, phone, email } = result.value;

      router.put(`/colaboradores/${colaborador.id}`, { name, phone, email }, {
        onSuccess: () => {
          Swal.fire({
            icon: 'success',
            title: 'Atualizado!',
            text: 'Colaborador atualizado com sucesso.',
            confirmButtonColor: '#16a34a',
          });
        },
        onError: (errors) => {
          const mensagens = Object.values(errors)
            .map(msg => `<li>${msg}</li>`)
            .join('');

          Swal.fire({
            icon: 'error',
            title: 'Erro!',
            html: `<ul style="text-align:left; padding-left: 20px;">${mensagens}</ul>`,
            confirmButtonColor: '#d33',
          });
        }
      });
    }
  });
}
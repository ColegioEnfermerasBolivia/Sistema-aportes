import './bootstrap';
import 'virtual:svg-icons-register';
import './dashboard';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.css';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Swal = Swal;
window.Chart = Chart;

Alpine.start();

const flashAlerts = document.getElementById('flash-alerts');

if (flashAlerts) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3500,
        timerProgressBar: true,
    });

    const { success, error, warning } = flashAlerts.dataset;

    if (success) Toast.fire({ icon: 'success', title: success });
    if (error) Toast.fire({ icon: 'error', title: error });
    if (warning) Toast.fire({ icon: 'warning', title: warning });

    const validationErrors = JSON.parse(
        flashAlerts.dataset.validationErrors ?? '[]'
    );

    if (validationErrors.length > 0) {
        const errorList = document.createElement('ul');
        errorList.style.textAlign = 'left';

        validationErrors.forEach((message) => {
            const item = document.createElement('li');
            item.textContent = message;
            errorList.appendChild(item);
        });

        Swal.fire({
            icon: 'error',
            title: 'Revisa los datos',
            html: errorList,
        });
    }
}

document.getElementById('forgot-password')?.addEventListener('click', (event) => {
    event.preventDefault();

    Swal.fire({
        icon: 'info',
        title: '¿Olvidaste tu contraseña?',
        text: 'Comunícate con el administrador.',
        confirmButtonText: 'Aceptar',
    });
});

const loginErrorAlert = document.getElementById('login-error-alert');

if (loginErrorAlert?.dataset.active === '1') {
    Swal.fire({
        icon: 'error',
        title: 'Credenciales incorrectas',
        text: 'Verifica tu usuario y contraseña e inténtalo nuevamente.',
        confirmButtonText: 'Aceptar',
    });
}

document.addEventListener('submit', async (e) => {
    const form = e.target;

    if (!form.dataset.confirmText) return;
    if (form.dataset.confirmed === '1') return;

    e.preventDefault();

    const resultado = await Swal.fire({
        icon: 'question',
        title: form.dataset.confirmTitle ?? '¿Estás seguro?',
        text: form.dataset.confirmText,
        showCancelButton: true,
        confirmButtonText: form.dataset.confirmButton ?? 'Sí, continuar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
    });

    if (resultado.isConfirmed) {
        form.dataset.confirmed = '1';
        form.submit();
    }
});
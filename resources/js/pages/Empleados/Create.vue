<script setup>
import { useForm } from '@inertiajs/vue3';
import EmpleadoForm from '../../Components/EmpleadoForm.vue';
import Toast from '../../toast.js';

defineProps({
    cargos: Array,
    niveles: Array
});

const form = useForm({
    nombre: '',
    primer_apellido: '',
    segundo_apellido: '',
    email: '',
    IDcargo: '',
    IDnivel: '',
    fecha_contratacion: '',
    foto: null
});

function guardar() {
    form.post('/empleados',{
onSuccess: () => {
        Toast.fire({
                icon: 'success',
                title: 'Empleado registrado correctamente'
            });
     },
     onError: () => {
            Toast.fire({
                icon: 'error',
                title: 'Error al registrar empleado',
                text: 'Revisa los campos del formulario.'
            });
        }
    })
};

</script>

<template>
    <div class="max-w-2x1 mx-auto p-12">
        <h1>Registrar empleado</h1>

        <div class="bg-white border rounded-lg shadow-sm p-6">
            <EmpleadoForm
                :form="form"
                :cargos="cargos"
                :niveles="niveles"
                @submit="guardar"
            />
        </div>

    </div>
</template>
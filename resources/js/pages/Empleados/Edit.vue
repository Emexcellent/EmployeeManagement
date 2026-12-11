<script setup>
import { useForm } from '@inertiajs/vue3';
import EmpleadoForm from '../../Components/EmpleadoForm.vue';
import Toast from '../../toast.js';

const props = defineProps({
    empleado: Object,
    cargos: Array,
    niveles: Array
});

const form = useForm({
    nombre: props.empleado.nombre,
    primer_apellido: props.empleado.primer_apellido,
    segundo_apellido: props.empleado.segundo_apellido,
    email: props.empleado.email,
    IDcargo: props.empleado.IDcargo,
    IDnivel: props.empleado.IDnivel,
    fecha_contratacion: props.empleado.fecha_contratacion,
    foto: null,
    _method: 'PUT'
});

function actualizar() {
    form.post(`/empleados/${props.empleado.IDempleado}`, {
        forceFormData: true,

        onSuccess: () => {
            Toast.fire({
                icon: 'success',
                title: 'Empleado actualizado correctamente'
            });
        },

        onError: () => {
            Toast.fire({
                icon: 'error',
                title: 'Error al actualizar empleado'
            });
        }
    });
}
</script>

<template>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-1">
            Editar empleado
        </h1>

        <div v-if="empleado.foto" class="mb-6">
            <p>Fotografía actual:</p>

            <img
                :src="'/storage/' + empleado.foto"
                alt="Fotografía del empleado"
                class="w-24 h-24 object-cover rounded-lg border"
            >
        </div>

        <EmpleadoForm
            :form="form"
            :cargos="cargos"
            :niveles="niveles"
            @submit="actualizar"
        />
    </div>
</template>
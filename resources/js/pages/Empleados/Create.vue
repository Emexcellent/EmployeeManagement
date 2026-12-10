<script setup>
import { useForm } from '@inertiajs/vue3';
import EmpleadoForm from '../../Components/EmpleadoForm.vue';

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
    form.post('/empleados');
}
</script>

<template>
    <div>
        <h1>Registrar empleado</h1>

        <EmpleadoForm
            :form="form"
            :cargos="cargos"
            :niveles="niveles"
            @submit="guardar"
        />
    </div>
</template>
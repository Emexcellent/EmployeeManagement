<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
   form: Object,
   cargos: Array,
   niveles: Array, 
});



const emit = defineEmits(['submit']);

function enviar () {
    props.form.clearErrors('foto');

    const foto = props.form.foto;

    if(foto) {
        const formatos =[
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!formatos.includes(foto.type)){
            props.form.setError('foto', 'Formato de imagen no válido.');
            return;
        }
        console.log(foto.size)
        if (foto.size > 2000000) {
            props.form.setError('foto', 'La imagen no debe superar los 2 MB.');
            return;
        }

        

        
    }
    emit('submit');
}
</script>


<template>

   
    <form @submit.prevent="enviar">

        <div>
            <label>Nombre</label>
            <input type="text" v-model="form.nombre"
                required maxlength="255">

            <small>{{ form.errors.nombre }}</small>
        </div>

        <div>
            <label>Primer apellido</label>
            <input type="text" v-model="form.primer_apellido"
                required maxlength="255">

            <small>{{ form.errors.primer_apellido }}</small>
        </div>

        <div>
            <label>Segundo apellido</label>
            <input type="text" v-model="form.segundo_apellido"
                required maxlength="255">

            <small>{{ form.errors.segundo_apellido }}</small>
        </div>

        <div>
            <label>Correo electrónico</label>
            <input type="email" v-model="form.email"
                required maxlength="255">

            <small>{{ form.errors.email }}</small>
        </div>

        <div>
            <label>Cargo</label>

            <select v-model="form.IDcargo" required>
                <option value="" disabled>Selecciona un cargo</option>

                <option v-for="cargo in cargos"
                    :key="cargo.IDcargo"
                    :value="cargo.IDcargo">

                    {{ cargo.nombre_cargo }}
                </option>
            </select>

            <small>{{ form.errors.IDcargo }}</small>
        </div>

        <div>
            <label>Nivel salarial</label>

            <select v-model="form.IDnivel" required>
                <option value="" disabled>Selecciona un nivel</option>

                <option v-for="nivel in niveles"
                    :key="nivel.IDnivel"
                    :value="nivel.IDnivel">

                    Nivel {{ nivel.IDnivel }} - ${{ nivel.salario }}
                </option>
            </select>

            <small>{{ form.errors.IDnivel }}</small>
        </div>

        <div>
            <label>Fecha de contratación</label>

            <input type="date"
                v-model="form.fecha_contratacion" required>

            <small>{{ form.errors.fecha_contratacion }}</small>
        </div>

        <div>
            <label>Fotografía</label>

            <input type="file"
                accept="image/jpg,image/jpeg,image/png,image/webp"
                @change="form.foto = $event.target.files[0] || null">

            <small>{{ form.errors.foto }}</small>
        </div>

        <button type="submit" :disabled="form.processing">
            {{ form.processing ? 'Guardando...' : 'Guardar' }}
        </button>

        <Link href="/empleados">
            Cancelar
        </Link>

    </form>
</template>


 <style scoped>
        form {
            @apply w-full;
        }

        form div {
            @apply mb-4;
        }

        label {
            @apply block text-sm font-medium text-slate-700 mb-1;
        }

        input, select {
            @apply w-full border border-slate-300 rounded-lg px-3 py-2;
            @apply focus:outline-none focus:ring-2 focus:ring-blue-500;
        }

        small {
            @apply block text-sm text-red-600 mt-1;
        }

        button {
            @apply bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg mr-4;
            @apply disabled:opacity-50 disabled:cursor-not-allowed;
        }

        a {
            @apply text-slate-600 hover:text-slate-900;
        }
    </style>
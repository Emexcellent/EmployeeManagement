<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    empleados: Object,
    cargos: Array,
    filtros: Object
});

const nombre = ref(props.filtros.nombre ?? '');
const IDcargo = ref(props.filtros.IDcargo ?? '');

function buscar() {
    router.get('/empleados', {
        nombre: nombre.value,
        IDcargo: IDcargo.value
    });
}

function eliminarEmpleado(id) {
    if (confirm('¿Deseas eliminar este empleado?')) {
        router.delete(`/empleados/${id}`, {
            preserveState: false
        });
    }
}
</script>

<template>
    <div class="max-w-screen-2xl mx-auto p-6">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold">
                    Gestión de empleados
                </h1>

            </div>

            <Link href="/empleados/create"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 ">
                + Nuevo empleado
            </Link>
        </div>

        <div class="bg-white shadow-sm border p-4">

            <form @submit.prevent="buscar"
                class="flex flex-wrap items-center gap-3 mb-5">

                <input
                    type="text"
                    v-model="nombre"
                    placeholder="Buscar por nombre"
                    aria-label="Buscar por nombre"
                    maxlength="255"
                    class="border border-slate-300 px-3 py-2"
                >

                <select v-model="IDcargo"
                    aria-label="Filtrar por cargo"
                    class="border border-slate-300 px-3 py-2">

                    <option value="">Todos los cargos</option>

                    <option v-for="cargo in cargos"
                        :key="cargo.IDcargo"
                        :value="cargo.IDcargo">

                        {{ cargo.nombre_cargo }}
                    </option>
                </select>

                <button type="submit"
                    class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2">
                    Buscar
                </button>

                <Link href="/empleados"
                    class="text-slate-500 hover:text-slate-800 px-3 py-2">
                    Limpiar
                </Link>
            </form>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left whitespace-nowrap">

                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-3">Nombre</th>
                            <th class="p-3">Primer apellido</th>
                            <th class="p-3">Segundo apellido</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Cargo</th>
                            <th class="p-3">Salario</th>
                            <th class="p-3">Contratación</th>
                            <th class="p-3">Foto</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">

                        <tr v-for="empleado in empleados.data"
                            :key="empleado.IDempleado"
                          >

                            <td class="p-3 font-medium">
                                {{ empleado.nombre }}
                            </td>

                            <td class="p-3">
                                {{ empleado.primer_apellido }}
                            </td>

                            <td class="p-3">
                                {{ empleado.segundo_apellido }}
                            </td>

                            <td class="p-3">
                                {{ empleado.email }}
                            </td>

                            <td class="p-3">
                                {{ empleado.cargo.nombre_cargo }}
                            </td>

                            <td class="p-3">
                                ${{ empleado.nivel.salario }}
                            </td>

                            <td class="p-3">
                                {{ empleado.fecha_contratacion.split('-').reverse().join('/') }}
                            </td>

                            <td class="p-3">
                                <a v-if="empleado.foto"
                                    :href="'/storage/' + empleado.foto"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-blue-600">
                                    Ver foto
                                </a>

                                <span v-else class="text-slate-400">
                                    Sin foto
                                </span>
                            </td>

                            <td class="p-3">
                                <div class="flex gap-2">

                                    <Link
                                        :href="`/empleados/${empleado.IDempleado}/edit`"
                                        class="bg-blue-50 text-blue-700 hover:bg-blue-100 px-3 py-1">
                                        Editar
                                    </Link>

                                    <button
                                        @click="eliminarEmpleado(empleado.IDempleado)"
                                        class="bg-red-50 text-red-700 hover:bg-red-100 px-3 py-1">
                                        Eliminar
                                    </button>

                                </div>
                            </td>

                        </tr>

                        <tr v-if="empleados.data.length === 0">
                            <td colspan="9"
                                class="p-8 text-center text-slate-500">
                                No se encontraron empleados.
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap justify-between items-center gap-4 mt-5">

                <p class="text-sm text-slate-500">
                    Total de empleados: {{ empleados.total }}
                </p>

                <div class="flex items-center gap-3 text-sm">

                    <Link v-if="empleados.prev_page_url"
                        :href="empleados.prev_page_url"
                        class="border  px-3 py-2 hover:bg-slate-100">
                        Anterior
                    </Link>

                    <span>
                        Página {{ empleados.current_page }}
                        de {{ empleados.last_page }}
                    </span>

                    <Link v-if="empleados.next_page_url"
                        :href="empleados.next_page_url"
                        class="border  px-3 py-2 hover:bg-slate-100">
                        Siguiente
                    </Link>

                </div>
            </div>

        </div>
    </div>
</template>
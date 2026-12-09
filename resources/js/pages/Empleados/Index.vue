<script setup>
import { Link, router } from '@inertiajs/vue3';

    defineProps({
        empleados: Array
    });

    function eliminarEmpleado(id) {
        if (confirm('¿Deseas eliminar este empleado?')) {
            router.delete('/empleados/${id}');
        }
    }

</script>

<template>
    <div>
        <h1>Gestión de empleados</h1>

        <Link href="/empleados/create">
            Nuevo empleado
        </Link>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Primer apellido</th>
                    <th>Segundo apellido</th>
                    <th>Email</th>
                    <th>Cargo</th>
                    <th>Salario</th>
                    <th>Fecha de contratación</th>
                    <th>Foto</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="empleado in empleados"
                    :key="empleado.IDempleado">

                    <td>{{ empleado.nombre }}</td>
                    <td>{{ empleado.primer_apellido }}</td>
                    <td>{{ empleado.segundo_apellido }}</td>
                    <td>{{ empleado.email }}</td>
                    <td>{{ empleado.cargo.nombre_cargo }}</td>
                    <td>${{ empleado.nivel.salario }}</td>
                    <td>{{ empleado.fecha_contratacion }}</td>

                    <td>
                        <a v-if="empleado.foto"
                           :href="'/storage/' + empleado.foto"
                           target="_blank"
                           rel="noopener noreferrer">
                            Ver foto
                        </a>

                        <span v-else>Sin foto</span>
                    </td>

                    <td>
                        <Link :href="`/empleados/${empleado.IDempleado}/edit`">
                            Editar
                        </Link>

                        <button
                            @click="eliminarEmpleado(empleado.IDempleado)">
                            Eliminar
                        </button>
                    </td>
                </tr>

                <tr v-if="empleados.length === 0">
                    <td colspan="9">
                        No hay empleados registrados.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
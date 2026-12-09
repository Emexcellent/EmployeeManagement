<script setup>
import {ref} from 'vue';

const contador = ref(0);
</script>

<template>
    <div>
        <h1>Sistema de Gestión de Empleados</h1>

        <p>Laravel 11 + Vue 3 + Inertia.js + PostgreSQL</p>

        <button @click="contador++">
            Contador: {{ contador }}
        </button>
    </div>
</template>
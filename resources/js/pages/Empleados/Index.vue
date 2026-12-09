<script setup>
    defineProps({
        empleados: Array
    });
</script>

<template>
    <h1>Empleados</h1>

    <pre>{{ empleados }}</pre>
</template>
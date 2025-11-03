<script setup>
import Navbar from '../components/Navbar.vue';
import { defineProps } from 'vue';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';

const props = defineProps([
    'user'
]);

function destroy(id){
    router.delete(`/user/${id}`)
}
function edit(id){
    router.get(`/user/${id}/edit`)
}

</script>


<template>

<div class="user">
    <Navbar></Navbar>
    <p>Nome: {{ user.name }}</p>
    <p>Email: {{ user.email }}</p>
    <p>Ecola: {{ user.escola.nome }}</p>
    <p>Turma: {{ user.turma.turma }}</p>
    <button @click.prevent="destroy(user.id)" class="btn btn-danger">Excluir</button> <br></br><br></br>
    <button @click.prevent="edit(user.id)" class="btn btn-danger">Editar</button> <br></br><br></br>

</div>

</template>

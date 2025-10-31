<script setup>
import { defineProps } from 'vue';
import 'bootstrap/dist/css/bootstrap.min.css'
import Navbar from '../components/Navbar.vue';
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';


const props = defineProps([
    'users'
])


</script>

<template>
    <Navbar/>

    <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Aluno</th>
      <th scope="col">Email</th>
      <th scope="col">Escola</th>
      <th scope="col">Turma</th>
    </tr>
  </thead>
  <tbody>
    <tr v-for="user in users">
      <th scope="row">1</th>
      <td>{{ user.name }}</td>
      <td>{{ user.email }}</td>
      <td>{{ user.escola.nome }}</td>
      <td>{{ user.turma.turma }}</td>
    </tr>
  </tbody>
</table>

                            <Link class="btn btn-primary" style="background: #07486d" as="button"
                                  :href="route('users.create')">
                                Cadastrar
                            </Link>
</template>

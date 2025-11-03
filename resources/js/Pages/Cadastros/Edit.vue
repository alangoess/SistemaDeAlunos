<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import Navbar from '../components/Navbar.vue';

const props = defineProps([
    'user'
])

const form = useForm({
 name: '',
 email: '',
 password: '',
 escola_id: '',
 turma_id: ''
});

function submit(id) {
  router.put(`/user/${id}`, form)
}
</script>

<template>
<Navbar/>
<form @submit.prevent="submit(user.id)">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nome</label>
    <input type="text" class="form-control" v-model="form.name" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Email</label>
    <input type="email" class="form-control" v-model="form.email">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Senha</label>
    <input type="password" class="form-control" v-model="form.password">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Escola</label>
    <input type="text" class="form-control" v-model="form.escola_id">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Turma</label>
    <input type="text" class="form-control" v-model="form.turma_id">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</template>

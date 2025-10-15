<script setup>
import { ref, onMounted } from 'vue'

const attendances = ref([])

onMounted(async () => {
  const res = await fetch('http://127.0.0.1:8000/api/attendances')
  attendances.value = await res.json()
})
</script>

<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Kehadiran Hari Ini</h1>
    <table class="w-full border">
      <thead class="bg-gray-100">
        <tr><th>Nama</th><th>Kelas</th><th>Jam</th></tr>
      </thead>
      <tbody>
        <tr v-for="a in attendances.data" :key="a.id" class="border-b">
          <td>{{ a.student.name }}</td>
          <td>{{ a.student.class }}</td>
          <td>{{ a.checkin_time }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
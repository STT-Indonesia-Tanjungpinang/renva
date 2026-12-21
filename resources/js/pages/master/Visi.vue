<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Textarea from 'primevue/textarea';

const props = defineProps<{ rips: Array<Record<string, any>>; canManage: boolean }>();

const forms = Object.fromEntries(
    props.rips.map((rip) => [
        rip.id,
        useForm({
            nama: rip.nama,
            visi: rip.visi ?? '',
            tahun_mulai: rip.tahun_mulai,
            tahun_selesai: rip.tahun_selesai,
        }),
    ]),
);
</script>

<template>
    <Head title="Visi" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Visi</h1>
        <p class="text-sm text-slate-500">Visi melekat pada dokumen RIP dan dipakai bersama seluruh periode turunannya.</p>
    </div>
    <div v-for="rip in rips" :key="rip.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="mb-2 font-semibold">{{ rip.nama }}</div>
        <div class="mb-3 text-sm text-slate-500">{{ rip.tahun_mulai }}–{{ rip.tahun_selesai }}</div>
        <Textarea v-model="forms[rip.id].visi" class="w-full" rows="4" :disabled="!canManage" />
        <Button v-if="canManage" class="mt-3" label="Simpan visi" @click="forms[rip.id].put(`/master/rip/${rip.id}`)" />
    </div>
    <p v-if="!rips.length" class="text-sm text-slate-500">Belum ada RIP. Buat dokumen induk di menu Periode RIP.</p>
</template>

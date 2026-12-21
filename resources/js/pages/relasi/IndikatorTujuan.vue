<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RipPicker from '@/components/RipPicker.vue';

defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    tujuans: Array<Record<string, any>>;
}>();
</script>

<template>
    <Head title="Indikator Tujuan" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Indikator Tujuan</h1>
        <p class="text-sm text-slate-500">Indikator tujuan ditampilkan dari indikator yang terpasang pada sasaran di bawah tujuan tersebut.</p>
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/relasi/indikator-tujuan" />
    <div v-for="tujuan in tujuans" :key="tujuan.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="mb-2 font-semibold">{{ tujuan.kode }} · {{ tujuan.nama }}</div>
        <div class="mb-3 text-sm text-slate-500">{{ tujuan.misi?.kode }} · {{ tujuan.misi?.nama }}</div>
        <div v-for="sasaran in tujuan.sasarans" :key="sasaran.id" class="mb-2 rounded border p-3">
            <div class="mb-1 text-sm font-medium">{{ sasaran.kode }} · {{ sasaran.nama }}</div>
            <div v-for="indikator in sasaran.indikators" :key="indikator.id" class="text-sm">
                {{ indikator.iku?.kode }} · {{ indikator.iku?.nama }}
            </div>
            <p v-if="!sasaran.indikators?.length" class="text-sm text-slate-500">Belum ada indikator.</p>
        </div>
        <p v-if="!tujuan.sasarans?.length" class="text-sm text-slate-500">Belum ada sasaran.</p>
    </div>
</template>

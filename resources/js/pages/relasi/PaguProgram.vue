<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { formatRupiah } from '@/composables/useInstitutionTheme';

defineProps<{
    tahun: number | null;
    programs: Array<Record<string, any>>;
}>();
</script>

<template>
    <Head title="Pagu Indikatif Program" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Pagu Indikatif Program</h1>
        <p class="text-sm text-slate-500">Pagu dihitung dari sub kegiatan tahun anggaran {{ tahun || 'aktif' }}.</p>
    </div>
    <DataTable :value="programs" class="bg-white" paginator :rows="10">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Program" />
        <Column field="bidang" header="Bidang Urusan" />
        <Column field="jumlah_sub_kegiatan" header="Sub Kegiatan" />
        <Column header="Pagu diajukan">
            <template #body="{ data }">{{ formatRupiah(data.pagu_diajukan) }}</template>
        </Column>
        <Column header="Pagu disetujui">
            <template #body="{ data }">{{ formatRupiah(data.pagu_disetujui) }}</template>
        </Column>
    </DataTable>
</template>

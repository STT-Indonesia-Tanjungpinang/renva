<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { formatRupiah } from '@/composables/useInstitutionTheme';
import RipPicker from '@/components/RipPicker.vue';

defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    tahun: number | null;
    indikators: Array<Record<string, any>>;
    programs: Array<Record<string, any>>;
}>();
</script>

<template>
    <Head title="Laporan Tahunan" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Laporan Tahunan</h1>
        <p class="text-sm text-slate-500">Ringkasan indikator sasaran dan pagu program tahun {{ tahun || 'anggaran aktif' }}.</p>
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/laporan/tahunan" />
    <h2 class="mb-2 font-semibold">Indikator Sasaran</h2>
    <DataTable :value="indikators" class="mb-6 bg-white" paginator :rows="10">
        <Column header="Sasaran">
            <template #body="{ data }">{{ data.sasaran?.kode }} · {{ data.sasaran?.nama }}</template>
        </Column>
        <Column header="Indikator">
            <template #body="{ data }">{{ data.iku?.kode }} · {{ data.iku?.nama }}</template>
        </Column>
        <Column header="Realisasi">
            <template #body="{ data }">{{ data.realisasis?.[0]?.nilai_teks || data.realisasis?.[0]?.nilai_numerik || '—' }}</template>
        </Column>
    </DataTable>
    <h2 class="mb-2 font-semibold">Program</h2>
    <DataTable :value="programs" class="bg-white" paginator :rows="10">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Program" />
        <Column field="unit" header="Unit" />
        <Column header="Capaian fisik">
            <template #body="{ data }">{{ data.persen_capaian }}%</template>
        </Column>
        <Column header="Pagu">
            <template #body="{ data }">{{ formatRupiah(data.pagu) }}</template>
        </Column>
        <Column header="Serapan">
            <template #body="{ data }">{{ data.persen_serapan }}%</template>
        </Column>
    </DataTable>
</template>

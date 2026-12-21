<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import { formatRupiah } from '@/composables/useInstitutionTheme';

defineProps<{
    tahun: number | null;
    groupBy: 'urusan' | 'unit';
    mode: 'indikator' | 'pagu';
    groups: Array<Record<string, any>>;
}>();
</script>

<template>
    <Head :title="mode === 'pagu' ? 'Realisasi Pagu Program' : 'Realisasi Indikator Program'" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">
            {{ mode === 'pagu' ? 'Realisasi Pagu Program' : 'Realisasi Indikator Program' }}
        </h1>
        <p class="text-sm text-slate-500">
            Dikelompokkan per {{ groupBy === 'urusan' ? 'urusan' : 'unit' }} untuk tahun {{ tahun || 'anggaran aktif' }}.
        </p>
    </div>
    <div v-for="group in groups" :key="group.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <h2 class="mb-3 font-semibold">{{ group.nama }}</h2>
        <DataTable :value="group.programs" class="bg-white">
            <Column field="kode" header="Kode" />
            <Column field="nama" header="Program" />
            <Column field="bidang" header="Bidang" />
            <Column v-if="groupBy === 'urusan'" field="unit" header="Unit" />
            <Column v-if="mode === 'indikator'" field="indikator" header="Indikator" />
            <Column v-if="mode === 'indikator'" header="Capaian fisik">
                <template #body="{ data }">{{ data.persen_capaian }}%</template>
            </Column>
            <Column v-if="mode === 'pagu'" header="Pagu">
                <template #body="{ data }">{{ formatRupiah(data.pagu) }}</template>
            </Column>
            <Column v-if="mode === 'pagu'" header="Realisasi">
                <template #body="{ data }">{{ formatRupiah(data.realisasi_anggaran) }}</template>
            </Column>
            <Column v-if="mode === 'pagu'" header="Serapan">
                <template #body="{ data }">{{ data.persen_serapan }}%</template>
            </Column>
        </DataTable>
    </div>
</template>

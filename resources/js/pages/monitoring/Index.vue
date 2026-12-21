<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import InputNumber from 'primevue/inputnumber';
import ProgressBar from 'primevue/progressbar';
import Select from 'primevue/select';
import Tag from 'primevue/tag';
import { formatRupiah } from '@/composables/useInstitutionTheme';

const props = defineProps<{
    rows: Array<Record<string, any>>;
    periodes: Array<Record<string, any>>;
    units: Array<Record<string, any>>;
    bidangs: string[];
    filters: { periode_id: number | null; unit_id: number | null; bidang: string | null };
    canEdit: boolean;
}>();

const form = useForm({
    sub_kegiatan_id: null as number | null,
    periode_id: props.filters.periode_id,
    realisasi_fisik: 0,
    realisasi_anggaran: 0,
    catatan: '',
});

function applyFilters(next: Record<string, unknown>) {
    router.get('/monitoring', { ...props.filters, ...next }, { preserveState: true });
}

function save(row: Record<string, any>) {
    form.sub_kegiatan_id = row.id;
    form.periode_id = props.filters.periode_id;
    form.realisasi_fisik = row.realisasi_fisik;
    form.realisasi_anggaran = row.realisasi_anggaran;
    form.catatan = row.catatan;
    form.post('/monitoring');
}
</script>

<template>
    <Head title="Monitoring" />
    <h1 class="mb-4 text-2xl font-semibold">Monitoring Fisik & Serapan</h1>
    <div class="mb-4 grid gap-3 md:grid-cols-3">
        <Select :model-value="filters.periode_id" :options="periodes" option-label="nama" option-value="id" placeholder="Periode" @update:model-value="applyFilters({ periode_id: $event })" />
        <Select :model-value="filters.unit_id" :options="units" option-label="nama" option-value="id" placeholder="Unit" show-clear @update:model-value="applyFilters({ unit_id: $event })" />
        <Select :model-value="filters.bidang" :options="bidangs" placeholder="Bidang" show-clear @update:model-value="applyFilters({ bidang: $event })" />
    </div>
    <DataTable :value="rows" class="bg-white" paginator :rows="10">
        <Column field="kegiatan" header="Kegiatan" />
        <Column field="unit" header="Unit" />
        <Column header="Fisik">
            <template #body="{ data }">
                <InputNumber v-if="canEdit" v-model="data.realisasi_fisik" />
                <span v-else>{{ data.realisasi_fisik }}</span>
                <div class="mt-1 text-xs">{{ data.persen_capaian }}%</div>
                <ProgressBar :value="Number(data.persen_capaian)" class="mt-1" />
                <Tag class="mt-1" :value="data.status_fisik" />
            </template>
        </Column>
        <Column header="Serapan">
            <template #body="{ data }">
                <div class="text-xs">Pagu {{ formatRupiah(data.anggaran_disetujui) }}</div>
                <InputNumber v-if="canEdit" v-model="data.realisasi_anggaran" mode="currency" currency="IDR" locale="id-ID" />
                <span v-else>{{ formatRupiah(data.realisasi_anggaran) }}</span>
                <div class="mt-1 text-xs">{{ data.persen_serapan }}%</div>
                <Tag class="mt-1" :value="data.status_serapan" />
            </template>
        </Column>
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canEdit" label="Simpan" size="small" @click="save(data)" />
            </template>
        </Column>
    </DataTable>
</template>

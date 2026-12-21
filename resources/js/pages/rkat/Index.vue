<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import { formatRupiah } from '@/composables/useInstitutionTheme';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    items: Array<Record<string, any>>;
    kegiatans: Array<Record<string, any>>;
    units: Array<Record<string, any>>;
    sumberDanas: Array<Record<string, any>>;
    tahun: number | null;
    canManage: boolean;
}>();

const visible = ref(false);
const form = useForm({
    kegiatan_id: null as number | null,
    unit_id: props.units[0]?.id ?? null,
    sumber_dana_id: null as number | null,
    tahun: props.tahun,
    nama: '',
    indikator: '',
    target: 0,
    volume: null as number | null,
    satuan: '',
    arah_indikator: 'maximize',
    anggaran_diajukan: 0,
    anggaran_disetujui: null as number | null,
    status: 'draft',
});

function openCreate() {
    emptyForm(form, {
        kegiatan_id: null,
        unit_id: props.units[0]?.id ?? null,
        sumber_dana_id: null,
        tahun: props.tahun,
        nama: '',
        indikator: '',
        target: 0,
        volume: null,
        satuan: '',
        arah_indikator: 'maximize',
        anggaran_diajukan: 0,
        anggaran_disetujui: null,
        status: 'draft',
    });
    visible.value = true;
}
</script>

<template>
    <Head title="RKAT" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Rencana Kerja dan Anggaran</h1>
            <p class="text-sm text-slate-500">Sub kegiatan tahunan · Tahun {{ tahun || 'belum ditetapkan' }}</p>
        </div>
        <Button v-if="canManage" label="Tambah sub kegiatan" icon="pi pi-plus" @click="openCreate" />
    </div>
    <DataTable :value="items" class="bg-white" paginator :rows="10">
        <Column field="nama" header="Sub kegiatan" />
        <Column header="Kegiatan">
            <template #body="{ data }">{{ data.kegiatan?.nama }}</template>
        </Column>
        <Column header="Unit">
            <template #body="{ data }">{{ data.unit?.nama }}</template>
        </Column>
        <Column header="Anggaran">
            <template #body="{ data }">{{ formatRupiah(data.anggaran_diajukan) }}</template>
        </Column>
        <Column field="status" header="Status" />
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/rkat/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Sub Kegiatan" class="w-full max-w-xl">
        <div class="grid gap-3">
            <Select v-model="form.kegiatan_id" :options="kegiatans" option-label="nama" option-value="id" placeholder="Kegiatan" />
            <Select v-model="form.unit_id" :options="units" option-label="nama" option-value="id" placeholder="Unit" />
            <Select v-model="form.sumber_dana_id" :options="sumberDanas" option-label="nama" option-value="id" placeholder="Sumber dana" show-clear />
            <InputNumber v-model="form.tahun" placeholder="Tahun" :use-grouping="false" />
            <Textarea v-model="form.nama" placeholder="Nama sub kegiatan" />
            <InputText v-model="form.indikator" placeholder="Indikator" />
            <InputNumber v-model="form.target" placeholder="Target" />
            <InputText v-model="form.satuan" placeholder="Satuan" />
            <Select v-model="form.arah_indikator" :options="['maximize', 'minimize']" />
            <InputNumber v-model="form.anggaran_diajukan" placeholder="Anggaran diajukan" mode="currency" currency="IDR" locale="id-ID" />
            <Button label="Simpan" @click="form.post('/rkat', { onSuccess: () => (visible = false) })" />
        </div>
    </Dialog>
</template>

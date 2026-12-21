<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{ ikus: Array<Record<string, any>>; canManage: boolean }>();

const visible = ref(false);
const editingId = ref<number | null>(null);
const sumberOptions = [
    { label: 'Internal', value: 'internal' },
    { label: 'IKU Dikti', value: 'iku_dikti' },
    { label: 'SPMI', value: 'spmi' },
    { label: 'BAN-PT', value: 'ban_pt' },
    { label: 'Eksternal lain', value: 'eksternal_lain' },
];
const form = useForm({
    kode: '',
    nama: '',
    satuan: '',
    arah: 'maximize',
    sumber: 'internal',
    referensi: '',
});

function openCreate() {
    editingId.value = null;
    emptyForm(form, {
        kode: '',
        nama: '',
        satuan: '',
        arah: 'maximize',
        sumber: 'internal',
        referensi: '',
    });
    visible.value = true;
}

function openEdit(iku: Record<string, any>) {
    editingId.value = iku.id;
    form.kode = iku.kode;
    form.nama = iku.nama;
    form.satuan = iku.satuan;
    form.arah = iku.arah;
    form.sumber = iku.sumber;
    form.referensi = iku.referensi;
    visible.value = true;
}

function submit() {
    const onSuccess = () => (visible.value = false);
    if (editingId.value) {
        form.put(`/master/ikus/${editingId.value}`, { onSuccess });
        return;
    }
    form.post('/master/ikus', { onSuccess });
}
</script>

<template>
    <Head title="Indikator Kinerja" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Master Indikator Kinerja</h1>
            <p class="text-sm text-slate-500">Katalog mandiri. Satu indikator bisa dipasang ke banyak sasaran.</p>
        </div>
        <Button v-if="canManage" label="Tambah indikator" icon="pi pi-plus" @click="openCreate" />
    </div>
    <DataTable :value="ikus" class="bg-white" paginator :rows="10">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Nama" />
        <Column field="satuan" header="Satuan" />
        <Column field="arah" header="Arah" />
        <Column field="sumber" header="Sumber" />
        <Column field="referensi" header="Referensi" />
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-pencil" text @click="openEdit(data)" />
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/ikus/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Indikator Kinerja" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama" />
            <InputText v-model="form.satuan" placeholder="Satuan" />
            <Select v-model="form.arah" :options="['maximize', 'minimize']" />
            <Select v-model="form.sumber" :options="sumberOptions" option-label="label" option-value="value" />
            <InputText v-model="form.referensi" placeholder="Referensi" />
            <Button label="Simpan" @click="submit" />
        </div>
    </Dialog>
</template>

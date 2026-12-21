<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{ periodes: Array<Record<string, any>>; canManage: boolean }>();
const visible = ref(false);
const form = useForm({
    tahun: null as number | null,
    jenis: 'triwulan',
    nama: '',
    mulai: '',
    selesai: '',
    status: 'rencana',
});

function openCreate() {
    emptyForm(form, {
        tahun: null,
        jenis: 'triwulan',
        nama: '',
        mulai: '',
        selesai: '',
        status: 'rencana',
    });
    visible.value = true;
}
</script>

<template>
    <Head title="Periode" />
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Periode Pelaporan</h1>
        <Button v-if="canManage" label="Tambah periode" icon="pi pi-plus" @click="openCreate" />
    </div>
    <DataTable :value="periodes" class="bg-white">
        <Column field="tahun" header="Tahun" />
        <Column field="nama" header="Nama" />
        <Column field="jenis" header="Jenis" />
        <Column field="mulai" header="Mulai" />
        <Column field="selesai" header="Selesai" />
        <Column field="status" header="Status" />
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/periode/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Periode" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputNumber v-model="form.tahun" placeholder="Tahun" :use-grouping="false" />
            <InputText v-model="form.nama" placeholder="Nama periode" />
            <Select v-model="form.jenis" :options="['triwulan', 'semester', 'tahunan']" />
            <InputText v-model="form.mulai" type="date" />
            <InputText v-model="form.selesai" type="date" />
            <Select v-model="form.status" :options="['rencana', 'aktif', 'selesai']" />
            <Button label="Simpan" @click="form.post('/master/periode', { onSuccess: () => (visible = false) })" />
        </div>
    </Dialog>
</template>

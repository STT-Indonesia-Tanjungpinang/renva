<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import MultiSelect from 'primevue/multiselect';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{ units: Array<Record<string, any>>; bidangUrusans: Array<Record<string, any>> }>();
const visible = ref(false);
const editingId = ref<number | null>(null);
const form = useForm({
    kode: '',
    nama: '',
    parent_id: null as number | null,
    keterangan: '',
    bidang_urusan_ids: [] as number[],
});

function openCreate() {
    editingId.value = null;
    emptyForm(form, {
        kode: '',
        nama: '',
        parent_id: null,
        keterangan: '',
        bidang_urusan_ids: [],
    });
    visible.value = true;
}

function openEdit(unit: Record<string, any>) {
    editingId.value = unit.id;
    form.kode = unit.kode;
    form.nama = unit.nama;
    form.parent_id = unit.parent_id;
    form.keterangan = unit.keterangan;
    form.bidang_urusan_ids = unit.bidang_urusans?.map((item: any) => item.id) ?? [];
    visible.value = true;
}

function submit() {
    if (editingId.value) {
        form.put(`/master/units/${editingId.value}`, { onSuccess: () => (visible.value = false) });
        return;
    }
    form.post('/master/units', { onSuccess: () => (visible.value = false) });
}
</script>

<template>
    <Head title="Unit" />
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Master Unit</h1>
        <Button label="Tambah unit" icon="pi pi-plus" @click="openCreate" />
    </div>
    <DataTable :value="units" class="bg-white" paginator :rows="10">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Nama" />
        <Column header="Bidang urusan">
            <template #body="{ data }">{{ data.bidang_urusans?.map((item: any) => item.nama).join(', ') || '-' }}</template>
        </Column>
        <Column header="Induk">
            <template #body="{ data }">{{ data.parent?.nama || '-' }}</template>
        </Column>
        <Column header="Aksi">
            <template #body="{ data }">
                <Button icon="pi pi-pencil" text @click="openEdit(data)" />
                <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/units/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Unit" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama" />
            <MultiSelect v-model="form.bidang_urusan_ids" :options="props.bidangUrusans" option-label="nama" option-value="id" placeholder="Bidang urusan" />
            <Select v-model="form.parent_id" :options="units" option-label="nama" option-value="id" placeholder="Unit induk" show-clear />
            <Textarea v-model="form.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="submit" />
        </div>
    </Dialog>
</template>

<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import { ref } from 'vue';
import RipPicker from '@/components/RipPicker.vue';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    tujuans: Array<Record<string, any>>;
    sasarans: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const editingId = ref<number | null>(null);
const form = useForm({ tujuan_id: null as number | null, kode: '', nama: '' });

function tujuanLabel(tujuan: Record<string, any>) {
    return `${tujuan.kode} · ${tujuan.nama}`;
}

function openCreate() {
    editingId.value = null;
    emptyForm(form, { tujuan_id: null, kode: '', nama: '' });
    visible.value = true;
}

function openEdit(sasaran: Record<string, any>) {
    editingId.value = sasaran.id;
    form.tujuan_id = sasaran.tujuan_id;
    form.kode = sasaran.kode;
    form.nama = sasaran.nama;
    visible.value = true;
}

function submit() {
    const onSuccess = () => (visible.value = false);
    if (editingId.value) {
        form.put(`/master/sasaran/${editingId.value}`, { onSuccess });
        return;
    }
    form.post(`/master/tujuan/${form.tujuan_id}/sasaran`, { onSuccess });
}
</script>

<template>
    <Head title="Sasaran" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Sasaran</h1>
            <p class="text-sm text-slate-500">Sasaran adalah turunan tujuan, misalnya 1.1, 1.2, 1.3.</p>
        </div>
        <Button v-if="canManage && rip && tujuans.length" label="Tambah sasaran" icon="pi pi-plus" @click="openCreate" />
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/master/sasaran" />
    <p v-if="rip && !tujuans.length" class="mb-3 text-sm text-slate-500">Tambahkan tujuan terlebih dahulu.</p>
    <DataTable :value="sasarans" class="bg-white" paginator :rows="10">
        <Column header="Tujuan">
            <template #body="{ data }">{{ data.tujuan?.kode }} · {{ data.tujuan?.nama }}</template>
        </Column>
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Sasaran" />
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-pencil" text @click="openEdit(data)" />
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/sasaran/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Sasaran" class="w-full max-w-lg">
        <div class="grid gap-3">
            <Select
                v-model="form.tujuan_id"
                :options="tujuans.map((tujuan) => ({ ...tujuan, label: tujuanLabel(tujuan) }))"
                option-label="label"
                option-value="id"
                placeholder="Tujuan"
                :disabled="!!editingId"
            />
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama sasaran" />
            <Button label="Simpan" @click="submit" />
        </div>
    </Dialog>
</template>

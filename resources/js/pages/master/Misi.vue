<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';
import RipPicker from '@/components/RipPicker.vue';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    misis: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const editingId = ref<number | null>(null);
const form = useForm({ kode: '', nama: '' });

function openCreate() {
    editingId.value = null;
    emptyForm(form, { kode: '', nama: '' });
    visible.value = true;
}

function openEdit(misi: Record<string, any>) {
    editingId.value = misi.id;
    form.kode = misi.kode;
    form.nama = misi.nama;
    visible.value = true;
}

function submit() {
    const onSuccess = () => (visible.value = false);
    if (editingId.value) {
        form.put(`/master/misi/${editingId.value}`, { onSuccess });
        return;
    }
    form.post(`/master/rip/${props.rip?.id}/misi`, { onSuccess });
}
</script>

<template>
    <Head title="Misi" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Misi</h1>
            <p class="text-sm text-slate-500">Misi diinput sekali pada RIP, lalu dipakai oleh Renstra turunannya.</p>
        </div>
        <Button v-if="canManage && rip" label="Tambah misi" icon="pi pi-plus" @click="openCreate" />
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/master/misi" />
    <DataTable :value="misis" class="bg-white" paginator :rows="10">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Misi" />
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-pencil" text @click="openEdit(data)" />
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/misi/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Misi" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama misi" />
            <Button label="Simpan" @click="submit" />
        </div>
    </Dialog>
</template>

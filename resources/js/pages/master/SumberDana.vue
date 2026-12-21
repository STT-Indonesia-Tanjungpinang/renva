<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{ items: Array<Record<string, any>>; canManage: boolean }>();
const visible = ref(false);
const form = useForm({ kode: '', nama: '', aktif: true });

function openCreate() {
    emptyForm(form, { kode: '', nama: '', aktif: true });
    visible.value = true;
}
</script>

<template>
    <Head title="Sumber Dana" />
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Sumber Dana</h1>
        <Button v-if="canManage" label="Tambah sumber dana" icon="pi pi-plus" @click="openCreate" />
    </div>
    <DataTable :value="items" class="bg-white">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Nama" />
        <Column header="Aktif">
            <template #body="{ data }">{{ data.aktif ? 'Ya' : 'Tidak' }}</template>
        </Column>
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/sumber-dana/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Sumber Dana" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama" />
            <Button label="Simpan" @click="form.post('/master/sumber-dana', { onSuccess: () => (visible = false) })" />
        </div>
    </Dialog>
</template>

<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import Select from 'primevue/select';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{
    users: Array<Record<string, any>>;
    units: Array<Record<string, any>>;
    roles: string[];
}>();

const visible = ref(false);
const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'unit',
    unit_id: null as number | null,
});

function openCreate() {
    emptyForm(form, {
        name: '',
        email: '',
        password: '',
        role: 'unit',
        unit_id: null,
    });
    visible.value = true;
}
</script>

<template>
    <Head title="Pengguna" />
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Manajemen Pengguna</h1>
        <Button label="Tambah pengguna" icon="pi pi-plus" @click="openCreate" />
    </div>
    <DataTable :value="users" class="bg-white">
        <Column field="name" header="Nama" />
        <Column field="email" header="Email" />
        <Column header="Peran">
            <template #body="{ data }">{{ data.roles?.[0]?.name }}</template>
        </Column>
        <Column header="Unit">
            <template #body="{ data }">{{ data.unit?.nama || '-' }}</template>
        </Column>
        <Column header="Aksi">
            <template #body="{ data }">
                <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/users/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Pengguna" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="form.name" placeholder="Nama" />
            <InputText v-model="form.email" placeholder="Email" />
            <Password v-model="form.password" placeholder="Kata sandi" :feedback="false" toggle-mask input-class="w-full" class="w-full" />
            <Select v-model="form.role" :options="roles" placeholder="Peran" />
            <Select v-model="form.unit_id" :options="units" option-label="nama" option-value="id" placeholder="Unit" show-clear />
            <Button label="Simpan" @click="form.post('/users', { onSuccess: () => (visible = false) })" />
        </div>
    </Dialog>
</template>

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
    misis: Array<Record<string, any>>;
    tujuans: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const editingId = ref<number | null>(null);
const form = useForm({ misi_id: null as number | null, kode: '', nama: '' });

function openCreate() {
    editingId.value = null;
    emptyForm(form, { misi_id: null, kode: '', nama: '' });
    visible.value = true;
}

function openEdit(tujuan: Record<string, any>) {
    editingId.value = tujuan.id;
    form.misi_id = tujuan.misi_id;
    form.kode = tujuan.kode;
    form.nama = tujuan.nama;
    visible.value = true;
}

function submit() {
    const onSuccess = () => (visible.value = false);
    if (editingId.value) {
        form.put(`/master/tujuan/${editingId.value}`, { onSuccess });
        return;
    }
    form.post(`/master/misi/${form.misi_id}/tujuan`, { onSuccess });
}
</script>

<template>
    <Head title="Tujuan" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Tujuan</h1>
            <p class="text-sm text-slate-500">Setiap tujuan berada di bawah satu misi RIP.</p>
        </div>
        <Button v-if="canManage && rip && misis.length" label="Tambah tujuan" icon="pi pi-plus" @click="openCreate" />
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/master/tujuan" />
    <p v-if="rip && !misis.length" class="mb-3 text-sm text-slate-500">Tambahkan misi terlebih dahulu.</p>
    <DataTable :value="tujuans" class="bg-white" paginator :rows="10">
        <Column header="Misi">
            <template #body="{ data }">{{ data.misi?.kode }} · {{ data.misi?.nama }}</template>
        </Column>
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Tujuan" />
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-pencil" text @click="openEdit(data)" />
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/tujuan/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Tujuan" class="w-full max-w-lg">
        <div class="grid gap-3">
            <Select v-model="form.misi_id" :options="misis" option-label="nama" option-value="id" placeholder="Misi" :disabled="!!editingId" />
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama tujuan" />
            <Button label="Simpan" @click="submit" />
        </div>
    </Dialog>
</template>

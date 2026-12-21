<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import RipPicker from '@/components/RipPicker.vue';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    misis: Array<Record<string, any>>;
    arahKebijakans: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const editingId = ref<number | null>(null);
const form = useForm({ misi_id: null as number | null, kode: '', judul: '', isi: '' });

function openCreate() {
    editingId.value = null;
    emptyForm(form, { misi_id: null, kode: '', judul: '', isi: '' });
    visible.value = true;
}

function openEdit(arah: Record<string, any>) {
    editingId.value = arah.id;
    form.misi_id = arah.misi_id;
    form.kode = arah.kode;
    form.judul = arah.judul;
    form.isi = arah.isi;
    visible.value = true;
}

function submit() {
    const onSuccess = () => (visible.value = false);
    if (editingId.value) {
        form.put(`/master/arah-kebijakan/${editingId.value}`, { onSuccess });
        return;
    }
    form.post(`/master/rip/${props.rip?.id}/arah-kebijakan`, { onSuccess });
}
</script>

<template>
    <Head title="Arah Kebijakan" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Arah Kebijakan</h1>
            <p class="text-sm text-slate-500">Arah kebijakan dicatat di RIP. Pemetaan ke program ada di menu Relasi.</p>
        </div>
        <Button v-if="canManage && rip" label="Tambah arah kebijakan" icon="pi pi-plus" @click="openCreate" />
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/master/arah-kebijakan" />
    <DataTable :value="arahKebijakans" class="bg-white" paginator :rows="10">
        <Column field="kode" header="Kode" />
        <Column field="judul" header="Judul" />
        <Column header="Misi">
            <template #body="{ data }">{{ data.misi ? `${data.misi.kode} · ${data.misi.nama}` : '—' }}</template>
        </Column>
        <Column header="Aksi">
            <template #body="{ data }">
                <Button v-if="canManage" icon="pi pi-pencil" text @click="openEdit(data)" />
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/arah-kebijakan/${data.id}`)" />
            </template>
        </Column>
    </DataTable>
    <Dialog v-model:visible="visible" modal header="Arah Kebijakan" class="w-full max-w-lg">
        <div class="grid gap-3">
            <Select v-model="form.misi_id" :options="misis" option-label="nama" option-value="id" placeholder="Misi (opsional)" show-clear />
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.judul" placeholder="Judul" />
            <Textarea v-model="form.isi" placeholder="Isi" />
            <Button label="Simpan" @click="submit" />
        </div>
    </Dialog>
</template>

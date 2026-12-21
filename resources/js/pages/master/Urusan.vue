<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{ urusans: Array<Record<string, any>>; canManage: boolean }>();

const urusanVisible = ref(false);
const bidangVisible = ref(false);
const selectedUrusanId = ref<number | null>(null);
const urusanForm = useForm({ kode: '', nama: '', keterangan: '' });
const bidangForm = useForm({ kode: '', nama: '', keterangan: '' });

function openUrusan() {
    emptyForm(urusanForm, { kode: '', nama: '', keterangan: '' });
    urusanVisible.value = true;
}

function openBidang(urusanId: number) {
    selectedUrusanId.value = urusanId;
    emptyForm(bidangForm, { kode: '', nama: '', keterangan: '' });
    bidangVisible.value = true;
}
</script>

<template>
    <Head title="Urusan" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Urusan & Bidang Urusan</h1>
            <p class="text-sm text-slate-500">Klasifikasi program dan unit. Isi sesuai kebijakan institusi.</p>
        </div>
        <Button v-if="canManage" label="Tambah urusan" icon="pi pi-plus" @click="openUrusan" />
    </div>
    <div v-for="urusan in urusans" :key="urusan.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <div class="font-semibold">{{ urusan.kode }} · {{ urusan.nama }}</div>
                <div class="text-sm text-slate-500">{{ urusan.keterangan || 'Tanpa keterangan' }}</div>
            </div>
            <div v-if="canManage" class="flex gap-2">
                <Button label="Tambah bidang" size="small" @click="openBidang(urusan.id)" />
                <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/urusans/${urusan.id}`)" />
            </div>
        </div>
        <div v-for="bidang in urusan.bidang_urusans" :key="bidang.id" class="mb-2 flex items-center justify-between rounded border p-2 text-sm">
            <span>{{ bidang.kode }} · {{ bidang.nama }}</span>
            <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/bidang-urusans/${bidang.id}`)" />
        </div>
        <p v-if="!urusan.bidang_urusans?.length" class="text-sm text-slate-500">Belum ada bidang urusan.</p>
    </div>
    <Dialog v-model:visible="urusanVisible" modal header="Urusan" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="urusanForm.kode" placeholder="Kode" />
            <InputText v-model="urusanForm.nama" placeholder="Nama" />
            <Textarea v-model="urusanForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="urusanForm.post('/master/urusans', { onSuccess: () => (urusanVisible = false) })" />
        </div>
    </Dialog>
    <Dialog v-model:visible="bidangVisible" modal header="Bidang Urusan" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="bidangForm.kode" placeholder="Kode" />
            <InputText v-model="bidangForm.nama" placeholder="Nama" />
            <Textarea v-model="bidangForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="bidangForm.post(`/master/urusans/${selectedUrusanId}/bidang`, { onSuccess: () => (bidangVisible = false) })" />
        </div>
    </Dialog>
</template>

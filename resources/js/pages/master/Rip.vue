<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{ rips: Array<Record<string, any>>; canManage: boolean }>();
const visible = ref(false);
const form = useForm({ nama: '', visi: '', tahun_mulai: null as number | null, tahun_selesai: null as number | null });

function openCreate() {
    emptyForm(form, { nama: '', visi: '', tahun_mulai: null, tahun_selesai: null });
    visible.value = true;
}

function saveRip() {
    form.post('/master/rip', { onSuccess: () => (visible.value = false) });
}
</script>

<template>
    <Head title="RIP" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Periode RIP</h1>
            <p class="text-sm text-slate-500">Dokumen induk jangka panjang. Visi, misi, tujuan, dan sasaran diinput dari menu Data Master.</p>
        </div>
        <Button v-if="canManage" label="Tambah RIP" icon="pi pi-plus" @click="openCreate" />
    </div>
    <div v-for="rip in rips" :key="rip.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <div class="font-semibold">{{ rip.nama }}</div>
                <div class="text-sm text-slate-500">{{ rip.tahun_mulai }}–{{ rip.tahun_selesai }} · {{ rip.misis_count }} misi · {{ rip.tahapans_count }} tahapan</div>
            </div>
            <div class="flex gap-2">
                <Link :href="`/master/rip/${rip.id}`">
                    <Button label="Buka" size="small" />
                </Link>
                <Button v-if="canManage" icon="pi pi-trash" severity="danger" text @click="router.delete(`/master/rip/${rip.id}`)" />
            </div>
        </div>
    </div>
    <p v-if="!rips.length" class="text-sm text-slate-500">Belum ada RIP. Tambahkan dokumen induk terlebih dahulu.</p>
    <Dialog v-model:visible="visible" modal header="RIP" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="form.nama" placeholder="Nama RIP" />
            <Textarea v-model="form.visi" placeholder="Visi" />
            <InputNumber v-model="form.tahun_mulai" placeholder="Tahun mulai" :use-grouping="false" />
            <InputNumber v-model="form.tahun_selesai" placeholder="Tahun selesai" :use-grouping="false" />
            <Button label="Simpan" @click="saveRip" />
        </div>
    </Dialog>
</template>

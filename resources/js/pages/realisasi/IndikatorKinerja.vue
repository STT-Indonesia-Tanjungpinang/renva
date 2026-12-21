<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import RipPicker from '@/components/RipPicker.vue';

const props = defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    tahun: number | null;
    groupBy: 'tujuan' | 'sasaran';
    groups: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const selected = ref<Record<string, any> | null>(null);
const form = useForm({
    tahun: props.tahun,
    nilai_numerik: null as number | null,
    nilai_teks: '',
    keterangan: '',
});

function open(indikator: Record<string, any>) {
    selected.value = indikator;
    form.tahun = props.tahun;
    form.nilai_numerik = indikator.realisasi_numerik;
    form.nilai_teks = indikator.realisasi_teks ?? '';
    form.keterangan = indikator.keterangan ?? '';
    visible.value = true;
}

function save() {
    form.post(`/realisasi/indikator/${selected.value?.id}`, {
        onSuccess: () => (visible.value = false),
    });
}
</script>

<template>
    <Head :title="groupBy === 'tujuan' ? 'Realisasi Indikator Tujuan' : 'Realisasi Indikator Sasaran'" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">
            {{ groupBy === 'tujuan' ? 'Realisasi Indikator Tujuan' : 'Realisasi Indikator Sasaran' }}
        </h1>
        <p class="text-sm text-slate-500">Catat capaian indikator untuk tahun {{ tahun || 'anggaran aktif' }}.</p>
    </div>
    <RipPicker :rips="rips" :rip="rip" :path="groupBy === 'tujuan' ? '/realisasi/indikator-tujuan' : '/realisasi/indikator-sasaran'" />
    <div v-for="group in groups" :key="group.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="font-semibold">{{ group.kode }} · {{ group.nama }}</div>
        <div class="mb-3 text-sm text-slate-500">{{ group.induk }}</div>
        <div v-for="indikator in group.indikators" :key="indikator.id" class="mb-2 flex items-center justify-between rounded border p-3 text-sm">
            <div>
                <div>{{ indikator.iku?.kode }} · {{ indikator.iku?.nama }}</div>
                <div class="text-slate-500">
                    Target: {{ indikator.target || '—' }} · Realisasi: {{ indikator.realisasi_teks || indikator.realisasi_numerik || '—' }}
                </div>
            </div>
            <Button v-if="canManage" label="Isi realisasi" size="small" @click="open(indikator)" />
        </div>
        <p v-if="!group.indikators?.length" class="text-sm text-slate-500">Belum ada indikator.</p>
    </div>
    <Dialog v-model:visible="visible" modal header="Realisasi indikator" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputNumber v-model="form.tahun" placeholder="Tahun" :use-grouping="false" />
            <InputNumber v-model="form.nilai_numerik" placeholder="Nilai numerik" />
            <InputText v-model="form.nilai_teks" placeholder="Nilai teks" />
            <Textarea v-model="form.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="save" />
        </div>
    </Dialog>
</template>

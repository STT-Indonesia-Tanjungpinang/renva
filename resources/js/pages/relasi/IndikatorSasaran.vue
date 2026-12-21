<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import RipPicker from '@/components/RipPicker.vue';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    sasarans: Array<Record<string, any>>;
    ikus: Array<Record<string, any>>;
    canManage: boolean;
}>();

const dialog = ref<'indikator' | 'target' | null>(null);
const selectedSasaranId = ref<number | null>(null);
const selectedIndikator = ref<Record<string, any> | null>(null);
const indikatorForm = useForm({ iku_id: null as number | null, definisi_operasional: '' });
const targetForm = useForm({
    rip_tahapan_id: null as number | null,
    nilai_numerik: null as number | null,
    nilai_teks: '',
    keterangan: '',
});

function openIndikator(sasaranId: number) {
    selectedSasaranId.value = sasaranId;
    emptyForm(indikatorForm, { iku_id: null, definisi_operasional: '' });
    dialog.value = 'indikator';
}

function openTarget(indikator: Record<string, any>) {
    selectedIndikator.value = indikator;
    emptyForm(targetForm, {
        rip_tahapan_id: null,
        nilai_numerik: null,
        nilai_teks: '',
        keterangan: '',
    });
    dialog.value = 'target';
}

function saveIndikator() {
    indikatorForm.post(`/master/sasaran/${selectedSasaranId.value}/indikator`, {
        onSuccess: () => (dialog.value = null),
    });
}

function saveTarget() {
    targetForm.post(`/master/sasaran-indikator/${selectedIndikator.value?.id}/target`, {
        onSuccess: () => (dialog.value = null),
    });
}

function targetLabel(indikator: Record<string, any>, tahapanId: number) {
    const target = indikator.targets?.find((item: any) => item.rip_tahapan_id === tahapanId);
    if (!target) return '—';
    return target.nilai_teks || target.nilai_numerik || '—';
}
</script>

<template>
    <Head title="Indikator Sasaran" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Indikator Sasaran</h1>
        <p class="text-sm text-slate-500">Pasang indikator dari katalog, lalu isi target per tahapan RIP.</p>
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/relasi/indikator-sasaran" />
    <div v-for="sasaran in sasarans" :key="sasaran.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="mb-2 flex items-center justify-between">
            <div>
                <div class="font-semibold">{{ sasaran.kode }} · {{ sasaran.nama }}</div>
                <div class="text-sm text-slate-500">{{ sasaran.tujuan?.kode }} · {{ sasaran.tujuan?.nama }}</div>
            </div>
            <Button v-if="canManage" label="Pasang indikator" size="small" @click="openIndikator(sasaran.id)" />
        </div>
        <div v-for="indikator in sasaran.indikators" :key="indikator.id" class="mb-2 rounded border p-3 text-sm">
            <div class="mb-2 flex items-center justify-between">
                <span>{{ indikator.iku?.kode }} · {{ indikator.iku?.nama }}</span>
                <div v-if="canManage" class="flex gap-2">
                    <Button label="Target" size="small" text @click="openTarget(indikator)" />
                    <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/sasaran-indikator/${indikator.id}`)" />
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <span v-for="tahapan in rip?.tahapans ?? []" :key="tahapan.id" class="rounded bg-slate-100 px-2 py-1 dark:bg-slate-800">
                    {{ tahapan.periode }}: {{ targetLabel(indikator, tahapan.id) }}
                </span>
            </div>
        </div>
        <p v-if="!sasaran.indikators?.length" class="text-sm text-slate-500">Belum ada indikator.</p>
    </div>
    <p v-if="rip && !sasarans.length" class="text-sm text-slate-500">Tambahkan sasaran terlebih dahulu.</p>
    <Dialog :visible="dialog === 'indikator'" modal header="Pasang indikator" class="w-full max-w-lg" @update:visible="dialog = null">
        <div class="grid gap-3">
            <Select v-model="indikatorForm.iku_id" :options="ikus" option-label="nama" option-value="id" placeholder="Indikator" />
            <Textarea v-model="indikatorForm.definisi_operasional" placeholder="Definisi operasional" />
            <Button label="Simpan" @click="saveIndikator" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'target'" modal header="Target indikator" class="w-full max-w-lg" @update:visible="dialog = null">
        <div class="grid gap-3">
            <Select v-model="targetForm.rip_tahapan_id" :options="rip?.tahapans ?? []" option-label="periode" option-value="id" placeholder="Tahapan" />
            <InputNumber v-model="targetForm.nilai_numerik" placeholder="Nilai numerik" />
            <InputText v-model="targetForm.nilai_teks" placeholder="Nilai teks" />
            <Textarea v-model="targetForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="saveTarget" />
        </div>
    </Dialog>
</template>

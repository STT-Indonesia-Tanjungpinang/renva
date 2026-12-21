<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import MultiSelect from 'primevue/multiselect';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import { ref } from 'vue';
import { formatRupiah } from '@/composables/useInstitutionTheme';
import { emptyForm } from '@/lib/emptyForm';

defineProps<{
    programs: Array<Record<string, any>>;
    renstras: Array<Record<string, any>>;
    sasarans: Array<Record<string, any>>;
    bidangUrusans: Array<Record<string, any>>;
    units: Array<Record<string, any>>;
    arahKebijakans: Array<Record<string, any>>;
    ikus: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const kegiatanVisible = ref(false);
const rincianVisible = ref(false);
const subRincianVisible = ref(false);
const selectedProgramId = ref<number | null>(null);
const selectedSubKegiatanId = ref<number | null>(null);
const selectedRincianId = ref<number | null>(null);

const form = useForm({
    renstra_id: null as number | null,
    sasaran_id: null as number | null,
    bidang_urusan_id: null as number | null,
    kode: '',
    nama: '',
    keterangan: '',
    unit_utama_id: null as number | null,
    unit_pendukung_ids: [] as number[],
    iku_ids: [] as number[],
    arah_kebijakan_ids: [] as number[],
});
const kegiatanForm = useForm({ kode: '', nama: '', keterangan: '' });
const rincianForm = useForm({ kode: '', nama: '', nominal: 0, keterangan: '' });
const subRincianForm = useForm({ kode: '', nama: '', nominal: 0, keterangan: '' });

function openProgram() {
    emptyForm(form, {
        renstra_id: null,
        sasaran_id: null,
        bidang_urusan_id: null,
        kode: '',
        nama: '',
        keterangan: '',
        unit_utama_id: null,
        unit_pendukung_ids: [],
        iku_ids: [],
        arah_kebijakan_ids: [],
    });
    visible.value = true;
}

function openKegiatan(programId: number) {
    selectedProgramId.value = programId;
    emptyForm(kegiatanForm, { kode: '', nama: '', keterangan: '' });
    kegiatanVisible.value = true;
}

function openRincian(subKegiatanId: number) {
    selectedSubKegiatanId.value = subKegiatanId;
    emptyForm(rincianForm, { kode: '', nama: '', nominal: 0, keterangan: '' });
    rincianVisible.value = true;
}

function openSubRincian(rincianId: number) {
    selectedRincianId.value = rincianId;
    emptyForm(subRincianForm, { kode: '', nama: '', nominal: 0, keterangan: '' });
    subRincianVisible.value = true;
}
</script>

<template>
    <Head title="Program" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Program Pengembangan</h1>
            <p class="text-sm text-slate-500">Program wajib terikat ke sasaran dan bidang urusan, lalu dipecah ke kegiatan.</p>
        </div>
        <Button v-if="canManage" label="Tambah program" icon="pi pi-plus" @click="openProgram" />
    </div>
    <div v-for="program in programs" :key="program.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="mb-2 flex items-center justify-between">
            <div>
                <div class="font-semibold">{{ program.kode }} · {{ program.nama }}</div>
                <div class="text-sm text-slate-500">
                    {{ program.sasaran?.kode }} {{ program.sasaran?.nama }} ·
                    {{ program.bidang_urusan?.urusan?.nama }} / {{ program.bidang_urusan?.nama }}
                </div>
            </div>
            <div v-if="canManage" class="flex gap-2">
                <Button label="Kegiatan" size="small" @click="openKegiatan(program.id)" />
                <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/programs/${program.id}`)" />
            </div>
        </div>
        <div v-for="kegiatan in program.kegiatans" :key="kegiatan.id" class="mb-3 rounded border p-3">
            <div class="mb-2 flex items-center justify-between">
                <strong>{{ kegiatan.kode }} · {{ kegiatan.nama }}</strong>
                <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/kegiatan/${kegiatan.id}`)" />
            </div>
            <div v-for="sub in kegiatan.sub_kegiatans" :key="sub.id" class="mb-2 ml-3 rounded bg-slate-50 p-2 text-sm">
                <div class="flex items-center justify-between">
                    <span>{{ sub.nama }} · {{ sub.unit?.nama }} · {{ formatRupiah(sub.anggaran_diajukan) }}</span>
                    <Button v-if="canManage" label="Rincian" size="small" text @click="openRincian(sub.id)" />
                </div>
                <div v-for="rincian in sub.rincians" :key="rincian.id" class="ml-3 mt-1">
                    <div class="flex items-center justify-between">
                        <span>{{ rincian.kode }} · {{ rincian.nama }} · {{ formatRupiah(rincian.nominal) }}</span>
                        <div v-if="canManage" class="flex gap-1">
                            <Button label="Sub rincian" size="small" text @click="openSubRincian(rincian.id)" />
                            <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/rincian/${rincian.id}`)" />
                        </div>
                    </div>
                    <div v-for="item in rincian.sub_rincians" :key="item.id" class="ml-3 flex items-center justify-between text-slate-600">
                        <span>{{ item.kode }} · {{ item.nama }} · {{ formatRupiah(item.nominal) }}</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/sub-rincian/${item.id}`)" />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Dialog v-model:visible="visible" modal header="Program" class="w-full max-w-xl">
        <div class="grid gap-3">
            <Select v-model="form.renstra_id" :options="renstras" option-label="nama" option-value="id" placeholder="Renstra" />
            <Select v-model="form.sasaran_id" :options="sasarans" option-label="nama" option-value="id" placeholder="Sasaran" />
            <Select v-model="form.bidang_urusan_id" :options="bidangUrusans" option-label="nama" option-value="id" placeholder="Bidang urusan" />
            <InputText v-model="form.kode" placeholder="Kode" />
            <InputText v-model="form.nama" placeholder="Nama" />
            <Textarea v-model="form.keterangan" placeholder="Keterangan" />
            <Select v-model="form.unit_utama_id" :options="units" option-label="nama" option-value="id" placeholder="Unit utama" />
            <MultiSelect v-model="form.unit_pendukung_ids" :options="units" option-label="nama" option-value="id" placeholder="Unit pendukung" />
            <MultiSelect v-model="form.iku_ids" :options="ikus" option-label="nama" option-value="id" placeholder="Indikator" />
            <MultiSelect v-model="form.arah_kebijakan_ids" :options="arahKebijakans" option-label="judul" option-value="id" placeholder="Arah kebijakan" />
            <Button label="Simpan" @click="form.post('/master/programs', { onSuccess: () => (visible = false) })" />
        </div>
    </Dialog>
    <Dialog v-model:visible="kegiatanVisible" modal header="Kegiatan" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="kegiatanForm.kode" placeholder="Kode" />
            <InputText v-model="kegiatanForm.nama" placeholder="Nama" />
            <Textarea v-model="kegiatanForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="kegiatanForm.post(`/master/programs/${selectedProgramId}/kegiatan`, { onSuccess: () => (kegiatanVisible = false) })" />
        </div>
    </Dialog>
    <Dialog v-model:visible="rincianVisible" modal header="Rincian" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="rincianForm.kode" placeholder="Kode" />
            <InputText v-model="rincianForm.nama" placeholder="Nama" />
            <InputNumber v-model="rincianForm.nominal" placeholder="Nominal" />
            <Textarea v-model="rincianForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="rincianForm.post(`/master/sub-kegiatan/${selectedSubKegiatanId}/rincian`, { onSuccess: () => (rincianVisible = false) })" />
        </div>
    </Dialog>
    <Dialog v-model:visible="subRincianVisible" modal header="Sub Rincian" class="w-full max-w-lg">
        <div class="grid gap-3">
            <InputText v-model="subRincianForm.kode" placeholder="Kode" />
            <InputText v-model="subRincianForm.nama" placeholder="Nama" />
            <InputNumber v-model="subRincianForm.nominal" placeholder="Nominal" />
            <Textarea v-model="subRincianForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="subRincianForm.post(`/master/rincian/${selectedRincianId}/sub-rincian`, { onSuccess: () => (subRincianVisible = false) })" />
        </div>
    </Dialog>
</template>

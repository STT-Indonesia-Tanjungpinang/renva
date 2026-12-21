<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import MultiSelect from 'primevue/multiselect';
import Select from 'primevue/select';
import Tab from 'primevue/tab';
import TabList from 'primevue/tablist';
import TabPanel from 'primevue/tabpanel';
import TabPanels from 'primevue/tabpanels';
import Tabs from 'primevue/tabs';
import Tag from 'primevue/tag';
import Textarea from 'primevue/textarea';
import { computed, ref } from 'vue';
import { formatRupiah } from '@/composables/useInstitutionTheme';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    rip: Record<string, any>;
    ikus: Array<Record<string, any>>;
    programs: Array<Record<string, any>>;
    sumberDanas: Array<Record<string, any>>;
    canManage: boolean;
}>();

const tab = ref('profil');
const dialog = ref<'tahapan' | 'misi' | 'tujuan' | 'sasaran' | 'indikator' | 'target' | 'milestone' | 'strategi' | 'arah' | 'pendapatan' | 'sumber' | 'alokasi' | null>(null);
const editingTahapanId = ref<number | null>(null);
const parentId = ref<number | null>(null);
const selectedIndikator = ref<Record<string, any> | null>(null);

const profilForm = useForm({
    nama: props.rip.nama,
    visi: props.rip.visi ?? '',
    tahun_mulai: props.rip.tahun_mulai,
    tahun_selesai: props.rip.tahun_selesai,
});
const tahapanForm = useForm({
    periode: '',
    tema: '',
    tahun_mulai: null as number | null,
    tahun_selesai: null as number | null,
    target_kelembagaan: '',
    status: 'rencana',
    urutan: 1,
});
const misiForm = useForm({ kode: '', nama: '' });
const tujuanForm = useForm({ kode: '', nama: '' });
const sasaranForm = useForm({ kode: '', nama: '' });
const indikatorForm = useForm({ iku_id: null as number | null, definisi_operasional: '' });
const targetForm = useForm({
    rip_tahapan_id: null as number | null,
    nilai_numerik: null as number | null,
    nilai_teks: '',
    keterangan: '',
});
const milestoneForm = useForm({ tujuan_id: null as number | null, milestone: '', urutan: 1 });
const strategiForm = useForm({ kode: '', judul: '', deskripsi: '' });
const arahForm = useForm({ misi_id: null as number | null, kode: '', judul: '', isi: '', program_ids: [] as number[] });
const pendapatanForm = useForm({
    tahun_checkpoint: null as number | null,
    mahasiswa_aktif: 0,
    ukt_per_semester: 0,
    ukt_tahunan_per_mhs: 0,
    pendapatan_ukt: 0,
    persen_non_ukt: 0,
    pendapatan_non_ukt: 0,
    total_pendapatan: 0,
});
const sumberForm = useForm({
    sumber_dana_id: null as number | null,
    tahun_checkpoint: null as number | null,
    persen: 0,
    keterangan: '',
});
const alokasiForm = useForm({
    komponen: '',
    tahun_checkpoint: null as number | null,
    persen: 0,
    nominal: null as number | null,
    keterangan: '',
});

const tujuans = computed(() => props.rip.misis?.flatMap((misi: any) => misi.tujuans ?? []) ?? []);

function closeDialog() {
    dialog.value = null;
    editingTahapanId.value = null;
}

function openTahapan(tahapan?: Record<string, any>) {
    editingTahapanId.value = tahapan?.id ?? null;
    emptyForm(tahapanForm, {
        periode: tahapan?.periode ?? '',
        tema: tahapan?.tema ?? '',
        tahun_mulai: tahapan?.tahun_mulai ?? null,
        tahun_selesai: tahapan?.tahun_selesai ?? null,
        target_kelembagaan: tahapan?.target_kelembagaan ?? '',
        status: tahapan?.status ?? 'rencana',
        urutan: tahapan?.urutan ?? 1,
    });
    dialog.value = 'tahapan';
}

function saveTahapan() {
    const onSuccess = closeDialog;
    if (editingTahapanId.value) {
        tahapanForm.put(`/master/rip-tahapan/${editingTahapanId.value}`, { onSuccess });
        return;
    }
    tahapanForm.post(`/master/rip/${props.rip.id}/tahapan`, { onSuccess });
}

function openChild(type: typeof dialog.value, id: number) {
    parentId.value = id;
    if (type === 'tujuan') emptyForm(tujuanForm, { kode: '', nama: '' });
    if (type === 'sasaran') emptyForm(sasaranForm, { kode: '', nama: '' });
    if (type === 'indikator') emptyForm(indikatorForm, { iku_id: null, definisi_operasional: '' });
    if (type === 'milestone') emptyForm(milestoneForm, { tujuan_id: null, milestone: '', urutan: 1 });
    if (type === 'strategi') emptyForm(strategiForm, { kode: '', judul: '', deskripsi: '' });
    dialog.value = type;
}

function openMisi() {
    emptyForm(misiForm, { kode: '', nama: '' });
    dialog.value = 'misi';
}

function openArah() {
    emptyForm(arahForm, { misi_id: null, kode: '', judul: '', isi: '', program_ids: [] });
    dialog.value = 'arah';
}

function openPendapatan() {
    emptyForm(pendapatanForm, {
        tahun_checkpoint: null,
        mahasiswa_aktif: 0,
        ukt_per_semester: 0,
        ukt_tahunan_per_mhs: 0,
        pendapatan_ukt: 0,
        persen_non_ukt: 0,
        pendapatan_non_ukt: 0,
        total_pendapatan: 0,
    });
    dialog.value = 'pendapatan';
}

function openSumber() {
    emptyForm(sumberForm, {
        sumber_dana_id: null,
        tahun_checkpoint: null,
        persen: 0,
        keterangan: '',
    });
    dialog.value = 'sumber';
}

function openAlokasi() {
    emptyForm(alokasiForm, {
        komponen: '',
        tahun_checkpoint: null,
        persen: 0,
        nominal: null,
        keterangan: '',
    });
    dialog.value = 'alokasi';
}

function saveMisi() {
    misiForm.post(`/master/rip/${props.rip.id}/misi`, { onSuccess: closeDialog });
}

function saveTujuan() {
    tujuanForm.post(`/master/misi/${parentId.value}/tujuan`, { onSuccess: closeDialog });
}

function saveSasaran() {
    sasaranForm.post(`/master/tujuan/${parentId.value}/sasaran`, { onSuccess: closeDialog });
}

function saveIndikator() {
    indikatorForm.post(`/master/sasaran/${parentId.value}/indikator`, { onSuccess: closeDialog });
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

function saveTarget() {
    targetForm.post(`/master/sasaran-indikator/${selectedIndikator.value?.id}/target`, { onSuccess: closeDialog });
}

function saveMilestone() {
    milestoneForm.post(`/master/rip-tahapan/${parentId.value}/milestone`, { onSuccess: closeDialog });
}

function saveStrategi() {
    strategiForm.post(`/master/misi/${parentId.value}/strategi`, { onSuccess: closeDialog });
}

function saveArah() {
    arahForm.post(`/master/rip/${props.rip.id}/arah-kebijakan`, {
        onSuccess: () => {
            closeDialog();
            arahForm.reset();
        },
    });
}

function saveArahPrograms(arah: Record<string, any>, programIds: number[]) {
    router.put(`/master/arah-kebijakan/${arah.id}/programs`, { program_ids: programIds });
}

function targetLabel(indikator: Record<string, any>, tahapanId: number) {
    const target = indikator.targets?.find((item: any) => item.rip_tahapan_id === tahapanId);
    if (!target) return '—';
    return target.nilai_teks || target.nilai_numerik || '—';
}
</script>

<template>
    <Head :title="rip.nama" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">{{ rip.nama }}</h1>
        <p class="text-sm text-slate-500">{{ rip.tahun_mulai }}–{{ rip.tahun_selesai }}. Roadmap dan proyeksi keuangan dikelola di halaman ini.</p>
    </div>

    <Tabs v-model:value="tab">
        <TabList>
            <Tab value="profil">Profil & Visi-Misi</Tab>
            <Tab value="roadmap">Roadmap</Tab>
            <Tab value="sasaran">Tujuan & Sasaran</Tab>
            <Tab value="strategi">Strategi & Kebijakan</Tab>
            <Tab value="keuangan">Proyeksi Keuangan</Tab>
        </TabList>
        <TabPanels>
            <TabPanel value="profil">
                <div class="mb-4 grid gap-3 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <InputText v-model="profilForm.nama" :disabled="!canManage" />
                    <Textarea v-model="profilForm.visi" placeholder="Visi" :disabled="!canManage" />
                    <div class="grid gap-3 md:grid-cols-2">
                        <InputNumber v-model="profilForm.tahun_mulai" :use-grouping="false" :disabled="!canManage" />
                        <InputNumber v-model="profilForm.tahun_selesai" :use-grouping="false" :disabled="!canManage" />
                    </div>
                    <Button v-if="canManage" label="Simpan profil" @click="profilForm.put(`/master/rip/${rip.id}`)" />
                </div>
                <div class="rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-semibold">Misi</h2>
                        <Button v-if="canManage" label="Tambah misi" size="small" @click="openMisi" />
                    </div>
                    <div v-for="misi in rip.misis" :key="misi.id" class="mb-2 flex items-center justify-between rounded border p-2">
                        <span>{{ misi.kode }} · {{ misi.nama }}</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/misi/${misi.id}`)" />
                    </div>
                    <p v-if="!rip.misis?.length" class="text-sm text-slate-500">Belum ada misi. Misi diinput di sini, bukan di Renstra.</p>
                </div>
            </TabPanel>

            <TabPanel value="roadmap">
                <div class="mb-3 flex justify-end">
                    <Button v-if="canManage" label="Tambah tahapan" size="small" @click="openTahapan()" />
                </div>
                <div v-for="tahapan in rip.tahapans" :key="tahapan.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-2 flex items-center justify-between">
                        <div>
                            <div class="font-semibold">{{ tahapan.tema }} · {{ tahapan.periode }}</div>
                            <div class="text-sm text-slate-500">
                                {{ tahapan.tahun_mulai || '—' }}–{{ tahapan.tahun_selesai || '—' }}
                                <Tag v-if="tahapan.target_kelembagaan" class="ml-2" :value="tahapan.target_kelembagaan" />
                                <Tag class="ml-2" :value="tahapan.status" />
                            </div>
                        </div>
                        <div v-if="canManage" class="flex gap-2">
                            <Button icon="pi pi-pencil" text @click="openTahapan(tahapan)" />
                            <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/rip-tahapan/${tahapan.id}`)" />
                            <Button label="Milestone" size="small" @click="openChild('milestone', tahapan.id)" />
                        </div>
                    </div>
                    <div v-for="milestone in tahapan.milestones" :key="milestone.id" class="mb-1 flex items-center justify-between text-sm">
                        <span>{{ milestone.tujuan?.kode }} · {{ milestone.milestone }}</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/rip-milestone/${milestone.id}`)" />
                    </div>
                </div>
            </TabPanel>

            <TabPanel value="sasaran">
                <div v-for="misi in rip.misis" :key="misi.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-2 font-semibold">{{ misi.kode }} · {{ misi.nama }}</div>
                    <Button v-if="canManage" class="mb-3" label="Tambah tujuan" size="small" @click="openChild('tujuan', misi.id)" />
                    <div v-for="tujuan in misi.tujuans" :key="tujuan.id" class="mb-3 rounded border p-3">
                        <div class="mb-2 flex items-center justify-between">
                            <strong>{{ tujuan.kode }} · {{ tujuan.nama }}</strong>
                            <div v-if="canManage" class="flex gap-2">
                                <Button label="Sasaran" size="small" text @click="openChild('sasaran', tujuan.id)" />
                                <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/tujuan/${tujuan.id}`)" />
                            </div>
                        </div>
                        <div v-for="sasaran in tujuan.sasarans" :key="sasaran.id" class="mb-3 ml-3 rounded bg-slate-50 p-3">
                            <div class="mb-2 flex items-center justify-between">
                                <span>{{ sasaran.kode }} · {{ sasaran.nama }}</span>
                                <div v-if="canManage" class="flex gap-2">
                                    <Button label="Pasang indikator" size="small" text @click="openChild('indikator', sasaran.id)" />
                                    <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/sasaran/${sasaran.id}`)" />
                                </div>
                            </div>
                            <div v-for="indikator in sasaran.indikators" :key="indikator.id" class="mb-2 overflow-x-auto text-sm">
                                <div class="mb-1 flex items-center justify-between">
                                    <span>{{ indikator.iku?.kode }} · {{ indikator.iku?.nama }}</span>
                                    <div v-if="canManage" class="flex gap-2">
                                        <Button label="Target" size="small" text @click="openTarget(indikator)" />
                                        <Button icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/sasaran-indikator/${indikator.id}`)" />
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <span v-for="tahapan in rip.tahapans" :key="tahapan.id" class="rounded bg-slate-100 px-2 py-1 dark:bg-slate-800">
                                        {{ tahapan.periode }}: {{ targetLabel(indikator, tahapan.id) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </TabPanel>

            <TabPanel value="strategi">
                <div v-for="misi in rip.misis" :key="misi.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-2 flex items-center justify-between">
                        <strong>{{ misi.kode }} · {{ misi.nama }}</strong>
                        <Button v-if="canManage" label="Tambah strategi" size="small" @click="openChild('strategi', misi.id)" />
                    </div>
                    <div v-for="strategi in misi.strategis" :key="strategi.id" class="mb-2 flex items-center justify-between text-sm">
                        <span>{{ strategi.kode }} · {{ strategi.judul }}</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/strategi/${strategi.id}`)" />
                    </div>
                </div>
                <div class="rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-semibold">Arah Kebijakan</h2>
                        <Button v-if="canManage" label="Tambah arah kebijakan" size="small" @click="openArah" />
                    </div>
                    <div v-for="arah in rip.arah_kebijakans" :key="arah.id" class="mb-3 rounded border p-3">
                        <div class="mb-2 flex items-center justify-between">
                            <strong>{{ arah.kode }} · {{ arah.judul }}</strong>
                            <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/arah-kebijakan/${arah.id}`)" />
                        </div>
                        <p class="mb-2 whitespace-pre-line text-sm text-slate-600">{{ arah.isi }}</p>
                        <MultiSelect
                            v-if="canManage"
                            :model-value="arah.programs?.map((program: any) => program.id) ?? []"
                            :options="programs"
                            option-label="nama"
                            option-value="id"
                            placeholder="Program terkait"
                            class="w-full"
                            @update:model-value="saveArahPrograms(arah, $event)"
                        />
                    </div>
                </div>
            </TabPanel>

            <TabPanel value="keuangan">
                <div class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-semibold">Proyeksi Pendapatan</h2>
                        <Button v-if="canManage" label="Isi checkpoint" size="small" @click="openPendapatan" />
                    </div>
                    <div v-for="row in rip.proyeksi_pendapatans" :key="row.id" class="mb-2 flex items-center justify-between text-sm">
                        <span>{{ row.tahun_checkpoint }} · {{ formatRupiah(row.total_pendapatan) }}</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/rip-proyeksi-pendapatan/${row.id}`)" />
                    </div>
                </div>
                <div class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-semibold">Komposisi Sumber Dana</h2>
                        <Button v-if="canManage" label="Isi sumber dana" size="small" @click="openSumber" />
                    </div>
                    <div v-for="row in rip.sumber_dana_proyeksis" :key="row.id" class="mb-2 flex items-center justify-between text-sm">
                        <span>{{ row.tahun_checkpoint }} · {{ row.sumber_dana?.nama }} · {{ row.persen }}%</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/rip-proyeksi-sumber-dana/${row.id}`)" />
                    </div>
                </div>
                <div class="rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="font-semibold">Alokasi Anggaran</h2>
                        <Button v-if="canManage" label="Isi alokasi" size="small" @click="openAlokasi" />
                    </div>
                    <div v-for="row in rip.alokasi_anggarans" :key="row.id" class="mb-2 flex items-center justify-between text-sm">
                        <span>{{ row.tahun_checkpoint }} · {{ row.komponen }} · {{ row.persen }}%</span>
                        <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/rip-alokasi-anggaran/${row.id}`)" />
                    </div>
                </div>
            </TabPanel>
        </TabPanels>
    </Tabs>

    <Dialog :visible="dialog === 'tahapan'" modal :header="editingTahapanId ? 'Ubah tahapan' : 'Tahapan RIP'" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputText v-model="tahapanForm.periode" placeholder="Periode" />
            <InputText v-model="tahapanForm.tema" placeholder="Tema" />
            <InputNumber v-model="tahapanForm.tahun_mulai" placeholder="Tahun mulai" :use-grouping="false" />
            <InputNumber v-model="tahapanForm.tahun_selesai" placeholder="Tahun selesai" :use-grouping="false" />
            <InputText v-model="tahapanForm.target_kelembagaan" placeholder="Target kelembagaan" />
            <Select v-model="tahapanForm.status" :options="['aktif', 'rencana', 'selesai']" />
            <InputNumber v-model="tahapanForm.urutan" />
            <Button label="Simpan" @click="saveTahapan" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'misi'" modal header="Misi" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputText v-model="misiForm.kode" placeholder="Kode" />
            <InputText v-model="misiForm.nama" placeholder="Nama misi" />
            <Button label="Simpan" @click="saveMisi" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'tujuan'" modal header="Tujuan" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputText v-model="tujuanForm.kode" placeholder="Kode" />
            <InputText v-model="tujuanForm.nama" placeholder="Nama tujuan" />
            <Button label="Simpan" @click="saveTujuan" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'sasaran'" modal header="Sasaran" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputText v-model="sasaranForm.kode" placeholder="Kode" />
            <InputText v-model="sasaranForm.nama" placeholder="Nama sasaran" />
            <Button label="Simpan" @click="saveSasaran" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'indikator'" modal header="Pasang indikator" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <Select v-model="indikatorForm.iku_id" :options="ikus" option-label="nama" option-value="id" placeholder="Indikator" />
            <Textarea v-model="indikatorForm.definisi_operasional" placeholder="Definisi operasional" />
            <Button label="Simpan" @click="saveIndikator" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'target'" modal header="Target indikator" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <Select v-model="targetForm.rip_tahapan_id" :options="rip.tahapans" option-label="periode" option-value="id" placeholder="Tahapan" />
            <InputNumber v-model="targetForm.nilai_numerik" placeholder="Nilai numerik" />
            <InputText v-model="targetForm.nilai_teks" placeholder="Nilai teks" />
            <Textarea v-model="targetForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="saveTarget" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'milestone'" modal header="Milestone" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <Select v-model="milestoneForm.tujuan_id" :options="tujuans" option-label="nama" option-value="id" placeholder="Tujuan / bidang" />
            <Textarea v-model="milestoneForm.milestone" placeholder="Milestone" />
            <InputNumber v-model="milestoneForm.urutan" />
            <Button label="Simpan" @click="saveMilestone" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'strategi'" modal header="Strategi" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputText v-model="strategiForm.kode" placeholder="Kode" />
            <InputText v-model="strategiForm.judul" placeholder="Judul" />
            <Textarea v-model="strategiForm.deskripsi" placeholder="Deskripsi" />
            <Button label="Simpan" @click="saveStrategi" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'arah'" modal header="Arah Kebijakan" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <Select v-model="arahForm.misi_id" :options="rip.misis" option-label="nama" option-value="id" placeholder="Misi (opsional)" show-clear />
            <InputText v-model="arahForm.kode" placeholder="Kode" />
            <InputText v-model="arahForm.judul" placeholder="Judul" />
            <Textarea v-model="arahForm.isi" placeholder="Isi" />
            <Button label="Simpan" @click="saveArah" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'pendapatan'" modal header="Proyeksi pendapatan" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputNumber v-model="pendapatanForm.tahun_checkpoint" placeholder="Tahun checkpoint" :use-grouping="false" />
            <InputNumber v-model="pendapatanForm.mahasiswa_aktif" placeholder="Mahasiswa aktif" />
            <InputNumber v-model="pendapatanForm.ukt_per_semester" placeholder="UKT per semester" />
            <InputNumber v-model="pendapatanForm.ukt_tahunan_per_mhs" placeholder="UKT tahunan per mahasiswa" />
            <InputNumber v-model="pendapatanForm.pendapatan_ukt" placeholder="Pendapatan UKT" />
            <InputNumber v-model="pendapatanForm.persen_non_ukt" placeholder="Persen non-UKT" />
            <InputNumber v-model="pendapatanForm.pendapatan_non_ukt" placeholder="Pendapatan non-UKT" />
            <InputNumber v-model="pendapatanForm.total_pendapatan" placeholder="Total pendapatan" />
            <Button label="Simpan" @click="pendapatanForm.post(`/master/rip/${rip.id}/proyeksi-pendapatan`, { onSuccess: closeDialog })" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'sumber'" modal header="Proyeksi sumber dana" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <Select v-model="sumberForm.sumber_dana_id" :options="sumberDanas" option-label="nama" option-value="id" placeholder="Sumber dana" />
            <InputNumber v-model="sumberForm.tahun_checkpoint" placeholder="Tahun checkpoint" :use-grouping="false" />
            <InputNumber v-model="sumberForm.persen" placeholder="Persen" />
            <Textarea v-model="sumberForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="sumberForm.post(`/master/rip/${rip.id}/proyeksi-sumber-dana`, { onSuccess: closeDialog })" />
        </div>
    </Dialog>
    <Dialog :visible="dialog === 'alokasi'" modal header="Alokasi anggaran" class="w-full max-w-lg" @update:visible="closeDialog">
        <div class="grid gap-3">
            <InputText v-model="alokasiForm.komponen" placeholder="Komponen" />
            <InputNumber v-model="alokasiForm.tahun_checkpoint" placeholder="Tahun checkpoint" :use-grouping="false" />
            <InputNumber v-model="alokasiForm.persen" placeholder="Persen" />
            <InputNumber v-model="alokasiForm.nominal" placeholder="Nominal" />
            <Textarea v-model="alokasiForm.keterangan" placeholder="Keterangan" />
            <Button label="Simpan" @click="alokasiForm.post(`/master/rip/${rip.id}/alokasi-anggaran`, { onSuccess: closeDialog })" />
        </div>
    </Dialog>
</template>

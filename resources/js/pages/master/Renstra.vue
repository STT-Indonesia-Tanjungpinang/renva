<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';
import { computed, ref } from 'vue';
import { emptyForm } from '@/lib/emptyForm';

const props = defineProps<{
    renstras: Array<Record<string, any>>;
    rips: Array<Record<string, any>>;
    canManage: boolean;
}>();

const visible = ref(false);
const form = useForm({
    rip_id: null as number | null,
    rip_tahapan_id: null as number | null,
    nama: '',
    visi: '',
    tahun_mulai: null as number | null,
    tahun_selesai: null as number | null,
    status: 'draft',
});

const tahapanOptions = computed(() => props.rips.find((rip) => rip.id === form.rip_id)?.tahapans ?? []);

function openCreate() {
    emptyForm(form, {
        rip_id: null,
        rip_tahapan_id: null,
        nama: '',
        visi: '',
        tahun_mulai: null,
        tahun_selesai: null,
        status: 'draft',
    });
    visible.value = true;
}

function targetFor(indikator: Record<string, any>, tahapanId: number | null) {
    if (!tahapanId) return '—';
    const target = indikator.targets?.find((item: any) => item.rip_tahapan_id === tahapanId);
    return target?.nilai_teks || target?.nilai_numerik || '—';
}
</script>

<template>
    <Head title="Renstra" />
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Rencana Strategis</h1>
            <p class="text-sm text-slate-500">Renstra mewarisi misi, tujuan, dan sasaran dari RIP induk.</p>
        </div>
        <Button v-if="canManage" label="Tambah Renstra" icon="pi pi-plus" @click="openCreate" />
    </div>
    <div v-for="renstra in renstras" :key="renstra.id" class="mb-4 rounded-xl bg-white p-4 text-slate-800 shadow-sm dark:bg-slate-900 dark:text-slate-100">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <div class="font-semibold">{{ renstra.nama }}</div>
                <div class="text-sm text-slate-500">
                    {{ renstra.tahun_mulai }}–{{ renstra.tahun_selesai }}
                    <span v-if="renstra.rip"> · {{ renstra.rip.nama }}</span>
                    <span v-if="renstra.tahapan"> · {{ renstra.tahapan.tema }}</span>
                </div>
            </div>
            <Button v-if="canManage" icon="pi pi-trash" text severity="danger" @click="router.delete(`/master/renstra/${renstra.id}`)" />
        </div>
        <div v-for="misi in renstra.rip?.misis ?? []" :key="misi.id" class="mb-3 rounded border p-3">
            <strong>{{ misi.kode }} · {{ misi.nama }}</strong>
            <div v-for="tujuan in misi.tujuans" :key="tujuan.id" class="ml-3 mt-2">
                <div class="text-sm">{{ tujuan.kode }} · {{ tujuan.nama }}</div>
                <div v-for="sasaran in tujuan.sasarans" :key="sasaran.id" class="ml-3 mt-1 text-sm text-slate-600">
                    {{ sasaran.kode }} · {{ sasaran.nama }}
                    <ul class="ml-4 list-disc">
                        <li v-for="indikator in sasaran.indikators" :key="indikator.id">
                            {{ indikator.iku?.kode }} · {{ indikator.iku?.nama }}
                            (target periode: {{ targetFor(indikator, renstra.rip_tahapan_id) }})
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <p v-if="!renstra.rip?.misis?.length" class="text-sm text-slate-500">RIP induk belum memiliki misi.</p>
    </div>
    <Dialog v-model:visible="visible" modal header="Renstra" class="w-full max-w-lg">
        <div class="grid gap-3">
            <Select v-model="form.rip_id" :options="rips" option-label="nama" option-value="id" placeholder="RIP induk" />
            <Select v-model="form.rip_tahapan_id" :options="tahapanOptions" option-label="tema" option-value="id" placeholder="Tahapan / periode" show-clear />
            <InputText v-model="form.nama" placeholder="Nama Renstra" />
            <Textarea v-model="form.visi" placeholder="Visi (opsional, default mengikuti RIP)" />
            <InputNumber v-model="form.tahun_mulai" placeholder="Tahun mulai" :use-grouping="false" />
            <InputNumber v-model="form.tahun_selesai" placeholder="Tahun selesai" :use-grouping="false" />
            <Select v-model="form.status" :options="['draft', 'aktif', 'selesai']" />
            <Button label="Simpan" @click="form.post('/master/renstra', { onSuccess: () => (visible = false) })" />
        </div>
    </Dialog>
</template>

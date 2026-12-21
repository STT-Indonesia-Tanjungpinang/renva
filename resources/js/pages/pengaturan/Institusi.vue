<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import ColorPicker from 'primevue/colorpicker';
import InputNumber from 'primevue/inputnumber';
import InputText from 'primevue/inputtext';
import Select from 'primevue/select';
import Textarea from 'primevue/textarea';

const props = defineProps<{
    institution: Record<string, any>;
    rips: Array<{ id: number; nama: string; tahun_mulai: number; tahun_selesai: number }>;
    renstras: Array<{ id: number; nama: string; tahun_mulai: number; tahun_selesai: number }>;
}>();

function withHash(value: string | null | undefined, fallback: string): string {
    const raw = (value || fallback).replace('#', '');
    return `#${raw}`;
}

const form = useForm({
    nama: props.institution.nama ?? '',
    singkatan: props.institution.singkatan ?? '',
    alamat: props.institution.alamat ?? '',
    telepon: props.institution.telepon ?? '',
    website: props.institution.website ?? '',
    warna_primary: withHash(props.institution.warna_primary, '1E3A5F'),
    warna_secondary: withHash(props.institution.warna_secondary, '0F766E'),
    warna_accent: withHash(props.institution.warna_accent, 'C9A227'),
    tahun_anggaran_aktif: props.institution.tahun_anggaran_aktif,
    rip_aktif_id: props.institution.rip_aktif_id,
    renstra_aktif_id: props.institution.renstra_aktif_id,
    fisik_tercapai: props.institution.fisik_tercapai,
    fisik_on_track: props.institution.fisik_on_track,
    fisik_perhatian: props.institution.fisik_perhatian,
    serapan_baik: props.institution.serapan_baik,
    serapan_cukup: props.institution.serapan_cukup,
    label_program_penunjang: props.institution.label_program_penunjang,
    logo: null as File | null,
});

function submit() {
    form.post('/pengaturan/institusi', { forceFormData: true });
}
</script>

<template>
    <Head title="Pengaturan Institusi" />
    <h1 class="mb-4 text-2xl font-semibold">Pengaturan Institusi</h1>
    <form class="grid gap-4 rounded-xl bg-white p-4 shadow-sm md:grid-cols-2" @submit.prevent="submit">
        <div>
            <label class="mb-1 block text-sm">Nama institusi</label>
            <InputText v-model="form.nama" class="w-full" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Singkatan</label>
            <InputText v-model="form.singkatan" class="w-full" />
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm">Alamat</label>
            <Textarea v-model="form.alamat" class="w-full" rows="2" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Telepon</label>
            <InputText v-model="form.telepon" class="w-full" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Website</label>
            <InputText v-model="form.website" class="w-full" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Logo</label>
            <input type="file" accept="image/*" @change="form.logo = ($event.target as HTMLInputElement).files?.[0] ?? null" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Tahun anggaran aktif</label>
            <InputNumber v-model="form.tahun_anggaran_aktif" class="w-full" :use-grouping="false" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Warna primary</label>
            <div class="flex items-center gap-2">
                <ColorPicker :model-value="form.warna_primary.replace('#', '')" @update:model-value="form.warna_primary = withHash(String($event), '1E3A5F')" />
                <InputText v-model="form.warna_primary" class="w-full" />
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm">Warna secondary</label>
            <div class="flex items-center gap-2">
                <ColorPicker :model-value="form.warna_secondary.replace('#', '')" @update:model-value="form.warna_secondary = withHash(String($event), '0F766E')" />
                <InputText v-model="form.warna_secondary" class="w-full" />
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm">Warna accent</label>
            <div class="flex items-center gap-2">
                <ColorPicker :model-value="form.warna_accent.replace('#', '')" @update:model-value="form.warna_accent = withHash(String($event), 'C9A227')" />
                <InputText v-model="form.warna_accent" class="w-full" />
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm">RIP aktif</label>
            <Select v-model="form.rip_aktif_id" :options="rips" option-label="nama" option-value="id" class="w-full" show-clear />
        </div>
        <div>
            <label class="mb-1 block text-sm">Renstra aktif</label>
            <Select v-model="form.renstra_aktif_id" :options="renstras" option-label="nama" option-value="id" class="w-full" show-clear />
        </div>
        <div>
            <label class="mb-1 block text-sm">Label program penunjang</label>
            <InputText v-model="form.label_program_penunjang" class="w-full" />
        </div>
        <div>
            <label class="mb-1 block text-sm">Ambang fisik tercapai / on-track / perhatian</label>
            <div class="grid grid-cols-3 gap-2">
                <InputNumber v-model="form.fisik_tercapai" />
                <InputNumber v-model="form.fisik_on_track" />
                <InputNumber v-model="form.fisik_perhatian" />
            </div>
        </div>
        <div>
            <label class="mb-1 block text-sm">Ambang serapan baik / cukup</label>
            <div class="grid grid-cols-2 gap-2">
                <InputNumber v-model="form.serapan_baik" />
                <InputNumber v-model="form.serapan_cukup" />
            </div>
        </div>
        <div class="md:col-span-2">
            <Button type="submit" label="Simpan pengaturan" :loading="form.processing" />
        </div>
    </form>
</template>

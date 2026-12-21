<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Card from 'primevue/card';
import Chart from 'primevue/chart';
import ProgressBar from 'primevue/progressbar';
import Tag from 'primevue/tag';
import { computed } from 'vue';
import { formatRupiah } from '@/composables/useInstitutionTheme';

const props = defineProps<{
    tahun: number | null;
    stats: {
        kegiatan: number;
        fisik: number;
        pagu: number;
        realisasi_anggaran: number;
        serapan: number;
        status_fisik: string;
        status_serapan: string;
    };
    perBidang: Array<{ bidang: string; pagu: number; serapan: number; fisik: number }>;
    rip: { nama: string; tahun_mulai: number; tahun_selesai: number; tahapans: Array<{ tema: string; periode: string; status: string }> } | null;
}>();

const chartData = computed(() => ({
    labels: props.perBidang.map((item) => item.bidang),
    datasets: [
        {
            label: 'Capaian fisik (%)',
            backgroundColor: '#0F766E',
            data: props.perBidang.map((item) => item.fisik),
        },
        {
            label: 'Serapan (%)',
            backgroundColor: '#1E3A5F',
            data: props.perBidang.map((item) =>
                item.pagu ? Math.round((item.serapan / item.pagu) * 100) : 0,
            ),
        },
    ],
}));
</script>

<template>
    <Head title="Dashboard" />

    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Dashboard</h1>
        <p class="text-sm text-slate-500">
            Pemantauan capaian fisik dan serapan anggaran
            <span v-if="tahun">tahun {{ tahun }}</span>
        </p>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <Card>
            <template #title>Kegiatan</template>
            <template #content>
                <div class="text-3xl font-semibold">{{ stats.kegiatan }}</div>
            </template>
        </Card>
        <Card>
            <template #title>Capaian fisik</template>
            <template #content>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-3xl font-semibold">{{ stats.fisik }}%</span>
                    <Tag :value="stats.status_fisik" />
                </div>
                <ProgressBar :value="stats.fisik" />
            </template>
        </Card>
        <Card>
            <template #title>Pagu vs realisasi</template>
            <template #content>
                <div class="text-sm">Pagu: {{ formatRupiah(stats.pagu) }}</div>
                <div class="text-sm">Realisasi: {{ formatRupiah(stats.realisasi_anggaran) }}</div>
            </template>
        </Card>
        <Card>
            <template #title>Serapan anggaran</template>
            <template #content>
                <div class="mb-2 flex items-center justify-between">
                    <span class="text-3xl font-semibold">{{ stats.serapan }}%</span>
                    <Tag :value="stats.status_serapan" />
                </div>
                <ProgressBar :value="Math.min(stats.serapan, 100)" />
            </template>
        </Card>
    </div>

    <div class="mt-6 grid gap-4 xl:grid-cols-3">
        <Card class="xl:col-span-2">
            <template #title>Capaian per bidang</template>
            <template #content>
                <Chart v-if="perBidang.length" type="bar" :data="chartData" class="h-80" />
                <p v-else class="text-sm text-slate-500">Belum ada data bidang. Isi master data dan RKAT terlebih dahulu.</p>
            </template>
        </Card>
        <Card>
            <template #title>Tahapan RIP</template>
            <template #content>
                <div v-if="rip">
                    <div class="mb-3 font-medium">{{ rip.nama }} ({{ rip.tahun_mulai }}–{{ rip.tahun_selesai }})</div>
                    <ul class="space-y-2">
                        <li v-for="tahapan in rip.tahapans" :key="tahapan.tema" class="flex items-center justify-between text-sm">
                            <span>{{ tahapan.tema }} · {{ tahapan.periode }}</span>
                            <Tag :value="tahapan.status" :severity="tahapan.status === 'aktif' ? 'success' : 'secondary'" />
                        </li>
                    </ul>
                </div>
                <p v-else class="text-sm text-slate-500">RIP belum ditetapkan.</p>
            </template>
        </Card>
    </div>
</template>

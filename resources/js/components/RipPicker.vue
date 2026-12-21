<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import Select from 'primevue/select';

const props = defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    path: string;
}>();

function changeRip(ripId: number) {
    router.get(props.path, { rip_id: ripId }, { preserveState: true });
}
</script>

<template>
    <div class="mb-4 grid gap-3 md:grid-cols-[minmax(0,20rem)_1fr] md:items-end">
        <div>
            <div class="mb-1 text-xs font-medium uppercase tracking-wide text-slate-500">Periode RIP</div>
            <Select
                :model-value="rip?.id ?? null"
                :options="rips"
                option-label="nama"
                option-value="id"
                placeholder="Pilih RIP"
                class="w-full"
                @update:model-value="changeRip"
            />
        </div>
        <p v-if="!rips.length" class="text-sm text-slate-500">Belum ada RIP. Buat dokumen induk di menu Periode RIP.</p>
        <p v-else-if="rip" class="text-sm text-slate-500">{{ rip.tahun_mulai }}–{{ rip.tahun_selesai }}</p>
    </div>
</template>

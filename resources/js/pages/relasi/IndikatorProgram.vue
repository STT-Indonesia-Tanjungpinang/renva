<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import MultiSelect from 'primevue/multiselect';

defineProps<{
    programs: Array<Record<string, any>>;
    ikus: Array<Record<string, any>>;
    canManage: boolean;
}>();

function save(program: Record<string, any>, ikuIds: number[]) {
    router.put(`/relasi/program/${program.id}/indikator`, { iku_ids: ikuIds });
}
</script>

<template>
    <Head title="Indikator Program" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Indikator Program</h1>
        <p class="text-sm text-slate-500">Satu indikator katalog bisa dipasang langsung ke program.</p>
    </div>
    <DataTable :value="programs" class="bg-white">
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Program" />
        <Column header="Indikator">
            <template #body="{ data }">
                <MultiSelect
                    :model-value="data.ikus?.map((iku: any) => iku.id) ?? []"
                    :options="ikus"
                    option-label="nama"
                    option-value="id"
                    placeholder="Pilih indikator"
                    class="w-full"
                    :disabled="!canManage"
                    @update:model-value="save(data, $event)"
                />
            </template>
        </Column>
    </DataTable>
</template>

<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import MultiSelect from 'primevue/multiselect';
import RipPicker from '@/components/RipPicker.vue';

defineProps<{
    rips: Array<Record<string, any>>;
    rip: Record<string, any> | null;
    arahKebijakans: Array<Record<string, any>>;
    programs: Array<Record<string, any>>;
    canManage: boolean;
}>();

function save(arah: Record<string, any>, programIds: number[]) {
    router.put(`/master/arah-kebijakan/${arah.id}/programs`, { program_ids: programIds });
}
</script>

<template>
    <Head title="Program Kebijakan" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Program Kebijakan</h1>
        <p class="text-sm text-slate-500">Petakan arah kebijakan ke satu atau beberapa program.</p>
    </div>
    <RipPicker :rips="rips" :rip="rip" path="/relasi/program-kebijakan" />
    <DataTable :value="arahKebijakans" class="bg-white">
        <Column field="kode" header="Kode" />
        <Column field="judul" header="Arah Kebijakan" />
        <Column header="Program">
            <template #body="{ data }">
                <MultiSelect
                    :model-value="data.programs?.map((program: any) => program.id) ?? []"
                    :options="programs"
                    option-label="nama"
                    option-value="id"
                    placeholder="Pilih program"
                    class="w-full"
                    :disabled="!canManage"
                    @update:model-value="save(data, $event)"
                />
            </template>
        </Column>
    </DataTable>
</template>

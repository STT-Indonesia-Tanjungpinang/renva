<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Column from 'primevue/column';
import TreeTable from 'primevue/treetable';

defineProps<{
    tree: Array<Record<string, unknown>>;
}>();
</script>

<template>
    <Head title="Pohon Kinerja" />
    <div class="mb-4">
        <h1 class="text-2xl font-semibold">Pohon Kinerja</h1>
        <p class="text-sm text-slate-500">Cascade RIP → Misi → Tujuan → Sasaran → IKU / Program → Unit</p>
    </div>
    <TreeTable :value="tree" class="bg-white">
        <Column field="jenis" header="Jenis" expander />
        <Column field="kode" header="Kode" />
        <Column field="nama" header="Nama" />
    </TreeTable>
</template>

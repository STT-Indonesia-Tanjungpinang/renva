<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import Button from 'primevue/button';
import { computed } from 'vue';
import { applyInstitutionTheme } from '@/composables/useInstitutionTheme';

const page = usePage();
const institution = computed(() => page.props.institution as Record<string, any> | null);
const roles = computed(() => (page.props.auth as any)?.roles ?? []);
const user = computed(() => (page.props.auth as any)?.user);
const currentUrl = computed(() => page.url.split('?')[0]);

applyInstitutionTheme(institution.value);

const isAdmin = computed(() => roles.value.includes('super-admin'));
const canMonitor = computed(() =>
    ['super-admin', 'pimpinan', 'spmi', 'spi', 'unit', 'yayasan'].some((role) =>
        roles.value.includes(role),
    ),
);

type NavItem = { label: string; href: string; show?: boolean };
type NavGroup = { title?: string; items: NavItem[]; show?: boolean };

const groups = computed(() => {
    const items: NavGroup[] = [
        {
            items: [{ label: 'Dashboard', href: '/dashboard' }],
        },
        {
            title: 'Data Master',
            show: isAdmin.value,
            items: [                
                { label: 'Indikator Kinerja', href: '/master/ikus' },                
                { label: 'Periode Anggaran', href: '/master/periode' },
                { label: 'Sumber Dana', href: '/master/sumber-dana' },
            ],
        },
        {
            title: 'RIP',
            show: isAdmin.value,
            items: [
                { label: 'Periode RIP', href: '/master/rip' },
                { label: 'Indikator Kinerja', href: '/master/ikus' },
                { label: 'Visi', href: '/master/visi' },
                { label: 'Misi', href: '/master/misi' },
                { label: 'Tujuan', href: '/master/tujuan' },
                { label: 'Sasaran', href: '/master/sasaran' },
                { label: 'Strategi', href: '/master/strategi' },
                { label: 'Arah Kebijakan', href: '/master/arah-kebijakan' },
                { label: 'Unit', href: '/master/units' },
                { label: 'Urusan', href: '/master/urusans' },
                { label: 'Program', href: '/master/programs' },
                { label: 'Renstra', href: '/master/renstra' },
                { label: 'Periode Anggaran', href: '/master/periode' },
                { label: 'Sumber Dana', href: '/master/sumber-dana' },
            ],
        },
        {
            title: 'Relasi',
            show: isAdmin.value,
            items: [
                { label: 'Program Kebijakan', href: '/relasi/program-kebijakan' },
                { label: 'Indikator Tujuan', href: '/relasi/indikator-tujuan' },
                { label: 'Indikator Sasaran', href: '/relasi/indikator-sasaran' },
                { label: 'Indikator Program', href: '/relasi/indikator-program' },
                { label: 'Pagu Indikatif Program', href: '/relasi/pagu-program' },
            ],
        },
        {
            title: 'Realisasi',
            show: canMonitor.value,
            items: [
                { label: 'Indikator Tujuan', href: '/realisasi/indikator-tujuan' },
                { label: 'Indikator Sasaran', href: '/realisasi/indikator-sasaran' },
                { label: 'Monitoring Sub Kegiatan', href: '/monitoring' },
            ],
        },
        {
            title: 'Realisasi per Urusan',
            show: canMonitor.value,
            items: [
                { label: 'Indikator Program', href: '/realisasi/urusan/indikator-program' },
                { label: 'Pagu Program', href: '/realisasi/urusan/pagu-program' },
            ],
        },
        {
            title: 'Realisasi per Unit',
            show: canMonitor.value,
            items: [
                { label: 'Indikator Program', href: '/realisasi/unit/indikator-program' },
                { label: 'Pagu Program', href: '/realisasi/unit/pagu-program' },
            ],
        },
        {
            title: 'Operasional',
            items: [{ label: 'RKAT', href: '/rkat' }],
        },
        {
            title: 'Report',
            show: canMonitor.value,
            items: [
                { label: 'Pohon Kinerja', href: '/pohon-kinerja' },
                { label: 'Laporan Tahunan', href: '/laporan/tahunan' },
            ],
        },
        {
            title: 'Pengaturan',
            show: isAdmin.value,
            items: [
                { label: 'Institusi', href: '/pengaturan/institusi' },
                { label: 'Pengguna', href: '/users' },
            ],
        },
    ];

    return items
        .filter((group) => group.show !== false)
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => item.show !== false),
        }))
        .filter((group) => group.items.length);
});

function isActive(href: string) {
    if (href === '/dashboard') {
        return currentUrl.value === '/dashboard';
    }

    return currentUrl.value === href || currentUrl.value.startsWith(`${href}/`);
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100">
        <aside
            class="fixed inset-y-0 left-0 z-20 hidden w-72 flex-col text-white md:flex"
            :style="{ background: 'var(--renva-primary)' }"
        >
            <div class="flex items-center gap-3 border-b border-white/10 px-4 py-4">
                <img
                    v-if="institution?.logo_url"
                    :src="institution.logo_url"
                    alt="Logo institusi"
                    class="h-10 w-10 rounded bg-white object-contain p-1"
                />
                <div
                    v-else
                    class="flex h-10 w-10 items-center justify-center rounded bg-white/15 text-sm font-semibold"
                >
                    {{ institution?.singkatan || 'RV' }}
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold">
                        {{ institution?.nama || 'RENVA' }}
                    </div>
                    <div class="truncate text-xs text-white/70">Rencana & Evaluasi</div>
                </div>
            </div>
            <nav class="flex-1 overflow-y-auto p-3">
                <div v-for="(group, index) in groups" :key="group.title || index" class="mb-3">
                    <div
                        v-if="group.title"
                        class="mb-1 px-3 text-sm font-semibold uppercase tracking-wide text-white/60"
                    >
                        {{ group.title }}
                    </div>
                    <Link
                        v-for="item in group.items"
                        :key="item.href"
                        :href="item.href"
                        class="mb-0.5 flex items-center rounded-md px-3 py-2 text-base hover:bg-white/10"
                        :class="isActive(item.href) ? 'bg-white/15 font-medium' : ''"
                    >
                        {{ item.label }}
                    </Link>
                </div>
            </nav>
        </aside>

        <div class="md:pl-72">
            <nav class="flex gap-2 overflow-x-auto border-b bg-white px-3 py-2 md:hidden dark:border-slate-800 dark:bg-slate-900">
                <template v-for="group in groups" :key="group.title || 'utama'">
                    <Link
                        v-for="item in group.items"
                        :key="item.href"
                        :href="item.href"
                        class="shrink-0 rounded-full px-3 py-1 text-sm"
                        :style="{ background: 'var(--renva-primary)', color: 'white' }"
                    >
                        {{ item.label }}
                    </Link>
                </template>
            </nav>
            <header class="sticky top-0 z-10 flex items-center justify-between border-b bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <div class="text-sm font-medium">
                        {{ institution?.nama || 'Lengkapi profil institusi' }}
                    </div>
                    <div class="text-xs text-slate-500">
                        Tahun anggaran:
                        {{ institution?.tahun_anggaran_aktif || 'belum ditetapkan' }}
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden text-sm sm:inline">{{ user?.name }}</span>
                    <Button label="Keluar" icon="pi pi-sign-out" severity="secondary" size="small" @click="logout" />
                </div>
            </header>
            <main class="p-4 md:p-6">
                <slot />
            </main>
        </div>
    </div>
</template>

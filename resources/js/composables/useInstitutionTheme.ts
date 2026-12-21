import { updatePreset } from '@primeuix/themes';

type InstitutionTheme = {
    warna_primary?: string | null;
    warna_secondary?: string | null;
    warna_accent?: string | null;
};

function clamp(value: number): number {
    return Math.max(0, Math.min(255, Math.round(value)));
}

function hexToRgb(hex: string): { r: number; g: number; b: number } {
    const normalized = hex.replace('#', '');
    return {
        r: parseInt(normalized.slice(0, 2), 16),
        g: parseInt(normalized.slice(2, 4), 16),
        b: parseInt(normalized.slice(4, 6), 16),
    };
}

function rgbToHex(r: number, g: number, b: number): string {
    return `#${[r, g, b]
        .map((channel) => clamp(channel).toString(16).padStart(2, '0'))
        .join('')}`;
}

function mix(hex: string, target: number, amount: number): string {
    const { r, g, b } = hexToRgb(hex);
    return rgbToHex(
        r + (target - r) * amount,
        g + (target - g) * amount,
        b + (target - b) * amount,
    );
}

function palette(hex: string): Record<string, string> {
    return {
        50: mix(hex, 255, 0.92),
        100: mix(hex, 255, 0.84),
        200: mix(hex, 255, 0.68),
        300: mix(hex, 255, 0.48),
        400: mix(hex, 255, 0.24),
        500: hex,
        600: mix(hex, 0, 0.12),
        700: mix(hex, 0, 0.24),
        800: mix(hex, 0, 0.36),
        900: mix(hex, 0, 0.48),
        950: mix(hex, 0, 0.6),
    };
}

export function applyInstitutionTheme(institution?: InstitutionTheme | null): void {
    const primary = institution?.warna_primary || '#1E3A5F';
    const secondary = institution?.warna_secondary || '#0F766E';
    const accent = institution?.warna_accent || '#C9A227';

    document.documentElement.style.setProperty('--renva-primary', primary);
    document.documentElement.style.setProperty('--renva-secondary', secondary);
    document.documentElement.style.setProperty('--renva-accent', accent);

    updatePreset({
        semantic: {
            primary: palette(primary),
        },
    });
}

export function formatRupiah(value: number | string | null | undefined): string {
    const amount = Number(value ?? 0);
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount);
}

/**
 * Warna khas setiap komponen PPI (M1–M13) agar tampilan per komponen lebih berwarna dan mudah dikenali.
 */
export type ModuleTheme = {
    /** Warna awal gradien. */
    from: string;
    /** Warna akhir gradien (lebih gelap). */
    to: string;
};

const THEMES: Record<string, ModuleTheme> = {
    M1: { from: '#1e88e5', to: '#0d47a1' }, // biru
    M2: { from: '#00acc1', to: '#00838f' }, // sian
    M3: { from: '#26a69a', to: '#00695c' }, // toska
    M4: { from: '#7e57c2', to: '#4527a0' }, // ungu
    M5: { from: '#43a047', to: '#1b5e20' }, // hijau
    M6: { from: '#f9a825', to: '#e65100' }, // kuning-jingga
    M7: { from: '#ec407a', to: '#ad1457' }, // merah muda
    M8: { from: '#ef5350', to: '#b71c1c' }, // merah
    M9: { from: '#5c6bc0', to: '#283593' }, // nila
    M10: { from: '#29b6f6', to: '#0277bd' }, // biru muda
    M11: { from: '#ff7043', to: '#bf360c' }, // oranye
    M12: { from: '#ab47bc', to: '#6a1b9a' }, // violet
    M13: { from: '#26c6da', to: '#006064' }, // aqua
};

export function moduleTheme(code?: string | null): ModuleTheme {
    return (code && THEMES[code]) || THEMES.M1;
}

/** Gradien penuh untuk banner/pita komponen. */
export function moduleGradient(code?: string | null): string {
    const t = moduleTheme(code);
    return `linear-gradient(135deg, ${t.from}, ${t.to})`;
}

/** Latar lembut berwarna komponen untuk kartu. */
export function moduleSoft(code?: string | null, percent = 12): string {
    return `color-mix(in oklab, ${moduleTheme(code).from} ${percent}%, white)`;
}

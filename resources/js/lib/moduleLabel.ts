/**
 * Nama singkat modul untuk label grafik, tanpa kode M1–M13.
 * "Alat Pelindung Diri (APD)" → "APD", "Kebersihan Tangan (Hand Hygiene)" → "Kebersihan Tangan",
 * selain itu dua kata pertama ("Konsep PPI dan HAIs" → "Konsep PPI").
 */
export function shortModuleTitle(title: string): string {
    const acronym = title.match(/\(([A-Z]{2,5})\)/);
    if (acronym) return acronym[1];

    return title
        .replace(/\s*\(.*?\)\s*/g, ' ')
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .join(' ');
}

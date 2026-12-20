<script setup lang="ts">
import { computed } from 'vue';

/**
 * Logo ilustrasi untuk setiap modul PPI (M1–M13), gaya ikon flat biru bergaris navy
 * seperti desain "Alur Belajar SERUNI-IPC". Markup SVG statis (tidak berasal dari input pengguna).
 */
const props = withDefaults(
    defineProps<{ code: string; size?: number; title?: string }>(),
    { size: 64 },
);

const O = '#0d3b66'; // garis tepi
const SKIN = '#f8c9a0';

const drop = (x: number, y: number, s: number, fill = '#4fc3f7') =>
    `<path d="M${x} ${y - s * 1.5}C${x + s} ${y - s * 0.2} ${x + s} ${y + s} ${x} ${y + s}C${x - s} ${y + s} ${x - s} ${y - s * 0.2} ${x} ${y - s * 1.5}Z" fill="${fill}" stroke="${O}" stroke-width="1.1"/>`;

const virus = (x: number, y: number, r: number, fill = '#ef5350') => {
    let spikes = '';
    for (let k = 0; k < 8; k++) {
        const a = (Math.PI / 4) * k;
        const x1 = x + Math.cos(a) * r;
        const y1 = y + Math.sin(a) * r;
        const x2 = x + Math.cos(a) * (r + 2.6);
        const y2 = y + Math.sin(a) * (r + 2.6);
        spikes += `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="${O}" stroke-width="1.1"/><circle cx="${x2}" cy="${y2}" r="1.1" fill="${fill}" stroke="${O}" stroke-width="0.8"/>`;
    }
    return `${spikes}<circle cx="${x}" cy="${y}" r="${r}" fill="${fill}" stroke="${O}" stroke-width="1.2"/><circle cx="${x - r / 3}" cy="${y - r / 3}" r="${r / 4}" fill="#fff" opacity="0.6"/>`;
};

const sparkle = (x: number, y: number, s: number, fill = '#ffca28') =>
    `<path d="M${x} ${y - s}Q${x} ${y} ${x + s} ${y}Q${x} ${y} ${x} ${y + s}Q${x} ${y} ${x - s} ${y}Q${x} ${y} ${x} ${y - s}Z" fill="${fill}"/>`;

const logos: Record<string, string> = {
    // Konsep PPI & HAIs: perisai pelindung dengan virus di sekitarnya.
    M1: `${virus(15, 19, 4.2)}${virus(50, 47, 3.6, '#ab47bc')}
        <path d="M32 11l15 5.5v11.5c0 10.5-6.4 19-15 22-8.6-3-15-11.5-15-22V16.5z" fill="#1e88e5" stroke="${O}" stroke-width="1.6"/>
        <path d="M32 15.5l11 4v8.8c0 8-4.7 14.6-11 17.2-6.3-2.6-11-9.2-11-17.2v-8.8z" fill="#64b5f6"/>
        <path d="M29 21.5h6v5.2h5.2v6H35v5.2h-6v-5.2h-5.2v-6H29z" fill="#fff" stroke="${O}" stroke-width="1.2"/>`,

    // Kebersihan tangan: telapak tangan dengan busa sabun dan air.
    M2: `<rect x="12.5" y="27" width="6" height="15" rx="3" fill="${SKIN}" stroke="${O}" stroke-width="1.4" transform="rotate(-38 15.5 34.5)"/>
        <rect x="21" y="15" width="5.4" height="18" rx="2.7" fill="${SKIN}" stroke="${O}" stroke-width="1.4"/>
        <rect x="26.6" y="11" width="5.4" height="22" rx="2.7" fill="${SKIN}" stroke="${O}" stroke-width="1.4"/>
        <rect x="32.2" y="12" width="5.4" height="21" rx="2.7" fill="${SKIN}" stroke="${O}" stroke-width="1.4"/>
        <rect x="37.8" y="16" width="5.4" height="17" rx="2.7" fill="${SKIN}" stroke="${O}" stroke-width="1.4"/>
        <rect x="20" y="25" width="24" height="21" rx="8" fill="${SKIN}" stroke="${O}" stroke-width="1.4"/>
        <rect x="20" y="44" width="24" height="9" rx="3" fill="#1e88e5" stroke="${O}" stroke-width="1.4"/>
        <circle cx="49" cy="21" r="4.2" fill="#e1f5fe" stroke="#29b6f6" stroke-width="1.3"/>
        <circle cx="53" cy="30" r="3" fill="#e1f5fe" stroke="#29b6f6" stroke-width="1.2"/>
        <circle cx="46" cy="12.5" r="2.6" fill="#e1f5fe" stroke="#29b6f6" stroke-width="1.1"/>
        <circle cx="27" cy="33" r="3" fill="#fff" stroke="#29b6f6" stroke-width="1"/>
        <circle cx="33" cy="37" r="2.2" fill="#fff" stroke="#29b6f6" stroke-width="1"/>
        ${drop(12, 18, 2.6)}${drop(52, 44, 2.2)}`,

    // APD: tenaga kesehatan bertopi bedah, masker, dan pelindung wajah.
    M3: `<path d="M13 56c0-11 8.5-17.5 19-17.5S51 45 51 56z" fill="#1e88e5" stroke="${O}" stroke-width="1.6"/>
        <path d="M27 38.5l5 8 5-8" fill="#90caf9" stroke="${O}" stroke-width="1.2"/>
        <circle cx="32" cy="26" r="10" fill="${SKIN}" stroke="${O}" stroke-width="1.5"/>
        <path d="M21.5 23c0-9 21-9 21 0z" fill="#26a69a" stroke="${O}" stroke-width="1.4"/>
        <circle cx="28.5" cy="25" r="1.2" fill="${O}"/><circle cx="35.5" cy="25" r="1.2" fill="${O}"/>
        <rect x="24.5" y="27.5" width="15" height="8.5" rx="3" fill="#e3f2fd" stroke="${O}" stroke-width="1.3"/>
        <path d="M26.5 30.5h11M26.5 33h11" stroke="#90caf9" stroke-width="1"/>
        <path d="M24.5 29l-3-1.5M39.5 29l3-1.5" stroke="${O}" stroke-width="1"/>
        <rect x="19.5" y="16" width="25" height="23" rx="7" fill="#b3e5fc" fill-opacity="0.35" stroke="#29b6f6" stroke-width="1.4"/>
        ${sparkle(50, 16, 3.5, '#fff59d')}`,

    // Dekontaminasi peralatan: botol semprot disinfektan dan kilau bersih.
    M4: `<rect x="23" y="13.5" width="15" height="6.5" rx="2" fill="#0d47a1" stroke="${O}" stroke-width="1.3"/>
        <rect x="38" y="14.8" width="6" height="3.2" rx="1" fill="#1565c0" stroke="${O}" stroke-width="1"/>
        <path d="M30 20v4" stroke="${O}" stroke-width="1.3"/>
        <rect x="26" y="19.5" width="8" height="7" fill="#1e88e5" stroke="${O}" stroke-width="1.3"/>
        <rect x="21" y="26" width="18" height="27" rx="5" fill="#42a5f5" stroke="${O}" stroke-width="1.6"/>
        <rect x="24" y="33" width="12" height="11" rx="2" fill="#fff" stroke="${O}" stroke-width="1"/>
        <path d="M28.6 35.2h2.8v2.4h2.4v2.8h-2.4v2.4h-2.8v-2.4h-2.4v-2.8h2.4z" fill="#43a047"/>
        <circle cx="48" cy="13" r="1.3" fill="#4fc3f7"/><circle cx="51" cy="16.5" r="1.6" fill="#4fc3f7"/>
        <circle cx="48.5" cy="20" r="1.1" fill="#4fc3f7"/><circle cx="53.5" cy="12" r="1" fill="#4fc3f7"/>
        ${sparkle(14, 22, 4.5)}${sparkle(48, 44, 3.5)}${sparkle(13, 45, 2.6, '#81d4fa')}`,

    // Pengendalian lingkungan: daun hijau segar dengan tetes air.
    M5: `<path d="M30 55c3-9 11-14 24-12-2 9-11 14-24 12z" fill="#a5d6a7" stroke="${O}" stroke-width="1.3"/>
        <path d="M33 53c6-4 12-6 19-8" fill="none" stroke="#388e3c" stroke-width="1.1"/>
        <path d="M15 51C11 30 24 13 51 11c3 27-11 42-36 40z" fill="#66bb6a" stroke="${O}" stroke-width="1.6"/>
        <path d="M18 48C25 36 35 25 47 15" fill="none" stroke="#1b5e20" stroke-width="1.6" stroke-linecap="round"/>
        <path d="M24 39l-5-8M29 33l-3-10M35 27l-1-9M27 37l9 2M33 31l9 1M39 24l7 0" fill="none" stroke="#2e7d32" stroke-width="1.2" stroke-linecap="round"/>
        <path d="M22 41c1-6 4-11 9-15" fill="none" stroke="#c8e6c9" stroke-width="1.6" stroke-linecap="round" opacity="0.8"/>
        <path d="M15 51l-5 6" stroke="#2e7d32" stroke-width="2" stroke-linecap="round"/>
        ${drop(44, 31, 2.6)}${sparkle(53, 22, 3)}${sparkle(11, 20, 2.6, '#81d4fa')}`,

    // Pengelolaan limbah: tempat sampah infeksius kuning dengan simbol biohazard.
    M6: `<rect x="28" y="13.5" width="8" height="4" rx="2" fill="#f9a825" stroke="${O}" stroke-width="1.3"/>
        <rect x="18" y="17.5" width="28" height="5.5" rx="2" fill="#f9a825" stroke="${O}" stroke-width="1.5"/>
        <path d="M20.5 23h23l-2.6 30H23.1z" fill="#ffca28" stroke="${O}" stroke-width="1.6"/>
        <g fill="none" stroke="${O}" stroke-width="1.6">
            <circle cx="32" cy="34" r="3.6"/><circle cx="27.6" cy="41.5" r="3.6"/><circle cx="36.4" cy="41.5" r="3.6"/>
        </g>
        <circle cx="32" cy="39" r="1.6" fill="${O}"/>
        <path d="M24.5 49h15" stroke="${O}" stroke-width="1" opacity="0.5"/>
        <rect x="49" y="38" width="9" height="15" rx="2" fill="#ef5350" stroke="${O}" stroke-width="1.3"/>
        <path d="M51.5 41.5h4" stroke="#fff" stroke-width="1.4"/>
        <rect x="6" y="42" width="9" height="11" rx="2" fill="#ab47bc" stroke="${O}" stroke-width="1.3"/>`,

    // Penatalaksanaan linen: tumpukan linen terlipat dan keranjang cucian.
    M7: `<path d="M14 40h36l-3.5 14h-29z" fill="#90caf9" stroke="${O}" stroke-width="1.5"/>
        <path d="M18 44v7M24 44v7M30 44v7M36 44v7M42 44v7" stroke="#1e88e5" stroke-width="1.1"/>
        <rect x="16" y="33" width="32" height="7.5" rx="3" fill="#e3f2fd" stroke="${O}" stroke-width="1.4"/>
        <rect x="18" y="25.5" width="28" height="7.5" rx="3" fill="#42a5f5" stroke="${O}" stroke-width="1.4"/>
        <rect x="20" y="18" width="24" height="7.5" rx="3" fill="#bbdefb" stroke="${O}" stroke-width="1.4"/>
        <path d="M23 21.7h18M21 29.2h22M19 36.7h26" stroke="#fff" stroke-width="1" opacity="0.8"/>
        ${sparkle(51, 16, 3.5)}${sparkle(12, 22, 2.8, '#81d4fa')}`,

    // Perlindungan kesehatan petugas: perawat bertopi dengan perisai centang.
    M8: `<path d="M11 56c0-11 8.5-17.5 19-17.5S49 45 49 56z" fill="#42a5f5" stroke="${O}" stroke-width="1.6"/>
        <path d="M25 38.5l5 6 5-6" fill="#fff" stroke="${O}" stroke-width="1.2"/>
        <circle cx="30" cy="27" r="9.5" fill="${SKIN}" stroke="${O}" stroke-width="1.5"/>
        <path d="M20.5 25c-.5-6 3.5-11 9.5-11s10 5 9.5 11c-2-3.5-5.5-5-9.5-5s-7.5 1.5-9.5 5z" fill="#3e2723" stroke="${O}" stroke-width="1.2"/>
        <path d="M22 16.5l2-5h12l2 5c-5-1.6-11-1.6-16 0z" fill="#fff" stroke="${O}" stroke-width="1.3"/>
        <path d="M29 12.2h2v1.2h1.2v2H31v1.2h-2v-1.2h-1.2v-2H29z" fill="#ef5350"/>
        <circle cx="27" cy="27" r="1.1" fill="${O}"/><circle cx="33" cy="27" r="1.1" fill="${O}"/>
        <path d="M27.5 31c1.5 1.3 3.5 1.3 5 0" fill="none" stroke="${O}" stroke-width="1.1" stroke-linecap="round"/>
        <path d="M47 33l9 3.3v6.4c0 6-4 10.4-9 12-5-1.6-9-6-9-12v-6.4z" fill="#43a047" stroke="${O}" stroke-width="1.5"/>
        <path d="M42.8 44l3 3 5.6-6" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>`,

    // Penempatan pasien: ranjang rumah sakit dengan pasien dan tiang infus.
    M9: `<path d="M52 12v40" stroke="${O}" stroke-width="1.5"/>
        <rect x="48" y="12" width="8" height="10" rx="2" fill="#b3e5fc" stroke="${O}" stroke-width="1.2"/>
        <path d="M52 22c0 6-4 8-9 9" fill="none" stroke="#29b6f6" stroke-width="1.1"/>
        <rect x="8" y="26" width="4.5" height="26" rx="1.5" fill="#1565c0" stroke="${O}" stroke-width="1.3"/>
        <rect x="12" y="37" width="36" height="6" rx="2" fill="#1e88e5" stroke="${O}" stroke-width="1.4"/>
        <path d="M15 43v8M45 43v8" stroke="${O}" stroke-width="1.5"/>
        <circle cx="15" cy="52.5" r="2" fill="#fff" stroke="${O}" stroke-width="1.2"/><circle cx="45" cy="52.5" r="2" fill="#fff" stroke="${O}" stroke-width="1.2"/>
        <rect x="12.5" y="33" width="35" height="5" rx="2" fill="#e3f2fd" stroke="${O}" stroke-width="1.2"/>
        <ellipse cx="18.5" cy="31.5" rx="5" ry="2.8" fill="#fff" stroke="${O}" stroke-width="1.2"/>
        <circle cx="19" cy="27" r="4.2" fill="${SKIN}" stroke="${O}" stroke-width="1.3"/>
        <path d="M23 33h24v-3.5c0-3-2.5-5-5.5-5H28c-3 0-5 2-5 5z" fill="#4fc3f7" stroke="${O}" stroke-width="1.3"/>
        <path d="M30 13.5h6v2.5h2.5v6H36v2.5h-6V22h-2.5v-6H30z" fill="#ef5350" stroke="${O}" stroke-width="1" transform="translate(-5 -1) scale(0.9)"/>`,

    // Etika batuk & bersin: orang bermasker dengan percikan virus di sekitarnya.
    M10: `<path d="M11 58c0-11 8.5-17.5 19-17.5S49 47 49 58z" fill="#1e88e5" stroke="${O}" stroke-width="1.6"/>
        <circle cx="30" cy="27" r="11" fill="${SKIN}" stroke="${O}" stroke-width="1.5"/>
        <path d="M19 25c0-8 5-13 11-13s11 5 11 13c-2.6-3.6-6.5-5.4-11-5.4S21.6 21.4 19 25z" fill="#3e2723" stroke="${O}" stroke-width="1.2"/>
        <path d="M25 25.5q2-1.4 4 0M31 25.5q2-1.4 4 0" fill="none" stroke="${O}" stroke-width="1.2" stroke-linecap="round"/>
        <rect x="21" y="28" width="18" height="10" rx="4" fill="#e3f2fd" stroke="${O}" stroke-width="1.4"/>
        <path d="M23.5 31.2h13M23.5 34.4h13" stroke="#64b5f6" stroke-width="1"/>
        <path d="M21 30l-3-2.5M39 30l3-2.5" stroke="${O}" stroke-width="1.1" stroke-linecap="round"/>
        ${virus(51, 17, 3.4)}${virus(54, 33, 2.6, '#ab47bc')}${virus(10, 15, 2.4, '#43a047')}
        <g fill="#4fc3f7" stroke="${O}" stroke-width="0.8">
            <circle cx="45" cy="24" r="1.3"/><circle cx="47.5" cy="28.5" r="1"/><circle cx="44" cy="31" r="1.1"/>
        </g>
        <path d="M43 20l-3 4M45 36l-4-2" stroke="#ef5350" stroke-width="1.6" stroke-linecap="round"/>`,

    // Praktik menyuntik yang aman: spuit dan safety box.
    M11: `<g transform="rotate(-40 30 30)">
            <rect x="6" y="25" width="3" height="11" rx="1" fill="#0d47a1" stroke="${O}" stroke-width="1"/>
            <rect x="9" y="28.5" width="9" height="4" fill="#1e88e5" stroke="${O}" stroke-width="1"/>
            <rect x="17" y="25.5" width="24" height="10" rx="2" fill="#e3f2fd" stroke="${O}" stroke-width="1.5"/>
            <rect x="25" y="27.5" width="15" height="6" rx="1" fill="#4fc3f7"/>
            <path d="M22 25.5v3M26 25.5v3M30 25.5v3M34 25.5v3M38 25.5v3" stroke="${O}" stroke-width="0.9"/>
            <rect x="41" y="28" width="4.5" height="5" rx="1" fill="#90caf9" stroke="${O}" stroke-width="1.1"/>
            <path d="M45.5 30.5h12" stroke="${O}" stroke-width="1.5" stroke-linecap="round"/>
        </g>
        <rect x="36" y="40" width="19" height="15" rx="2.5" fill="#ffca28" stroke="${O}" stroke-width="1.5"/>
        <path d="M36 45h19" stroke="${O}" stroke-width="1.2"/>
        <rect x="42" y="41.5" width="7" height="2" rx="1" fill="${O}"/>
        <path d="M41 49.5l3 2.5 6-5.5" fill="none" stroke="#2e7d32" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>`,

    // Lumbal pungsi yang aman: tulang belakang lumbal dengan jarum spinal steril.
    M12: `${[10, 19, 28, 37, 46]
        .map(
            (y, i) =>
                `<rect x="21" y="${y}" width="16" height="7" rx="2.5" fill="${i === 2 || i === 3 ? '#fff3e0' : '#ffe0b2'}" stroke="${O}" stroke-width="1.4"/><rect x="36" y="${y + 1.5}" width="6" height="4" rx="1.5" fill="#ffe0b2" stroke="${O}" stroke-width="1.1"/>`,
        )
        .join('')}
        ${[17, 26, 35, 44].map((y) => `<rect x="22.5" y="${y}" width="13" height="2" rx="1" fill="#90caf9"/>`).join('')}
        <circle cx="39" cy="35.5" r="3" fill="none" stroke="#ef5350" stroke-width="1.4"/>
        <path d="M58 43l-17-7" stroke="${O}" stroke-width="1.6" stroke-linecap="round"/>
        <rect x="55" y="40" width="6" height="5" rx="1.2" fill="#1e88e5" stroke="${O}" stroke-width="1.1" transform="rotate(22 58 42.5)"/>
        <text x="11" y="40" font-size="6" font-weight="700" fill="#1565c0">L3</text>
        <text x="11" y="49" font-size="6" font-weight="700" fill="#1565c0">L4</text>
        ${sparkle(51, 15, 3.2, '#81d4fa')}`,

    // Kewaspadaan transmisi: perisai dengan ikon kontak, droplet, dan udara.
    M13: `<path d="M32 9l17 6v12.5c0 12-7.3 21.5-17 25-9.7-3.5-17-13-17-25V15z" fill="#0d47a1" stroke="${O}" stroke-width="1.6"/>
        <path d="M32 13.5l13 4.6v9.6c0 9.4-5.6 16.8-13 19.6-7.4-2.8-13-10.2-13-19.6v-9.6z" fill="#1e88e5"/>
        ${drop(26, 25, 3, '#81d4fa')}
        <path d="M33 21.5c2.5 0 2.5-2.2 5-2.2s2.5 2.2 5 2.2M33 26.5c2.5 0 2.5-2.2 5-2.2s2.5 2.2 5 2.2" fill="none" stroke="#e1f5fe" stroke-width="1.6" stroke-linecap="round"/>
        <path d="M27.5 33.5v-2.8a1.4 1.4 0 012.8 0v-1.5a1.4 1.4 0 012.8 0v.8a1.4 1.4 0 012.8 0v1a1.4 1.4 0 012.8 0v5c0 3.3-2.2 5.5-5.4 5.5h-.8c-2.4 0-3.7-1-4.8-3l-2.1-3.8a1.3 1.3 0 012.2-1.3z" fill="${SKIN}" stroke="${O}" stroke-width="1.1"/>
        ${virus(10, 47, 3.4)}${virus(54, 47, 3, '#ab47bc')}`,
};

const markup = computed(() => logos[props.code] ?? logos.M1);
const gradientId = `ml-${Math.random().toString(36).slice(2, 8)}`;
</script>

<template>
    <svg
        :width="size"
        :height="size"
        viewBox="0 0 64 64"
        role="img"
        :aria-label="title ?? `Logo modul ${code}`"
        class="shrink-0"
    >
        <defs>
            <radialGradient :id="gradientId" cx="40%" cy="35%" r="70%">
                <stop offset="0%" stop-color="#ffffff" />
                <stop offset="100%" stop-color="#cfe8fc" />
            </radialGradient>
        </defs>
        <circle
            cx="32"
            cy="32"
            r="30.5"
            :fill="`url(#${gradientId})`"
            stroke="#90caf9"
            stroke-width="1.5"
        />
        <!-- eslint-disable-next-line vue/no-v-html -- ilustrasi SVG statis di atas -->
        <g v-html="markup" />
    </svg>
</template>

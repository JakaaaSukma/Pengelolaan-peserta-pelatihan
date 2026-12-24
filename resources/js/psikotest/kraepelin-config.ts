import type { Kode } from '../../../kraepelin-scoring.ts';

export type KraepelinMode = 'kraepelin';

export interface KraepelinModeConfig {
    mode: KraepelinMode;
    title: string;
    subtitle: string;
    jumlahLajur: number;
    intervalDetik: number;
    jedaPerpindahanDetik: number;
    durasiTotalMenit: number;
    durasiTotalDetik: number;
    durasiSesiDetik: number;
    angkaPerLajur: number;
    latihanAngka: number;
    hitungMundurDetik: number;
    arah: 'bawah_ke_atas';
}

export const KRAEPELIN_TEST_CONFIG: Record<KraepelinMode, KraepelinModeConfig> = {
    kraepelin: {
        mode: 'kraepelin',
        title: 'Tes Kraepelin',
        subtitle: 'Simulasi kecepatan, ketelitian, ritme, dan daya tahan kerja 50 lajur angka acak 1-9.',
        jumlahLajur: 50,
        intervalDetik: 15,
        jedaPerpindahanDetik: 1,
        durasiTotalMenit: 12.5,
        durasiTotalDetik: 50 * 15, // 750 detik waktu aktif kerja = 12,5 menit
        durasiSesiDetik: 50 * 15 + 49 * 1, // 799 detik total termasuk 49x jeda pindah lajur 1 detik
        angkaPerLajur: 35,
        latihanAngka: 10,
        hitungMundurDetik: 3,
        arah: 'bawah_ke_atas',
    },
};

export interface EducationNormPreset {
    key: string;
    label: string;
    kode: Kode;
}

export const EDUCATION_NORM_PRESETS: EducationNormPreset[] = [
    { key: 'smea', label: 'SMEA', kode: { panker: 1, janker: 1, hanker: 1, tianker: 1 } },
    { key: 'stm', label: 'STM / SMK Teknik', kode: { panker: 2, janker: 2, hanker: 2, tianker: 2 } },
    { key: 'sma', label: 'SMA IPA / IPS', kode: { panker: 3, janker: 3, hanker: 3, tianker: 3 } },
    { key: 'd3_ips', label: 'Sarjana Muda (IPS/Umum)', kode: { panker: 4, janker: 4, hanker: 4, tianker: 7 } },
    { key: 's1_ips', label: 'Sarjana (IPS/Sosial)', kode: { panker: 7, janker: 5, hanker: 7, tianker: 8 } },
    { key: 's1_ipa', label: 'Sarjana (IPA/Eksakta)', kode: { panker: 8, janker: 5, hanker: 6, tianker: 8 } },
];

export const DEFAULT_KODE: Kode = { panker: 3, janker: 3, hanker: 3, tianker: 3 };

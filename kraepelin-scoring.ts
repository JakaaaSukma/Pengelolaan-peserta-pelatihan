// Logika penilaian Kraepelin, mengikuti rumus dan makro file Excel.

/** Satu lajur: jawaban berurutan dari pasangan pertama sampai terakhir yang dicapai. null = dilewati. */
export type Lajur = { angka: number[]; jawaban: (number | null)[] }; // angka[0] = paling bawah
export type Kode = { panker: number; janker: number; hanker: number; tianker: number };

// Empat batas per kode pendidikan (kode 1 = baris pertama)
const NORMA = {
  panker: [[7.56,9.52,12.91,16.1],[7.4,9.71,14.73,16.63],[8.257,10.367,12.483,14.598],[6.708,9.975,12.723,15.808],
    [8.115,10.962,13.361,16.043],[8.945,11.404,14.296,16.495],[9.592,11.976,14.361,16.746],[10.499,12.735,14.972,17.209]],
  janker: [[0.47,0.907,1.781,2.218],[0.565,0.902,1.576,1.913],[0.294,0.966,1.638,2.31],[0.794,1.039,1.347,1.783],[0.695,1.055,1.417,1.778]],
  hanker: [[-3.316,-1.476,1.406,2.664],[-3.526,-1.176,0.654,1.656],[-2.094,-0.698,3.491,6.283],[-2.955,-1.064,0.681,2.689],
    [-3.439,-1.948,0.223,2.029],[-3.412,-1.473,0.279,2.129],[-1.951,-0.469,1.014,2.496]],
  tianker: [[34,15,5,2],[28,11,3,1],[25,15,10,5],[23,13,8,3],[22,13,7,3],[28,16,10,4],[22,15,3,1],[23,14,3,1]],
};
const NAIK = ["Kurang sekali", "Kurang", "Sedang", "Baik", "Baik sekali"];

function kategori(aspek: keyof Kode, kode: number, nilai: number): string {
  const batas = NORMA[aspek][kode - 1];
  if (!batas) throw new Error(`Kode ${aspek} tidak dikenal: ${kode}`);
  const i = batas.findIndex(b => (aspek === "tianker" ? nilai >= b : nilai <= b));
  const label = aspek === "janker" ? [...NAIK].reverse() : NAIK;
  return label[i === -1 ? 4 : i];
}

/** Ubah jawaban mentah menjadi y, salah, dan terlewat. */
export function rekap(lajur: Lajur[]) {
  let salah = 0, terlewat = 0, benar = 0;
  const y = lajur.map(({ angka, jawaban }) => {
    let diisi = 0;
    jawaban.forEach((j, i) => {
      if (j === null) { terlewat++; return; }
      diisi++;
      if (j === (angka[i] + angka[i + 1]) % 10) benar++; else salah++;
    });
    return diisi;
  });
  return { y, benar, salah, terlewat };
}

export function nilai(y: number[], salah: number, terlewat: number, kode: Kode) {
  const n = y.length;
  if (n < 2) throw new Error("Belum ada data");
  const panker = y.reduce((s, v) => s + v, 0) / n;
  const janker = y.reduce((s, v) => s + Math.abs(v - panker), 0) / n;
  const xRata = (n + 1) / 2;
  const b = y.reduce((s, v, i) => s + (i + 1 - xRata) * (v - panker), 0) /
            y.reduce((s, _, i) => s + (i + 1 - xRata) ** 2, 0);
  const a = panker - b * xRata;
  const hanker = Math.round(n * b * 100) / 100;
  const tianker = salah + terlewat;
  return {
    panker: { nilai: panker, kategori: kategori("panker", kode.panker, panker) },
    janker: { nilai: janker, kategori: kategori("janker", kode.janker, janker) },
    hanker: { nilai: hanker, kategori: kategori("hanker", kode.hanker, hanker) },
    tianker: { nilai: tianker, kategori: kategori("tianker", kode.tianker, tianker) },
    regresi: { a, b },
  };
}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($isReminder ?? false) ? 'Reminder Jadwal Pelatihan' : ($isUpdate ? 'Pembaruan Jadwal Pelatihan' : 'Jadwal Pelatihan Baru') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f5f4;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1c1917;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f5f5f4;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background-color:#ffffff;border:1px solid #e7e5e4;border-top:4px solid #dc2626;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 32px 20px 32px;border-bottom:1px solid #f0efed;">
                            <div style="font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#dc2626;margin-bottom:8px;">
                                {{ config('app.name', 'TalentTrack') }} · {{ $training->tipe === 'online' ? 'Pelatihan Online' : 'Pelatihan Offline' }} · {{ $training->display_code }}
                            </div>
                            <h1 style="margin:0;font-size:20px;line-height:1.35;font-weight:700;color:#1c1917;">
                                @if($isReminder ?? false)
                                    Pengingat Jadwal Pelatihan
                                @elseif($isUpdate)
                                    Pembaruan Jadwal Pelatihan
                                @else
                                    Jadwal Pelatihan Baru Telah Tersedia
                                @endif
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px 32px;font-size:14px;line-height:1.6;color:#44403c;">
                            <p style="margin:0 0 16px 0;">
                                Halo <strong style="color:#1c1917;">{{ $member->name }}</strong>,
                            </p>
                            <p style="margin:0 0 20px 0;">
                                @if($isReminder ?? false)
                                    Ini adalah pengingat untuk jadwal pelatihan berikut yang akan segera dilaksanakan. Mohon pastikan kehadiran Anda tepat waktu:
                                @elseif($isUpdate)
                                    Trainer telah memperbarui detail jadwal pelatihan berikut. Mohon perhatikan perubahan waktu atau lokasi pelaksanaan:
                                @else
                                    Trainer telah menambahkan jadwal pelatihan baru untuk Anda ikuti. Berikut rincian pelaksanaannya:
                                @endif
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#fafaf9;border:1px solid #e7e5e4;border-radius:10px;padding:16px 20px;margin-bottom:20px;">
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#78716c;width:140px;vertical-align:top;">Tag Sesi</td>
                                    <td style="padding:6px 0;font-size:13px;font-weight:700;color:#dc2626;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">{{ $training->display_code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Judul Pelatihan</td>
                                    <td style="padding:6px 0;font-size:13px;font-weight:700;color:#1c1917;">{{ $training->judul }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Tipe Sesi</td>
                                    <td style="padding:6px 0;font-size:13px;font-weight:600;color:#1c1917;">{{ $training->tipe === 'online' ? 'Online / Webinar' : 'Tatap Muka (Offline)' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Tanggal</td>
                                    <td style="padding:6px 0;font-size:13px;font-weight:600;color:#1c1917;">{{ $training->tanggal?->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Waktu</td>
                                    <td style="padding:6px 0;font-size:13px;font-weight:600;color:#1c1917;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">
                                        {{ substr((string) $training->jam_mulai, 0, 5) }} - {{ substr((string) $training->jam_selesai, 0, 5) }} WIB
                                    </td>
                                </tr>
                                @if($training->tipe === 'offline')
                                    <tr>
                                        <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Lokasi</td>
                                        <td style="padding:6px 0;font-size:13px;color:#1c1917;">{{ $training->lokasi ?: 'Mengikuti arahan Trainer' }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Platform</td>
                                        <td style="padding:6px 0;font-size:13px;color:#1c1917;">{{ $training->platform ?: 'Online Meeting' }}</td>
                                    </tr>
                                    @if($training->link_meeting)
                                        <tr>
                                            <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Tautan Meeting</td>
                                            <td style="padding:6px 0;font-size:13px;">
                                                <a href="{{ $training->link_meeting }}" style="color:#dc2626;word-break:break-all;">{{ $training->link_meeting }}</a>
                                            </td>
                                        </tr>
                                    @endif
                                @endif
                                <tr>
                                    <td style="padding:6px 0;font-size:13px;color:#78716c;vertical-align:top;">Materi</td>
                                    <td style="padding:6px 0;font-size:13px;color:#44403c;">{{ $training->materi }}</td>
                                </tr>
                            </table>

                            <p style="margin:0 0 22px 0;padding:12px 14px;background-color:#fef2f2;border:1px solid #fecaca;border-radius:8px;font-size:12px;color:#991b1b;">
                                Untuk mencatat kehadiran pada sesi ini, silakan masuk ke halaman Jadwal Pelatihan dan masukkan kode absensi sesi yang diberikan oleh Trainer saat pelatihan berlangsung.
                            </p>

                            <div style="text-align:center;">
                                <a href="{{ $scheduleUrl }}" style="display:inline-block;padding:12px 24px;background-color:#dc2626;color:#ffffff;text-decoration:none;border-radius:8px;font-size:13px;font-weight:700;">
                                    Buka Jadwal Pelatihan
                                </a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 32px;background-color:#fafaf9;border-top:1px solid #f0efed;font-size:11px;color:#78716c;text-align:center;">
                            Email notifikasi otomatis dari {{ config('app.name', 'TalentTrack') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

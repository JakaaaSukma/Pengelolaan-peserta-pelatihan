@props(['status'])

@php
    $config = match(strtolower((string)$status)) {
        'hadir', 'lolos', 'ditempatkan' => [
            'label' => ucwords(str_replace('_', ' ', $status)),
            'class' => 'bg-status-success-subtle text-status-success border-status-success/30',
            'dot' => 'bg-status-success'
        ],
        'tidak_hadir', 'tidak_lolos', 'alpa', 'batal', 'ditolak' => [
            'label' => ucwords(str_replace('_', ' ', $status)),
            'class' => 'bg-status-danger-subtle text-status-danger border-status-danger/30',
            'dot' => 'bg-status-danger'
        ],
        'reschedule', 'izin', 'sakit', 'menunggu_hasil', 'proses' => [
            'label' => ucwords(str_replace('_', ' ', $status)),
            'class' => 'bg-status-warning-subtle text-status-warning border-status-warning/30',
            'dot' => 'bg-status-warning'
        ],
        'offline' => [
            'label' => 'Offline',
            'class' => 'bg-surface-subtle text-ink border-rule',
            'dot' => 'bg-ink'
        ],
        'online' => [
            'label' => 'Online',
            'class' => 'bg-accent-subtle text-accent-text border-accent/30',
            'dot' => 'bg-accent'
        ],
        default => [
            'label' => ucwords(str_replace('_', ' ', $status ?: 'Menunggu')),
            'class' => 'bg-surface-subtle text-ink-secondary border-rule',
            'dot' => 'bg-ink-muted'
        ]
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-semibold tracking-tight whitespace-nowrap {{ $config['class'] }}">
    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $config['dot'] }}" aria-hidden="true"></span>
    <span>{{ $config['label'] }}</span>
</span>

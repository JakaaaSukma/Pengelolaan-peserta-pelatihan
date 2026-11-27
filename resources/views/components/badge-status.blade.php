@props(['status'])

@php
    $config = match(strtolower((string)$status)) {
        'hadir', 'lolos', 'ditempatkan' => [
            'label' => strtoupper(str_replace('_', ' ', $status)),
            'class' => 'bg-status-success-subtle text-status-success border-status-success/40',
            'dot' => 'bg-status-success'
        ],
        'tidak_hadir', 'tidak_lolos', 'alpa', 'batal' => [
            'label' => strtoupper(str_replace('_', ' ', $status)),
            'class' => 'bg-status-danger-subtle text-status-danger border-status-danger/40',
            'dot' => 'bg-status-danger'
        ],
        'reschedule', 'izin', 'sakit', 'menunggu_hasil', 'proses' => [
            'label' => strtoupper(str_replace('_', ' ', $status)),
            'class' => 'bg-status-warning-subtle text-status-warning border-status-warning/40',
            'dot' => 'bg-status-warning'
        ],
        'offline' => [
            'label' => 'OFFLINE',
            'class' => 'bg-surface-subtle text-ink border-rule-strong/40',
            'dot' => 'bg-ink'
        ],
        'online' => [
            'label' => 'ONLINE',
            'class' => 'bg-accent-subtle text-accent-text border-accent/40',
            'dot' => 'bg-accent'
        ],
        default => [
            'label' => strtoupper(str_replace('_', ' ', $status ?: 'MENUNGGU')),
            'class' => 'bg-surface-subtle text-ink-secondary border-rule',
            'dot' => 'bg-ink-muted'
        ]
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-none border font-mono text-[10px] font-semibold tracking-[0.08em] {{ $config['class'] }}">
    <span class="w-1.5 h-1.5 rounded-none {{ $config['dot'] }}"></span>
    <span>{{ $config['label'] }}</span>
</span>

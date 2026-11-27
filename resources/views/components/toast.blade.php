<div x-data
     x-show="$store.toast.show"
     x-transition:enter="transition ease-swiss duration-200"
     x-transition:enter-start="opacity-0 translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-swiss duration-120"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-2"
     style="display: none;"
     class="fixed bottom-20 md:bottom-8 right-4 md:right-8 z-50 w-80 sm:w-96 rounded-none p-4 bg-surface-elevated border border-rule-strong shadow-subtle flex items-start gap-3"
     :class="{
        'border-l-2 border-l-status-success': $store.toast.type === 'success',
        'border-l-2 border-l-status-danger': $store.toast.type === 'error',
        'border-l-2 border-l-accent': $store.toast.type === 'info',
     }">
    <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0"
          :class="{
             'text-status-success': $store.toast.type === 'success',
             'text-status-danger': $store.toast.type === 'error',
             'text-accent-text': $store.toast.type === 'info',
          }"
          x-text="$store.toast.type === 'success' ? 'check_circle' : ($store.toast.type === 'error' ? 'error' : 'info')"></span>
    <div class="flex-1 min-w-0">
        <span class="font-mono text-[9px] font-semibold uppercase tracking-[0.12em] block mb-0.5"
              :class="{
                 'text-status-success': $store.toast.type === 'success',
                 'text-status-danger': $store.toast.type === 'error',
                 'text-accent-text': $store.toast.type === 'info',
              }"
              x-text="$store.toast.type === 'success' ? 'BERHASIL' : ($store.toast.type === 'error' ? 'GALAT' : 'INFORMASI')"></span>
        <p class="text-xs font-medium text-ink leading-snug" x-text="$store.toast.message"></p>
    </div>
    <button @click="$store.toast.show = false" class="text-ink-muted hover:text-ink transition-colors duration-120 shrink-0" aria-label="Tutup notifikasi">
        <span class="material-symbols-outlined text-[16px]">close</span>
    </button>
</div>

<!-- Global Toast Notification -->
<div x-data
     x-show="$store.toast.show"
     x-transition:enter="transition ease-swiss duration-200"
     x-transition:enter-start="opacity-0 translate-y-2"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-swiss duration-120"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-2"
     style="display: none;"
     class="fixed bottom-20 md:bottom-6 right-4 md:right-6 z-50 max-w-sm w-full rounded-xl bg-surface-elevated border border-rule shadow-modal overflow-hidden"
     role="status"
     aria-live="polite">
    <div class="flex items-center gap-3 p-4">
        <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
              :class="{
                  'bg-status-success-subtle text-status-success': $store.toast.type === 'success',
                  'bg-status-danger-subtle text-status-danger': $store.toast.type === 'error',
                  'bg-accent-subtle text-accent-text': $store.toast.type === 'info'
              }">
            <span class="material-symbols-outlined text-[18px]"
                  x-text="$store.toast.type === 'error' ? 'error' : ($store.toast.type === 'info' ? 'info' : 'check_circle')"
                  aria-hidden="true"></span>
        </span>
        <p class="text-xs sm:text-sm font-medium text-ink flex-1 leading-snug" x-text="$store.toast.message"></p>
        <button type="button"
                @click="$store.toast.show = false"
                class="w-8 h-8 rounded-lg flex items-center justify-center text-ink-muted hover:text-ink hover:bg-surface-subtle transition-colors"
                aria-label="Tutup notifikasi">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
    </div>
</div>

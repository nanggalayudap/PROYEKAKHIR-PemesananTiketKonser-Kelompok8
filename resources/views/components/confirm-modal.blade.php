<div
    x-data="{
        open: false,
        title: 'Konfirmasi Aksi',
        message: 'Apakah Anda yakin ingin melanjutkan?',
        summary: '',
        confirmText: 'Ya, Lanjutkan',
        cancelText: 'Batal',
        variant: 'primary',
        pendingForm: null,
        show(detail) {
            this.title = detail.title || 'Konfirmasi Aksi';
            this.message = detail.message || 'Apakah Anda yakin ingin melanjutkan?';
            this.summary = detail.summary || '';
            this.confirmText = detail.confirmText || 'Ya, Lanjutkan';
            this.cancelText = detail.cancelText || 'Batal';
            this.variant = detail.variant || 'primary';
            this.pendingForm = detail.form || null;
            this.open = true;
        },
        confirm() {
            this.open = false;
            if (this.pendingForm) {
                const form = this.pendingForm;
                this.pendingForm = null;
                form.dataset.confirmed = 'true';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        },
        cancel() {
            this.open = false;
            this.pendingForm = null;
        }
    }"
    x-init="
        window.addEventListener('open-confirm', (e) => show(e.detail || {}));
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (!form.dataset.confirm || form.dataset.confirmed === 'true') {
                delete form.dataset.confirmed;
                return;
            }
            e.preventDefault();
            show({
                title: form.dataset.confirmTitle || 'Konfirmasi Aksi',
                message: form.dataset.confirm,
                summary: form.dataset.confirmSummary || '',
                confirmText: form.dataset.confirmBtn || 'Ya, Lanjutkan',
                cancelText: form.dataset.cancelBtn || 'Batal',
                variant: form.dataset.confirmVariant || 'primary',
                form: form,
            });
        }, true);
    "
    @keydown.escape.window="if (open) cancel()"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4 print:hidden"
    role="dialog"
    aria-modal="true"
>
    {{-- Backdrop --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="cancel()"
        class="fixed inset-0 bg-[#18184A]/50 backdrop-blur-sm"
    ></div>

    {{-- Modal Card --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl border border-[#E2E7F5] bg-white p-6 shadow-2xl"
    >
        <div class="flex items-start gap-4">
            <div
                :class="variant === 'danger' ? 'bg-[#FFE4E6] text-[#BE123C]' : 'bg-[#E0EEFF] text-[#23238E]'"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl"
            >
                <template x-if="variant === 'danger'">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </template>
                <template x-if="variant !== 'danger'">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </template>
            </div>

            <div class="min-w-0 flex-1">
                <h3 class="text-base font-bold text-[#18184A]" x-text="title"></h3>
                <p class="mt-1.5 text-sm leading-relaxed text-[#646B8A]" x-text="message"></p>
                <template x-if="summary">
                    <div class="mt-3 rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-3.5 py-2.5 text-xs font-medium text-[#18184A]" x-text="summary"></div>
                </template>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
            <button
                type="button"
                @click="cancel()"
                class="min-h-[42px] rounded-xl border border-[#E2E7F5] bg-white px-4 py-2 text-sm font-semibold text-[#646B8A] transition hover:bg-[#F6F8FC] hover:text-[#18184A]"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                @click="confirm()"
                :class="variant === 'danger' ? 'bg-[#BE123C] hover:bg-rose-700' : 'bg-[#23238E] hover:bg-[#3C84D8]'"
                class="min-h-[42px] rounded-xl px-5 py-2 text-sm font-bold text-white shadow-sm transition"
                x-text="confirmText"
            ></button>
        </div>
    </div>
</div>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scanner Gate — Eventra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="min-h-screen bg-[#F6F8FC] text-[#18184A] antialiased">
    {{-- Top Bar --}}
    <header class="sticky top-0 z-30 border-b border-[#E2E7F5] bg-white/95 backdrop-blur-sm">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                <x-application-logo class="h-9 w-auto" />
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#23238E]">Scanner Gate</p>
                    <p class="text-xs text-[#646B8A]">{{ $scanner->name }} &middot; {{ $scanner->organizer?->organization_name ?? $scanner->organizer?->name }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('scanner.logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-[#E2E7F5] px-3 py-1.5 text-xs font-semibold text-[#646B8A] hover:border-[#23238E] hover:text-[#23238E]">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main
        class="mx-auto max-w-3xl space-y-6 px-4 py-6"
        x-data="scannerApp({
            validateUrl: @js(route('scanner.api.validate')),
            historyUrl: @js(route('scanner.api.history')),
            csrfToken: @js(csrf_token()),
            initialScans: @js($recentScans->map(fn ($s) => [
                'id' => $s->id,
                'ticket_code' => $s->ticket_code,
                'concert_title' => $s->concert->title ?? '-',
                'attendee_name' => $s->ticket->attendee_name ?? '-',
                'ticket_type' => $s->ticket->ticketType->name ?? '-',
                'result' => $s->result,
                'message' => $s->message,
                'scanned_at' => $s->scanned_at->format('d M Y, H:i:s'),
            ])->values()),
        })"
    >
        {{-- Camera QR Scanner Card --}}
        <section class="rounded-2xl border border-[#E2E7F5] bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-lg font-extrabold text-[#23238E]">Pindai QR Code Tiket</h1>
                    <p class="text-xs text-[#646B8A]">Arahkan kamera ke QR Code pada e-ticket penonton.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleCamera()"
                        :class="cameraRunning ? 'bg-rose-600 hover:bg-rose-700' : 'bg-[#23238E] hover:bg-[#3C84D8]'"
                        class="rounded-xl px-4 py-2 text-xs font-bold text-white transition"
                    >
                        <span x-text="cameraRunning ? 'Matikan Kamera' : 'Aktifkan Kamera'">Aktifkan Kamera</span>
                    </button>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-2xl border border-[#E2E7F5] bg-stone-900">
                <div id="qr-reader" class="w-full"></div>
                <div x-show="!cameraRunning" class="flex flex-col items-center justify-center px-4 py-12 text-center text-stone-300">
                    <svg class="h-10 w-10 text-[#646B8A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                        <rect x="7" y="7" width="10" height="10" rx="1" />
                    </svg>
                    <p class="mt-2 text-sm font-medium">Kamera belum aktif</p>
                    <p class="mt-1 text-xs text-[#646B8A]">Tekan tombol "Aktifkan Kamera" atau masukkan kode tiket secara manual di bawah.</p>
                </div>
            </div>

            <p x-show="cameraError" x-cloak class="mt-3 rounded-xl bg-[#FFE4E6] px-3.5 py-2 text-xs font-medium text-[#BE123C]" x-text="cameraError"></p>

            {{-- Manual Input Fallback --}}
            <form @submit.prevent="submitManual()" class="mt-4 flex flex-col gap-2 sm:flex-row">
                <input
                    type="text"
                    x-model="manualCode"
                    @input="manualCode = manualCode.toUpperCase()"
                    placeholder="Atau ketik kode tiket manual (mis. EVT-8A9X2B1C)"
                    class="flex-1 rounded-xl border border-[#E2E7F5] bg-[#F6F8FC] px-3.5 py-2.5 font-mono text-sm uppercase text-[#18184A] focus:border-[#3C84D8] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#F5A4E3]"
                />
                <button
                    type="submit"
                    :disabled="loading || !manualCode.trim()"
                    class="rounded-xl bg-[#3C84D8] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#23238E] disabled:opacity-50"
                >
                    <span x-text="loading ? 'Memeriksa...' : 'Validasi'">Validasi</span>
                </button>
            </form>
        </section>

        {{-- Live Validation Result --}}
        <section x-show="lastResult" x-cloak class="rounded-3xl border-2 p-5 transition"
                 :class="{
                    'border-emerald-600 bg-emerald-50': lastResult?.status === 'valid',
                    'border-amber-500 bg-amber-50': lastResult?.status === 'already_used',
                    'border-rose-600 bg-rose-50': lastResult?.status === 'cancelled' || lastResult?.status === 'invalid',
                    'border-purple-600 bg-purple-50': lastResult?.status === 'wrong_event',
                 }">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-extrabold uppercase tracking-wider"
                          :class="{
                              'bg-emerald-600 text-white': lastResult?.status === 'valid',
                              'bg-amber-500 text-white': lastResult?.status === 'already_used',
                              'bg-rose-600 text-white': lastResult?.status === 'cancelled' || lastResult?.status === 'invalid',
                              'bg-purple-600 text-white': lastResult?.status === 'wrong_event',
                          }"
                          x-text="statusTitle(lastResult?.status)">
                    </span>
                    <p class="mt-2 text-sm font-bold text-[#18184A]" x-text="lastResult?.message"></p>
                </div>
                <button type="button" @click="lastResult = null" class="text-xs font-semibold text-[#646B8A] hover:text-[#18184A]">Tutup</button>
            </div>

            <template x-if="lastResult?.ticket">
                <dl class="mt-4 grid grid-cols-1 gap-3 rounded-2xl border border-black/10 bg-white/80 p-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-[#646B8A]">Nama Konser / Event</dt>
                        <dd class="font-bold text-[#18184A]" x-text="lastResult.ticket.concert_title"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#646B8A]">Nama Pemilik Tiket</dt>
                        <dd class="font-bold text-[#18184A]" x-text="lastResult.ticket.attendee_name"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#646B8A]">Kode Tiket</dt>
                        <dd class="font-mono font-bold text-[#23238E]" x-text="lastResult.ticket.ticket_code"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#646B8A]">Kategori Tiket</dt>
                        <dd class="font-semibold text-[#18184A]" x-text="lastResult.ticket.ticket_type"></dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[#646B8A]">Status Tiket</dt>
                        <dd class="font-semibold text-[#18184A]" x-text="lastResult.ticket.status"></dd>
                    </div>
                </dl>
            </template>
        </section>

        {{-- Riwayat Pemindaian Saya --}}
        <section class="rounded-2xl border border-[#E2E7F5] bg-white p-5">
            <h2 class="text-base font-bold text-[#23238E]">Riwayat Pemindaian Saya</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-[#E2E7F5] text-left text-xs text-[#646B8A]">
                        <tr>
                            <th class="py-2 pr-3 font-semibold">Kode Tiket</th>
                            <th class="py-2 pr-3 font-semibold">Event &amp; Pemilik</th>
                            <th class="py-2 pr-3 font-semibold">Hasil</th>
                            <th class="py-2 font-semibold">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E7F5]/60">
                        <template x-for="scan in scans" :key="scan.id">
                            <tr>
                                <td class="py-2.5 pr-3 font-mono text-xs font-bold text-[#18184A]" x-text="scan.ticket_code"></td>
                                <td class="py-2.5 pr-3">
                                    <p class="text-xs font-semibold text-[#18184A]" x-text="scan.concert_title"></p>
                                    <p class="text-xs text-[#646B8A]" x-text="scan.attendee_name + ' (' + scan.ticket_type + ')'"></p>
                                </td>
                                <td class="py-2.5 pr-3">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[11px] font-bold"
                                          :class="{
                                              'bg-[#DCFCE7] text-[#15803D]': scan.result === 'valid',
                                              'bg-[#FCE2C1] text-[#9A4D00]': scan.result === 'already_used',
                                              'bg-[#FFE4E6] text-[#BE123C]': scan.result === 'cancelled' || scan.result === 'invalid',
                                              'bg-purple-100 text-purple-800': scan.result === 'wrong_event',
                                          }"
                                          x-text="statusTitle(scan.result)">
                                    </span>
                                </td>
                                <td class="py-2.5 text-xs text-[#646B8A]" x-text="scan.scanned_at"></td>
                            </tr>
                        </template>
                        <tr x-show="scans.length === 0">
                            <td colspan="4" class="py-6 text-center text-xs text-[#646B8A]">Belum ada riwayat pemindaian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        function scannerApp({ validateUrl, historyUrl, csrfToken, initialScans }) {
            return {
                manualCode: '',
                loading: false,
                lastResult: null,
                scans: initialScans || [],
                cameraRunning: false,
                cameraError: '',
                html5QrCode: null,
                lastScannedCode: null,
                lastScannedAt: 0,

                statusTitle(status) {
                    const map = {
                        valid: 'Tiket Valid',
                        already_used: 'Sudah Digunakan',
                        cancelled: 'Tiket Dibatalkan',
                        wrong_event: 'Bukan Event EO Ini',
                        invalid: 'Tiket Tidak Valid',
                    };
                    return map[status] || 'Tidak Diketahui';
                },

                async toggleCamera() {
                    if (this.cameraRunning) {
                        await this.stopCamera();
                    } else {
                        await this.startCamera();
                    }
                },

                async startCamera() {
                    this.cameraError = '';
                    if (typeof Html5Qrcode === 'undefined') {
                        this.cameraError = 'Library kamera QR belum termuat. Periksa koneksi internet Anda.';
                        return;
                    }

                    try {
                        this.html5QrCode = this.html5QrCode || new Html5Qrcode('qr-reader');
                        await this.html5QrCode.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: { width: 240, height: 240 } },
                            (decodedText) => this.handleQrDecoded(decodedText),
                            () => {}
                        );
                        this.cameraRunning = true;
                    } catch (err) {
                        this.cameraError = 'Tidak dapat mengakses kamera perangkat. Pastikan izin kamera aktif atau gunakan input manual.';
                        this.cameraRunning = false;
                    }
                },

                async stopCamera() {
                    if (this.html5QrCode && this.cameraRunning) {
                        try {
                            await this.html5QrCode.stop();
                        } catch {}
                    }
                    this.cameraRunning = false;
                },

                handleQrDecoded(decodedText) {
                    const code = (decodedText || '').trim();
                    const now = Date.now();
                    if (!code || (code === this.lastScannedCode && now - this.lastScannedAt < 2500)) {
                        return;
                    }
                    this.lastScannedCode = code;
                    this.lastScannedAt = now;
                    this.validateCode(code);
                },

                submitManual() {
                    const code = this.manualCode.trim();
                    if (!code) {
                        return;
                    }
                    this.validateCode(code);
                    this.manualCode = '';
                },

                async validateCode(code) {
                    if (this.loading) {
                        return;
                    }
                    this.loading = true;

                    try {
                        const response = await fetch(validateUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ ticket_code: code }),
                        });

                        const data = await response.json();
                        this.lastResult = data;
                        await this.refreshHistory();
                    } catch {
                        this.lastResult = {
                            status: 'invalid',
                            valid: false,
                            message: 'Gagal menghubungi server validasi. Coba lagi.',
                            ticket: null,
                        };
                    } finally {
                        this.loading = false;
                    }
                },

                async refreshHistory() {
                    try {
                        const res = await fetch(historyUrl, { headers: { 'Accept': 'application/json' } });
                        if (res.ok) {
                            const data = await res.json();
                            this.scans = data.scans || [];
                        }
                    } catch {}
                },
            };
        }
    </script>
</body>
</html>

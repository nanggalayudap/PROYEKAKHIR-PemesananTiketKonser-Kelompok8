<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConcertController extends Controller
{
    public function index(): View
    {
        $daftarKonser = Concert::with('ticketTypes')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('organizer.concerts.index', compact('daftarKonser'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->isOrganizerProfileComplete()) {
            $request->session()->put('profile_redirect_to', route('organizer.concerts.create'));

            return redirect()->route('profile.edit')
                ->with('profile_incomplete', 'Lengkapi data profil Event Organizer Anda (nama PIC, WhatsApp aktif, nama organisasi, alamat kantor, dan deskripsi EO) terlebih dahulu sebelum menambah konser.');
        }

        return view('organizer.concerts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()->isOrganizerProfileComplete()) {
            $request->session()->put('profile_redirect_to', route('organizer.concerts.create'));

            return redirect()->route('profile.edit')
                ->with('profile_incomplete', 'Lengkapi data profil Event Organizer Anda (nama PIC, WhatsApp aktif, nama organisasi, alamat kantor, dan deskripsi EO) terlebih dahulu sebelum menambah konser.');
        }
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:100'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'lineup' => ['required', 'string'],
            'description' => ['required', 'string'],
            'terms_and_conditions' => ['nullable', 'string', 'max:5000'],
            'venue' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date', 'after:now'],
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $this->encodeBannerDataUrl($request->file('banner'));
        }

        $dataCreate = [
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
            'genre' => $validated['genre'] ?? null,
            'banner' => $bannerPath,
            'lineup' => $validated['lineup'],
            'description' => $validated['description'],
            'venue' => $validated['venue'],
            'city' => $validated['city'],
            'event_date' => $validated['event_date'],
            'status' => 'draft',
        ];

        if (Schema::hasColumn('concerts', 'terms_and_conditions')) {
            $dataCreate['terms_and_conditions'] = $validated['terms_and_conditions'] ?? null;
        }

        $concert = Concert::create($dataCreate);

        return redirect()->route('organizer.ticket-types.index', $concert)
            ->with('success', 'Konser berhasil dibuat dengan status draft. Silakan tambahkan kategori tiket.');
    }

    public function show(Concert $concert): View
    {
        Gate::authorize('view', $concert);
        $concert->load('ticketTypes');

        return view('organizer.concerts.show', compact('concert'));
    }

    public function edit(Concert $concert): View
    {
        Gate::authorize('update', $concert);

        return view('organizer.concerts.edit', compact('concert'));
    }

    public function update(Request $request, Concert $concert): RedirectResponse
    {
        Gate::authorize('update', $concert);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:100'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'lineup' => ['required', 'string'],
            'description' => ['required', 'string'],
            'terms_and_conditions' => ['nullable', 'string', 'max:5000'],
            'venue' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'event_date' => ['required', 'date'],
        ]);

        $dataUpdate = [
            'title' => $validated['title'],
            'genre' => $validated['genre'] ?? null,
            'lineup' => $validated['lineup'],
            'description' => $validated['description'],
            'venue' => $validated['venue'],
            'city' => $validated['city'],
            'event_date' => $validated['event_date'],
        ];

        if (Schema::hasColumn('concerts', 'terms_and_conditions')) {
            $dataUpdate['terms_and_conditions'] = $validated['terms_and_conditions'] ?? null;
        }

        if ($request->hasFile('banner')) {
            $this->deleteLegacyBanner($concert->banner);
            $dataUpdate['banner'] = $this->encodeBannerDataUrl($request->file('banner'));
        }

        $concert->update($dataUpdate);

        return redirect()->route('organizer.concerts.index')
            ->with('success', 'Data konser berhasil diperbarui.');
    }

    public function destroy(Concert $concert): RedirectResponse
    {
        Gate::authorize('delete', $concert);

        if ($concert->orders()->exists()) {
            return redirect()->route('organizer.concerts.index')
                ->with('error', 'Konser tidak dapat dihapus karena sudah memiliki transaksi tiket.');
        }

        $this->deleteLegacyBanner($concert->banner);

        $concert->delete();

        return redirect()->route('organizer.concerts.index')
            ->with('success', 'Konser berhasil dihapus.');
    }

    private function encodeBannerDataUrl(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();
        $rawContent = $realPath && is_readable($realPath) ? file_get_contents($realPath) : $file->get();
        $mime = $file->getClientMimeType() ?: 'image/jpeg';

        if (is_string($rawContent) && function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
            $image = @imagecreatefromstring($rawContent);
            if ($image !== false) {
                $width = imagesx($image);
                $height = imagesy($image);
                $maxWidth = 1600;

                if ($width > $maxWidth && $height > 0) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round(($height / $width) * $maxWidth);
                    $resized = imagecreatetruecolor($newWidth, $newHeight);
                    imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($image);
                    $image = $resized;
                }

                ob_start();
                imagejpeg($image, null, 82);
                $compressed = ob_get_clean();
                imagedestroy($image);

                if (is_string($compressed) && $compressed !== '') {
                    return 'data:image/jpeg;base64,'.base64_encode($compressed);
                }
            }
        }

        return 'data:'.$mime.';base64,'.base64_encode((string) $rawContent);
    }

    private function deleteLegacyBanner(?string $banner): void
    {
        if (empty($banner) || Str::startsWith($banner, ['data:', 'http://', 'https://'])) {
            return;
        }

        try {
            Storage::disk('public')->delete($banner);
        } catch (\Throwable) {
            // Abaikan error filesystem read-only saat menghapus file lama.
        }
    }
}

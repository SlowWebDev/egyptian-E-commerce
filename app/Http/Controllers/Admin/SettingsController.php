<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SettingsController extends Controller
{
    // Max upload size in kilobytes (2MB)
    private const MAX_FILE_KB = 2048;
    private const ALLOWED_TYPES = ['jpeg', 'png', 'jpg', 'gif', 'svg', 'webp'];

    /**
     * Show settings page
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Update site logo
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateLogo(Request $request)
    {
        try {
            $request->validate([
                'logo' => 'required|file|mimes:' . implode(',', self::ALLOWED_TYPES) . '|max:' . self::MAX_FILE_KB,
                'type' => 'required|in:logo,logo-footer',
            ]);

            $file = $request->file('logo');
            if (!$file || !$file->isValid()) {
                return redirect()->route('admin.settings.index')
                    ->with('error', 'Invalid file upload');
            }

            $type = (string) $request->input('type');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = sprintf('%s-%d.%s', $type, time(), $ext);

            // Ensure target directory exists and cleanup old logos
            Storage::disk('public')->makeDirectory('logos');
            $this->cleanupOldLogos($type);

            // Store file on public disk
            Storage::disk('public')->putFileAs('logos', $file, $filename);

            // Persist setting
            $this->updateDatabase($type, $filename);

            $logoName = $type === 'logo' ? 'Main Logo' : 'Footer Logo';

            return redirect()->route('admin.settings.index')
                ->with('success', $logoName . ' updated successfully!');
        } catch (\Throwable $e) {
            return redirect()->route('admin.settings.index')
                ->with('error', 'Failed to update logo: ' . $e->getMessage());
        }
    }


    /**
     * Update database with new logo information
     *
     * @param string $type
     * @param string $filename
     * @return void
     */
    private function updateDatabase(string $type, string $filename)
    {
        Setting::updateOrCreate(
            ['key' => $type],
            ['value' => 'storage/logos/' . $filename]
        );
    }

    /**
     * Generate public URL for the file with cache buster
     *
     * @param string $filename
     * @return string
     */
    private function generateFileUrl(string $filename): string
    {
        return asset(ltrim(Storage::url('logos/' . $filename), '/'));
    }

    /**
     * Update footer settings
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateFooter(Request $request)
    {
        $validated = $request->validate([
            'footer_description' => 'required|string|max:500',
            'copyright_text' => 'required|string|max:100',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'whatsapp_url' => 'nullable|url|max:255',
        ]);

        // Update footer content
        Setting::set('footer_description', $validated['footer_description']);
        Setting::set('copyright_text', $validated['copyright_text']);

        // Update social media links 
        Setting::set('social_facebook', $validated['facebook_url'] ?? null);
        Setting::set('social_instagram', $validated['instagram_url'] ?? null);
        Setting::set('social_linkedin', $validated['linkedin_url'] ?? null);
        Setting::set('social_tiktok', $validated['tiktok_url'] ?? null);
        Setting::set('social_whatsapp', $validated['whatsapp_url'] ?? null);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
    /**
     * Remove previous logo files for a given type
     */
    private function cleanupOldLogos(string $type): void
    {
        $disk = Storage::disk('public');
        foreach ($disk->files('logos') as $f) {
            $base = basename($f);
            if (str_starts_with($base, $type . '.') || str_starts_with($base, $type . '-')) {
                $disk->delete($f);
            }
        }
    }
}

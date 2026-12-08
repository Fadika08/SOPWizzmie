<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sop;
use App\Models\SopVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class SopVideoController extends Controller
{
    public function index(Request $request)
    {
        $videos = SopVideo::with('sop')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('title', 'like', "%{$keyword}%")
                        ->orWhereHas('sop', function ($sopQuery) use ($keyword) {
                            $sopQuery->where('title', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.sop-videos.index', compact('videos'));
    }

    public function create()
    {
        $sops = Sop::whereNotIn(
            'id',
            SopVideo::select('sop_id')
        )->orderBy('title')->get();

        return view('admin.sop-videos.create', compact('sops'));
    }

    public function store(Request $request)
    {
        $data = $this->validateVideo($request);

        $file = $request->file('video');
        $path = null;

        if ($data['video_source'] === 'upload') {
            if (!$file) {
                throw ValidationException::withMessages([
                    'video' => 'Silakan pilih file video untuk diunggah.',
                ]);
            }

            $path = $file->store('sop-videos', 'local');
        }

        try {
            SopVideo::create([
                'sop_id' => $data['sop_id'],
                'title' => trim($data['title']),
                'description' => $data['description'] ?? null,
                'video_source' => $data['video_source'],
                'video_url' => $data['video_source'] === 'upload'
                    ? null
                    : $data['video_url'],
                'video_path' => $path,
                'original_filename' => $file && $path
                    ? $file->getClientOriginalName()
                    : null,
                'mime_type' => $file && $path
                    ? $file->getMimeType()
                    : null,
                'file_size' => $file && $path
                    ? $file->getSize()
                    : null,
                'is_active' => $data['is_active'],
                'uploaded_by' => auth()->id(),
            ]);
        } catch (Throwable $e) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.sop-videos.index')
            ->with('success', 'Video SOP berhasil ditambahkan.');
    }

    public function edit(SopVideo $sopVideo)
    {
        $sops = Sop::whereNotIn(
            'id',
            SopVideo::where('id', '!=', $sopVideo->id)
                ->select('sop_id')
        )->orderBy('title')->get();

        return view(
            'admin.sop-videos.edit',
            compact('sopVideo', 'sops')
        );
    }

    public function update(Request $request, SopVideo $sopVideo)
    {
        $data = $this->validateVideo($request, $sopVideo);

        $file = $request->file('video');
        $source = $data['video_source'];
        $oldPath = $sopVideo->video_path;
        $newPath = null;

        if (
            $source === 'upload'
            && !$file
            && (
                $sopVideo->video_source !== 'upload'
                || !$sopVideo->video_path
            )
        ) {
            throw ValidationException::withMessages([
                'video' => 'Silakan unggah file video untuk sumber Upload.',
            ]);
        }

        if ($source === 'upload' && $file) {
            $newPath = $file->store('sop-videos', 'local');
        }

        $updateData = [
            'sop_id' => $data['sop_id'],
            'title' => trim($data['title']),
            'description' => $data['description'] ?? null,
            'video_source' => $source,
            'video_url' => $source === 'upload'
                ? null
                : $data['video_url'],
            'is_active' => $data['is_active'],
        ];

        if ($source !== 'upload') {
            $updateData['video_path'] = null;
            $updateData['original_filename'] = null;
            $updateData['mime_type'] = null;
            $updateData['file_size'] = null;
        } elseif ($newPath) {
            $updateData['video_path'] = $newPath;
            $updateData['original_filename'] = $file->getClientOriginalName();
            $updateData['mime_type'] = $file->getMimeType();
            $updateData['file_size'] = $file->getSize();
        }

        try {
            $sopVideo->update($updateData);
        } catch (Throwable $e) {
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }

            throw $e;
        }

        if ($oldPath && ($source !== 'upload' || $newPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('admin.sop-videos.index')
            ->with('success', 'Video SOP berhasil diperbarui.');
    }

    public function destroy(SopVideo $sopVideo)
    {
        $path = $sopVideo->video_path;

        $sopVideo->delete();

        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return redirect()
            ->route('admin.sop-videos.index')
            ->with('success', 'Video SOP berhasil dihapus.');
    }

    public function preview(SopVideo $sopVideo)
    {
        if ($sopVideo->video_source === 'upload') {
            abort_unless(
                $sopVideo->video_path
                && Storage::disk('local')->exists($sopVideo->video_path),
                404
            );
        } else {
            abort_unless($sopVideo->video_url, 404);
        }

        return view('admin.sop-videos.preview', compact('sopVideo'));
    }

    public function stream(SopVideo $sopVideo)
    {
        abort_unless(
            $sopVideo->video_source === 'upload'
            && $sopVideo->video_path
            && Storage::disk('local')->exists($sopVideo->video_path),
            404
        );

        return response()->file(
            Storage::disk('local')->path($sopVideo->video_path),
            [
                'Content-Type' => $sopVideo->mime_type ?: 'video/mp4',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    private function validateVideo(
        Request $request,
        ?SopVideo $existing = null
    ): array {
        $source = $request->input('video_source');

        $uniqueSop = Rule::unique('sop_videos', 'sop_id');

        if ($existing) {
            $uniqueSop->ignore($existing->id);
        }

        return $request->validate([
            'sop_id' => [
                'required',
                'integer',
                'exists:sops,id',
                $uniqueSop,
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'video_source' => [
                'required',
                Rule::in(['upload', 'google_drive', 'onedrive']),
            ],
            'video' => [
                'nullable',
                'file',
                'mimes:mp4,mov,webm',
                'max:512000',
            ],
            'video_url' => [
                'nullable',
                Rule::requiredIf(
                    in_array($source, ['google_drive', 'onedrive'], true)
                ),
                'url',
                'max:2048',
                function ($attribute, $value, $fail) use ($source, $existing) {
                    if (!$value || !in_array(
                        $source,
                        ['google_drive', 'onedrive'],
                        true
                    )) {
                        return;
                    }

                    $host = strtolower(
                        parse_url($value, PHP_URL_HOST) ?? ''
                    );

                    if ($source === 'google_drive') {
                        if (!in_array($host, [
                            'drive.google.com',
                            'docs.google.com',
                        ], true)) {
                            $fail('Gunakan link file Google Drive yang valid.');
                            return;
                        }

                        $path = parse_url($value, PHP_URL_PATH) ?? '';
                        $query = [];
                        parse_str(
                            parse_url($value, PHP_URL_QUERY) ?? '',
                            $query
                        );

                        $hasFileId =
                            preg_match('~/file/d/([A-Za-z0-9_-]+)~', $path)
                            || !empty($query['id']);

                        if (!$hasFileId) {
                            $fail('Link Google Drive harus mengarah ke file video, bukan folder.');
                        }
                    }

                    if ($source === 'onedrive') {
                        if ($existing?->video_source === $source && $existing->video_url === $value) {
                            return;
                        }

                        $video = new SopVideo(['video_source' => $source, 'video_url' => $value]);
                        if ($video->crew_embed_url === null && $video->crew_share_point_url === null) {
                            $fail('Gunakan tautan berbagi video SharePoint dengan izin Anyone with the link dan Can view, atau alamat Embed OneDrive personal.');
                        }
                    }
                },
            ],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}
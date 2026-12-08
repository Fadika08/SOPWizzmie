<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopVideo extends Model
{
    protected $fillable = [
        'sop_id',
        'title',
        'description',
        'video_source',
        'video_url',
        'video_path',
        'original_filename',
        'mime_type',
        'file_size',
        'is_active',
        'uploaded_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'file_size' => 'integer',
    ];

    public function sop(): BelongsTo
    {
        return $this->belongsTo(Sop::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getCrewSharePointUrlAttribute(): ?string
    {
        if ($this->video_source !== 'onedrive' || !is_string($this->video_url) || strlen($this->video_url) > 2048) {
            return null;
        }

        $url = $this->video_url;
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);
        if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])
            || isset($parts['fragment']) || (isset($parts['port']) && $parts['port'] !== 443)
            || !preg_match('/\A[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.sharepoint\.com\z/i', $parts['host'] ?? '')) {
            return null;
        }

        parse_str(strtolower($parts['query'] ?? ''), $query);
        if (in_array($query['download'] ?? null, ['1', 'true'], true) || ($query['export'] ?? null) === 'download') {
            return null;
        }

        return preg_match('~\A/:v:/g/(?:personal|sites|teams)/[A-Za-z0-9_-]+/[A-Za-z0-9_-]+/?\z~', $parts['path'] ?? '')
            ? $url : null;
    }

    /**
     * Convert supported links to a bounded player address for the Crew APK.
     * Mobile never receives a generic sharing or download URL.
     */
    public function getCrewEmbedUrlAttribute(): ?string
    {
        $parts = is_string($this->video_url) ? parse_url($this->video_url) : false;
        if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https'
            || isset($parts['user']) || isset($parts['pass'])
            || (isset($parts['port']) && $parts['port'] !== 443)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        parse_str($parts['query'] ?? '', $query);

        if ($this->video_source === 'google_drive' && in_array($host, ['drive.google.com', 'docs.google.com'], true)) {
            $id = null;
            if (preg_match('~^/file/d/([A-Za-z0-9_-]+)(?:/(?:view|preview|edit))?/?$~D', $path, $matches)) {
                $id = $matches[1];
            } elseif ($path === '/open') {
                $id = $query['id'] ?? null;
            }
            if (!is_string($id) || !preg_match('/\A[A-Za-z0-9_-]{1,160}\z/', $id)) {
                return null;
            }

            $resourceKey = $query['resourcekey'] ?? null;
            $suffix = is_string($resourceKey) && preg_match('/\A[A-Za-z0-9_-]{1,160}\z/', $resourceKey)
                ? '?resourcekey='.$resourceKey
                : '';

            return 'https://drive.google.com/file/d/'.$id.'/preview'.$suffix;
        }

        if ($this->video_source === 'onedrive' && $host === 'onedrive.live.com' && $path === '/embed') {
            $resourceId = $query['resid'] ?? $query['id'] ?? null;
            if (!is_string($resourceId) || !preg_match('/\A[A-Za-z0-9_!:-]{1,200}\z/', $resourceId)) {
                return null;
            }
            $playerQuery = ['resid' => $resourceId];
            foreach (['authkey', 'cid', 'em'] as $key) {
                if (is_string($query[$key] ?? null) && preg_match('/\A[A-Za-z0-9_!:-]{1,200}\z/', $query[$key])) {
                    $playerQuery[$key] = $query[$key];
                }
            }

            return 'https://onedrive.live.com/embed?'.http_build_query($playerQuery, '', '&', PHP_QUERY_RFC3986);
        }

        return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        if ($this->video_source === 'google_drive') {
            $path = parse_url($this->video_url, PHP_URL_PATH) ?? '';
            $query = [];

            parse_str(
                parse_url($this->video_url, PHP_URL_QUERY) ?? '',
                $query
            );

            $id = null;

            if (preg_match('~/file/d/([A-Za-z0-9_-]+)~', $path, $matches)) {
                $id = $matches[1];
            } else {
                $id = $query['id'] ?? null;
            }

            return $id
                ? 'https://drive.google.com/file/d/' . $id . '/preview'
                : null;
        }

        if ($this->video_source === 'onedrive') {
            $path = strtolower(
                parse_url($this->video_url, PHP_URL_PATH) ?? ''
            );

            // Link Embed OneDrive dapat diputar di iframe.
            if (str_contains($path, 'embed')) {
                return $this->video_url;
            }

            // Link share biasa dibuka melalui tautan eksternal.
            return null;
        }

        return null;
    }
}
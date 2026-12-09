<?php

use App\Models\Card;
use Illuminate\Http\UploadedFile;

const CARDCRAFT_RESERVED_SLUGS = [
    'admin', 'dashboard', 'login', 'register', 'logout', 'card', 'vcard',
    'track', 'assets', 'uploads', 'config', 'includes', 'database', 'api', 'index',
    '_setup', 'forgot-password', 'reset-password', 'up', 'storage', 'build', 'robots.txt', 'favicon.ico', 'sitemap.xml',
];

function card_url(string $slug): string
{
    return url('/' . rawurlencode($slug));
}

function vcard_url(string $slug): string
{
    return url('/vcard/' . rawurlencode($slug));
}

function upload_url(?string $relativePath): string
{
    if (!$relativePath) {
        return '';
    }
    if (preg_match('#^https?://#i', $relativePath)) {
        return $relativePath;
    }
    return asset(ltrim($relativePath, '/'));
}

function theme_presets(): array
{
    return [
        'indigo'  => ['name' => 'Royal Indigo',  'primary' => '#4f46e5', 'secondary' => '#7c3aed', 'soft' => 'rgba(79,70,229,0.12)'],
        'emerald' => ['name' => 'Emerald Mint',  'primary' => '#059669', 'secondary' => '#0d9488', 'soft' => 'rgba(5,150,105,0.12)'],
        'amber'   => ['name' => 'Luxury Gold',   'primary' => '#d97706', 'secondary' => '#b45309', 'soft' => 'rgba(217,119,6,0.14)'],
        'rose'    => ['name' => 'Crimson Rose',  'primary' => '#e11d48', 'secondary' => '#be123c', 'soft' => 'rgba(225,29,72,0.12)'],
        'sky'     => ['name' => 'Ocean Blue',    'primary' => '#0284c7', 'secondary' => '#2563eb', 'soft' => 'rgba(2,132,199,0.12)'],
        'slate'   => ['name' => 'Executive Dark','primary' => '#334155', 'secondary' => '#0f172a', 'soft' => 'rgba(51,65,85,0.14)'],
    ];
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? substr($text, 0, 80) : 'business-' . random_int(1000, 9999);
}

function unique_slug(string $desired, ?int $ignoreCardId = null): string
{
    $base = slugify($desired);
    if (in_array($base, CARDCRAFT_RESERVED_SLUGS, true)) {
        $base .= '-card';
    }
    $slug = $base;
    $counter = 1;
    while (Card::where('slug', $slug)->when($ignoreCardId, fn ($q) => $q->where('id', '!=', $ignoreCardId))->exists()) {
        $counter++;
        $slug = $base . '-' . $counter;
    }
    return $slug;
}

function extract_youtube_id(string $url): ?string
{
    $url = trim($url);
    if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
        return $url;
    }
    $patterns = [
        '/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/|youtube\.com\/live\/)([a-zA-Z0-9_-]{11})/i',
        '/[?&]v=([a-zA-Z0-9_-]{11})/i',
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $m)) {
            return $m[1];
        }
    }
    return null;
}

function whatsapp_url(?string $number, ?string $message = ''): string
{
    $digits = preg_replace('/[^0-9]/', '', (string) $number);
    if ($digits === '') {
        return '#';
    }
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }
    $url = 'https://wa.me/' . $digits;
    if (trim((string) $message) !== '') {
        $url .= '?text=' . rawurlencode(trim((string) $message));
    }
    return $url;
}

function tel_url(?string $number): string
{
    $clean = preg_replace('/[^0-9+]/', '', (string) $number);
    return $clean !== '' ? 'tel:' . $clean : '#';
}

function safe_external_url(?string $url): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return '';
    }
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

/**
 * Validate, resize and compress an uploaded image (JPEG/PNG/WebP/GIF).
 * Returns ['ok'=>true,'path'=>'uploads/sub/file.webp'] or ['ok'=>false,'error'=>...]
 */
function process_image_upload(?UploadedFile $file, string $subDir = 'general', int $maxWidth = 1200, int $quality = 82): array
{
    if (!$file || !$file->isValid()) {
        return ['ok' => false, 'error' => 'Upload failed or no file selected.'];
    }
    if ($file->getSize() > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image exceeds maximum size of 5 MB.'];
    }

    $tmpPath = $file->getRealPath();
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmpPath);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, or GIF images are allowed.'];
    }

    $subDir = preg_replace('/[^a-z0-9_-]/i', '', $subDir) ?: 'general';
    $targetDir = public_path('uploads' . DIRECTORY_SEPARATOR . $subDir);
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    $baseName = $subDir . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4));

    if (function_exists('imagecreatetruecolor')) {
        $src = match ($mime) {
            'image/jpeg' => function_exists('imagecreatefromjpeg') ? @imagecreatefromjpeg($tmpPath) : null,
            'image/png'  => function_exists('imagecreatefrompng') ? @imagecreatefrompng($tmpPath) : null,
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : null,
            'image/gif'  => function_exists('imagecreatefromgif') ? @imagecreatefromgif($tmpPath) : null,
            default => null,
        };

        if ($src) {
            $w = imagesx($src);
            $h = imagesy($src);
            $newW = $w;
            $newH = $h;
            if ($w > $maxWidth) {
                $newW = $maxWidth;
                $newH = (int) round($h * ($maxWidth / $w));
            }
            $dst = imagecreatetruecolor($newW, $newH);
            if ($mime !== 'image/jpeg') {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                imagefilledrectangle($dst, 0, 0, $newW, $newH, imagecolorallocatealpha($dst, 0, 0, 0, 127));
            }
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $h);
            imagedestroy($src);

            if (function_exists('imagewebp')) {
                $fileName = $baseName . '.webp';
                if (@imagewebp($dst, $targetDir . DIRECTORY_SEPARATOR . $fileName, $quality)) {
                    imagedestroy($dst);
                    return ['ok' => true, 'path' => 'uploads/' . $subDir . '/' . $fileName];
                }
            }

            $ext = $allowed[$mime];
            $fileName = $baseName . '.' . $ext;
            $destPath = $targetDir . DIRECTORY_SEPARATOR . $fileName;
            $saved = match ($ext) {
                'jpg' => @imagejpeg($dst, $destPath, $quality),
                'png' => @imagepng($dst, $destPath, 7),
                'gif' => @imagegif($dst, $destPath),
                default => false,
            };
            imagedestroy($dst);
            if ($saved) {
                return ['ok' => true, 'path' => 'uploads/' . $subDir . '/' . $fileName];
            }
        }
    }

    $fileName = $baseName . '.' . $allowed[$mime];
    try {
        $file->move($targetDir, $fileName);
        return ['ok' => true, 'path' => 'uploads/' . $subDir . '/' . $fileName];
    } catch (Throwable $e) {
        return ['ok' => false, 'error' => 'Could not save uploaded image.'];
    }
}

function delete_upload(?string $relativePath): void
{
    if (!$relativePath || strpos($relativePath, 'uploads/') !== 0) {
        return;
    }
    $full = realpath(public_path(str_replace('/', DIRECTORY_SEPARATOR, $relativePath)));
    $root = realpath(public_path('uploads'));
    if ($full && $root && strpos($full, $root) === 0 && is_file($full)) {
        @unlink($full);
    }
}

function default_business_hours(): array
{
    return [
        'mon' => ['label' => 'Monday',    'open' => '09:30', 'close' => '18:30', 'closed' => false],
        'tue' => ['label' => 'Tuesday',   'open' => '09:30', 'close' => '18:30', 'closed' => false],
        'wed' => ['label' => 'Wednesday', 'open' => '09:30', 'close' => '18:30', 'closed' => false],
        'thu' => ['label' => 'Thursday',  'open' => '09:30', 'close' => '18:30', 'closed' => false],
        'fri' => ['label' => 'Friday',    'open' => '09:30', 'close' => '18:30', 'closed' => false],
        'sat' => ['label' => 'Saturday',  'open' => '10:00', 'close' => '17:00', 'closed' => false],
        'sun' => ['label' => 'Sunday',    'open' => '10:00', 'close' => '14:00', 'closed' => true],
    ];
}

function business_open_status(?array $hours): array
{
    if (!$hours || !is_array($hours)) {
        return ['has_hours' => false, 'is_open' => false, 'text' => ''];
    }
    $dayKey = strtolower(date('D'));
    if (!isset($hours[$dayKey])) {
        return ['has_hours' => false, 'is_open' => false, 'text' => ''];
    }
    $today = $hours[$dayKey];
    if (!empty($today['closed'])) {
        return ['has_hours' => true, 'is_open' => false, 'text' => 'Closed Today'];
    }
    $now = date('H:i');
    $open = $today['open'] ?? '09:00';
    $close = $today['close'] ?? '18:00';
    $isOpen = ($now >= $open && $now <= $close);
    $fmtOpen = date('g:i A', strtotime($open));
    $fmtClose = date('g:i A', strtotime($close));
    return [
        'has_hours' => true,
        'is_open'   => $isOpen,
        'text'      => $isOpen ? "Open Now · Closes $fmtClose" : "Closed · $fmtOpen – $fmtClose",
    ];
}

function format_time_12h(?string $time): string
{
    return $time ? date('g:i A', strtotime($time)) : '';
}

function time_ago(?string $datetime): string
{
    if (!$datetime) return 'Never';
    $ts = strtotime($datetime);
    if (!$ts) return $datetime;
    $diff = time() - $ts;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y, g:i A', $ts);
}

function social_platforms(): array
{
    return [
        'instagram' => ['label' => 'Instagram', 'placeholder' => 'https://instagram.com/yourhandle', 'color' => '#E4405F'],
        'facebook'  => ['label' => 'Facebook',  'placeholder' => 'https://facebook.com/yourpage',    'color' => '#1877F2'],
        'youtube'   => ['label' => 'YouTube',   'placeholder' => 'https://youtube.com/@yourchannel', 'color' => '#FF0000'],
        'linkedin'  => ['label' => 'LinkedIn',  'placeholder' => 'https://linkedin.com/in/yourprofile','color' => '#0A66C2'],
        'twitter'   => ['label' => 'X / Twitter','placeholder'=> 'https://x.com/yourhandle',         'color' => '#111827'],
        'telegram'  => ['label' => 'Telegram',  'placeholder' => 'https://t.me/yourhandle',          'color' => '#26A5E4'],
        'threads'   => ['label' => 'Threads',   'placeholder' => 'https://threads.net/@yourhandle',  'color' => '#111827'],
    ];
}

if (!defined('APP_NAME')) {
    define('APP_NAME', 'CardCraft');
    define('APP_TAGLINE', 'Smart Digital Visiting Cards for Modern Businesses');
}

function set_flash(string $type, string $message): void
{
    session()->push('cc_flash', ['type' => $type, 'message' => $message]);
}

function get_flashes(): array
{
    return session()->pull('cc_flash', []);
}

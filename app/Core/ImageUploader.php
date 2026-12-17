<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Safe image upload pipeline:
 *  - extension allow-list + finfo MIME + getimagesize signature check
 *  - size (5 MB) and dimension (≤ 6000px, ≥ 200px) limits
 *  - re-encode with GD to WebP (strips metadata/payloads), random filename
 *  - original kept outside the web root in storage/originals
 */
final class ImageUploader
{
    public const MAX_BYTES = 5 * 1024 * 1024;
    public const MAX_DIM = 6000;
    public const MIN_DIM = 200;
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    /** @return array{ok:bool,error?:string,large?:string,small?:string,width?:int,height?:int,sha1?:string} */
    public static function handle(array $file, string $folder = 'products', int $large = 1600, int $small = 600): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Invalid upload.'];
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            return ['ok' => false, 'error' => 'Image is larger than 5 MB.'];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Upload failed. Please try again.'];
        }
        if ($file['size'] > self::MAX_BYTES) {
            return ['ok' => false, 'error' => 'Image is larger than 5 MB.'];
        }
        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return ['ok' => false, 'error' => 'Only JPG, PNG or WebP images are allowed.'];
        }
        $tmp = $file['tmp_name'];
        if (!is_uploaded_file($tmp) && !((PHP_SAPI === 'cli' || defined('AUTOCOM_WEB_SETUP')) && is_file($tmp))) {
            return ['ok' => false, 'error' => 'Invalid upload.'];
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset(self::TYPES[$mime])) {
            return ['ok' => false, 'error' => 'File content is not a valid JPG, PNG or WebP image.'];
        }
        $info = @getimagesize($tmp);
        if (!$info || ($info['mime'] ?? '') !== $mime) {
            return ['ok' => false, 'error' => 'File content is not a valid image.'];
        }
        [$w, $h] = $info;
        if ($w > self::MAX_DIM || $h > self::MAX_DIM) {
            return ['ok' => false, 'error' => 'Image dimensions must be 6000px or less.'];
        }
        if ($w < self::MIN_DIM || $h < self::MIN_DIM) {
            return ['ok' => false, 'error' => 'Image is too small (minimum 200px). Please upload a clearer photo.'];
        }
        $src = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($tmp),
            'image/png' => @imagecreatefrompng($tmp),
            'image/webp' => @imagecreatefromwebp($tmp),
        };
        if (!$src) {
            return ['ok' => false, 'error' => 'Image could not be processed.'];
        }

        $folder = preg_replace('/[^a-z0-9_-]/', '', $folder) ?: 'misc';
        $dir = BASE_PATH . '/public/uploads/' . $folder;
        $origDir = BASE_PATH . '/storage/originals/' . $folder;
        foreach ([$dir, $origDir] as $d) {
            if (!is_dir($d)) {
                mkdir($d, 0755, true);
            }
        }
        $name = bin2hex(random_bytes(12));
        $sha1 = sha1_file($tmp);
        copy($tmp, $origDir . '/' . $name . '.' . self::TYPES[$mime]);

        $lg = self::resizeTo($src, $w, $h, $large);
        $sm = self::resizeTo($src, $w, $h, $small);
        imagewebp($lg, "$dir/$name-lg.webp", 82);
        imagewebp($sm, "$dir/$name-sm.webp", 80);
        $out = ['ok' => true, 'large' => "uploads/$folder/$name-lg.webp", 'small' => "uploads/$folder/$name-sm.webp", 'width' => imagesx($lg), 'height' => imagesy($lg), 'sha1' => $sha1];
        imagedestroy($src);
        return $out;
    }

    private static function resizeTo(\GdImage $src, int $w, int $h, int $max): \GdImage
    {
        $scale = min(1, $max / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 255, 255, 255, 127));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        return $dst;
    }

    /** Delete generated files, only within public/uploads (path traversal safe). */
    public static function delete(?string ...$paths): void
    {
        $root = realpath(BASE_PATH . '/public/uploads');
        foreach ($paths as $p) {
            if (!$p) {
                continue;
            }
            $full = realpath(BASE_PATH . '/public/' . $p);
            if ($full && $root && str_starts_with($full, $root . DIRECTORY_SEPARATOR) && is_file($full)) {
                unlink($full);
            }
        }
    }
}

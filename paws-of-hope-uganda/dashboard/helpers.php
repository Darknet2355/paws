<?php
/**
 * helpers.php
 * Shared utility functions for reading/writing the image manifest
 * and handling uploaded files safely.
 */

require_once __DIR__ . '/config.php';

/**
 * Load the manifest mapping slot keys to their current stored filename.
 * Returns an array like ['hero_background' => 'hero_background_1719999999.jpg', ...]
 */
function load_manifest(): array {
    if (!file_exists(MANIFEST_FILE)) {
        return [];
    }
    $raw = file_get_contents(MANIFEST_FILE);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function save_manifest(array $manifest): bool {
    return file_put_contents(MANIFEST_FILE, json_encode($manifest, JSON_PRETTY_PRINT)) !== false;
}

/**
 * Get the public-facing URL for a slot's current image, or null if none uploaded yet.
 */
function get_slot_image_url(string $slot): ?string {
    $manifest = load_manifest();
    if (empty($manifest[$slot])) {
        return null;
    }
    $path = UPLOADS_DIR . '/' . $manifest[$slot];
    if (!file_exists($path)) {
        return null;
    }
    return UPLOADS_URL . '/' . $manifest[$slot];
}

/**
 * Validate and store an uploaded file for a given slot.
 * Returns ['ok' => true, 'filename' => ...] or ['ok' => false, 'error' => ...]
 */
function handle_upload(string $slot, array $file): array {
    $slots = get_image_slots();
    if (!isset($slots[$slot])) {
        return ['ok' => false, 'error' => 'Unknown image slot.'];
    }

    if (!isset($file['error']) || is_array($file['error'])) {
        return ['ok' => false, 'error' => 'Invalid upload payload.'];
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return ['ok' => false, 'error' => 'No file was selected.'];
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['ok' => false, 'error' => 'The file is too large.'];
        default:
            return ['ok' => false, 'error' => 'Upload failed. Please try again.'];
    }

    if ($file['size'] > MAX_FILE_SIZE_BYTES) {
        $mb = number_format(MAX_FILE_SIZE_BYTES / 1024 / 1024, 1);
        return ['ok' => false, 'error' => "File is larger than the {$mb}MB limit."];
    }

    // Verify the real MIME type from the file contents, not the client-supplied name/type.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $detectedMime = $finfo->file($file['tmp_name']);
    $allowed = unserialize(ALLOWED_MIME_TYPES);

    if (!isset($allowed[$detectedMime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WEBP images are allowed.'];
    }
    $ext = $allowed[$detectedMime];

    // Extra guard: confirm PHP's getimagesize() can read it as a real image.
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        return ['ok' => false, 'error' => 'The file does not appear to be a valid image.'];
    }

    if (!is_dir(UPLOADS_DIR)) {
        mkdir(UPLOADS_DIR, 0775, true);
    }

    $filename = $slot . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $destination = UPLOADS_DIR . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'error' => 'Could not save the file on the server.'];
    }
    chmod($destination, 0644);

    // Remove the previous file for this slot, if one exists, to avoid orphaned files.
    $manifest = load_manifest();
    if (!empty($manifest[$slot])) {
        $oldPath = UPLOADS_DIR . '/' . $manifest[$slot];
        if (file_exists($oldPath)) {
            @unlink($oldPath);
        }
    }

    $manifest[$slot] = $filename;
    save_manifest($manifest);

    return ['ok' => true, 'filename' => $filename];
}

/**
 * Remove the current image for a slot (revert to "no image / placeholder").
 */
function handle_delete(string $slot): array {
    $slots = get_image_slots();
    if (!isset($slots[$slot])) {
        return ['ok' => false, 'error' => 'Unknown image slot.'];
    }

    $manifest = load_manifest();
    if (empty($manifest[$slot])) {
        return ['ok' => false, 'error' => 'There is no image to remove for this slot.'];
    }

    $path = UPLOADS_DIR . '/' . $manifest[$slot];
    if (file_exists($path)) {
        @unlink($path);
    }
    unset($manifest[$slot]);
    save_manifest($manifest);

    return ['ok' => true];
}

function format_bytes(int $bytes): string {
    if ($bytes >= 1024 * 1024) {
        return number_format($bytes / 1024 / 1024, 1) . ' MB';
    }
    return number_format($bytes / 1024, 0) . ' KB';
}

<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function staff_product_input(array $input, string $key): string
{
    $value = $input[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function staff_product_form_values(array $input, bool $isNew): array
{
    $values = [
        'id' => strtolower(staff_product_input($input, 'id')),
        'name' => staff_product_input($input, 'name'),
        'category' => staff_product_input($input, 'category'),
        'price' => staff_product_input($input, 'price'),
        'compare_at' => staff_product_input($input, 'compare_at'),
        'stock' => staff_product_input($input, 'stock'),
        'badge' => staff_product_input($input, 'badge'),
        'description' => staff_product_input($input, 'description'),
        'material' => staff_product_input($input, 'material'),
        'image_alt' => staff_product_input($input, 'image_alt'),
        'is_new' => isset($input['is_new']) && $input['is_new'] === '1',
    ];
    $errors = [];

    if ($isNew && !preg_match('/^[a-z0-9-]{1,80}$/D', $values['id'])) {
        $errors[] = 'Use a product ID with lowercase letters, numbers, and hyphens.';
    }
    if ($values['name'] === '' || strlen($values['name']) > 160) {
        $errors[] = 'Enter a product name up to 160 characters.';
    }
    if ($values['category'] === '' || strlen($values['category']) > 60) {
        $errors[] = 'Enter a category up to 60 characters.';
    }
    if (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $values['price']) || (float) $values['price'] <= 0) {
        $errors[] = 'Enter a price greater than zero with up to two decimal places.';
    }
    if ($values['compare_at'] !== ''
        && (!preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $values['compare_at']) || (float) $values['compare_at'] <= 0)
    ) {
        $errors[] = 'Enter a valid comparison price or leave it empty.';
    }
    if (!preg_match('/^(0|[1-9]\d{0,6})$/D', $values['stock'])) {
        $errors[] = 'Enter a whole-number stock count from 0 to 999999.';
    }
    if (strlen($values['badge']) > 80) {
        $errors[] = 'Keep the product badge under 80 characters.';
    }
    if (strlen($values['material']) > 160) {
        $errors[] = 'Keep the material field under 160 characters.';
    }
    if (strlen($values['description']) > 10000) {
        $errors[] = 'Keep the description under 10000 characters.';
    }
    if ($values['image_alt'] === '') {
        $values['image_alt'] = $values['name'];
    }
    if (strlen($values['image_alt']) > 255) {
        $errors[] = 'Keep the image description under 255 characters.';
    }

    $values['compare_at'] = $values['compare_at'] === '' ? null : $values['compare_at'];
    $values['stock'] = ctype_digit((string) $values['stock']) ? (int) $values['stock'] : 0;

    return [$values, $errors];
}

function staff_render_product_form(array $values, bool $isNew, string $csrfToken, string $currentImage = ''): void
{
    $imageValue = preg_match('/^https?:\/\//i', $currentImage) ? $currentImage : '';
    ?>
    <form class="staff-admin-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= staff_escape($csrfToken) ?>">
        <?php if (!$isNew) { ?>
            <input type="hidden" name="id" value="<?= staff_escape($values['id']) ?>">
            <div class="staff-admin-field">
                <label for="product-id">Product ID</label>
                <input id="product-id" type="text" value="<?= staff_escape($values['id']) ?>" readonly>
                <small>Product IDs stay fixed so existing orders keep their references.</small>
            </div>
        <?php } else { ?>
            <div class="staff-admin-field">
                <label for="product-id">Product ID</label>
                <input id="product-id" name="id" type="text" pattern="[a-z0-9-]{1,80}" maxlength="80" value="<?= staff_escape($values['id']) ?>" placeholder="example-product" required>
                <small>Use lowercase letters, numbers, and hyphens.</small>
            </div>
        <?php } ?>
        <div class="staff-admin-field">
            <label for="product-name">Product name</label>
            <input id="product-name" name="name" type="text" maxlength="160" value="<?= staff_escape($values['name']) ?>" required>
        </div>
        <div class="staff-admin-field">
            <label for="product-category">Category</label>
            <input id="product-category" name="category" type="text" maxlength="60" value="<?= staff_escape($values['category']) ?>" required>
        </div>
        <div class="staff-admin-field">
            <label for="product-price">Price (USD)</label>
            <input id="product-price" name="price" type="number" min="0.01" max="99999999.99" step="0.01" value="<?= staff_escape((string) $values['price']) ?>" required>
        </div>
        <div class="staff-admin-field">
            <label for="product-compare-at">Compare-at price (optional)</label>
            <input id="product-compare-at" name="compare_at" type="number" min="0.01" max="99999999.99" step="0.01" value="<?= staff_escape((string) ($values['compare_at'] ?? '')) ?>">
        </div>
        <div class="staff-admin-field">
            <label for="product-stock">Stock quantity</label>
            <input id="product-stock" name="stock" type="number" min="0" max="999999" step="1" value="<?= staff_escape((string) $values['stock']) ?>" required>
        </div>
        <div class="staff-admin-field">
            <label for="product-badge">Badge (optional)</label>
            <input id="product-badge" name="badge" type="text" maxlength="80" value="<?= staff_escape($values['badge']) ?>">
        </div>
        <div class="staff-admin-field staff-admin-field-wide">
            <label for="product-description">Description</label>
            <textarea id="product-description" name="description" maxlength="10000" required><?= staff_escape($values['description']) ?></textarea>
        </div>
        <div class="staff-admin-field">
            <label for="product-material">Material or details</label>
            <input id="product-material" name="material" type="text" maxlength="160" value="<?= staff_escape($values['material']) ?>">
        </div>
        <div class="staff-admin-field">
            <label for="product-image-alt">Image description</label>
            <input id="product-image-alt" name="image_alt" type="text" maxlength="255" value="<?= staff_escape($values['image_alt']) ?>">
            <small>Describe the visible product for screen-reader users.</small>
        </div>
        <div class="staff-admin-field staff-admin-field-wide">
            <label for="product-image">Upload product image (JPEG, PNG, or WebP; max 5 MB)</label>
            <?php if ($currentImage !== '') { ?>
                <div class="staff-admin-current-image">
                    <img src="<?= staff_escape(staff_product_image_src($currentImage)) ?>" alt="Current product image">
                    <span>Current image</span>
                </div>
            <?php } ?>
            <input id="product-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <small>Uploading a file replaces the current image. Otherwise, add or keep an image URL below.</small>
        </div>
        <div class="staff-admin-field staff-admin-field-wide">
            <label for="product-image-url">Image URL (optional)</label>
            <input id="product-image-url" name="image_url" type="url" maxlength="1000" value="<?= staff_escape($imageValue) ?>" placeholder="https://example.com/image.jpg">
        </div>
        <label class="staff-admin-checkbox">
            <input type="checkbox" name="is_new" value="1" <?= $values['is_new'] ? 'checked' : '' ?>>
            Mark as a new arrival
        </label>
        <div class="staff-admin-form-actions">
            <button class="staff-admin-button staff-admin-button-primary" type="submit"><?= $isNew ? 'Add product' : 'Save changes' ?></button>
            <a class="staff-admin-button" href="product_list.php">Cancel</a>
        </div>
    </form>
    <?php
}

function staff_product_image(mixed $upload, string $imageUrl, string $currentImage = ''): array
{
    if (!is_array($upload)) {
        $upload = [];
    }

    $uploadError = $upload['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($uploadError === UPLOAD_ERR_NO_FILE) {
        if ($imageUrl !== '') {
            $parts = parse_url($imageUrl);
            $scheme = is_array($parts) ? strtolower($parts['scheme'] ?? '') : '';
            if (filter_var($imageUrl, FILTER_VALIDATE_URL) && in_array($scheme, ['http', 'https'], true)) {
                return ['url' => $imageUrl, 'error' => null, 'uploaded' => false];
            }
            return ['url' => null, 'error' => 'Enter a valid image URL or upload an image.', 'uploaded' => false];
        }

        if ($currentImage !== '') {
            return ['url' => $currentImage, 'error' => null, 'uploaded' => false];
        }

        return ['url' => null, 'error' => 'Choose an image file or provide an image URL.', 'uploaded' => false];
    }

    if ($uploadError !== UPLOAD_ERR_OK) {
        return ['url' => null, 'error' => 'The image upload failed. Choose a smaller image and try again.', 'uploaded' => false];
    }

    $temporaryPath = $upload['tmp_name'] ?? '';
    $fileSize = $upload['size'] ?? 0;
    if (!is_string($temporaryPath) || !is_int($fileSize) || $fileSize < 1 || $fileSize > 5 * 1024 * 1024) {
        return ['url' => null, 'error' => 'Choose an image smaller than 5 MB.', 'uploaded' => false];
    }

    $imageInfo = @getimagesize($temporaryPath);
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!is_array($imageInfo)
        || !isset($extensions[$mimeType])
        || ($imageInfo[0] * $imageInfo[1]) > 30000000
    ) {
        return ['url' => null, 'error' => 'Upload a JPEG, PNG, or WebP image under 30 megapixels.', 'uploaded' => false];
    }

    $directory = dirname(__DIR__) . '/assets/uploads/products';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        return ['url' => null, 'error' => 'The product image folder could not be created.', 'uploaded' => false];
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
    if (!move_uploaded_file($temporaryPath, $directory . '/' . $filename)) {
        return ['url' => null, 'error' => 'The uploaded image could not be saved.', 'uploaded' => false];
    }

    return ['url' => 'assets/uploads/products/' . $filename, 'error' => null, 'uploaded' => true];
}

function staff_remove_product_image(string $imageUrl): void
{
    $prefix = 'assets/uploads/products/';
    if (!str_starts_with($imageUrl, $prefix)) {
        return;
    }

    $filename = substr($imageUrl, strlen($prefix));
    if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $filename)) {
        return;
    }

    $path = dirname(__DIR__) . '/' . $prefix . $filename;
    if (is_file($path)) {
        unlink($path);
    }
}

function staff_product_image_src(string $imageUrl): string
{
    return preg_match('/^https?:\/\//i', $imageUrl) ? $imageUrl : '../' . ltrim($imageUrl, '/');
}
<?php
require_once __DIR__ . '/../../config/cloudinary.php';

$message = '';
$message_type = '';
$errors = [];
$character_data = [];
$is_update_successful = false;

$character_id = (int)_get('id');

if ($character_id <= 0) {
    $message = "ID Karakter tidak valid.";
    $message_type = 'error';
    exit(header("Location: ?p=characters&msg=".urlencode($message))); 
}

// --- 2. LOGIKA MENGAMBIL DATA KARAKTER LAMA (GET) ---
$sql_select = "SELECT * FROM characters WHERE id = ?";
$stmt_select = $db->conn->prepare($sql_select);
$stmt_select->bind_param("i", $character_id);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows === 0) {
    $message = "Karakter dengan ID tersebut tidak ditemukan.";
    $message_type = 'error';
    exit(header("Location: ?p=characters&msg=".urlencode($message))); 
}

$character_data = $result->fetch_assoc();
$stmt_select->close();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(_post('name'));
    $birthname = trim(_post('birthname'));
    $height = (int)_post('height');
    $weight = (int)_post('weight');
    $origin = trim(_post('origin'));
    $strength = trim(_post('strength'));
    $affiliation = trim(_post('affiliation'));
    $planet = trim(_post('planet'));
    $universe = trim(_post('universe'));
    $superpower = trim(_post('superpower'));
    $religions = trim(_post('religions'));
    $occupations = trim(_post('occupations'));
    $description = trim(_post('description'));
    
    if (empty($name)) $errors[] = "Nama karakter wajib diisi";
    if (empty($birthname)) $errors[] = "Nama asli wajib diisi";
    if ($height <= 0) $errors[] = "Tinggi badan harus lebih dari 0";
    if ($weight <= 0) $errors[] = "Berat badan harus lebih dari 0";
    
    $picture_url = $character_data['pictures']; 
    $upload_success = true;

    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $file_type = $_FILES['picture']['type'];
        
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Format gambar harus JPG, PNG, atau GIF";
            $upload_success = false;
        } else {
            $new_picture_url = uploadToCloudinary($_FILES['picture']['tmp_name']);
            if (!$new_picture_url) {
                $errors[] = "Gagal mengupload gambar baru ke Cloudinary";
                $upload_success = false;
            } else {
                $picture_url = $new_picture_url; 
            }
        }
    } 

    if (empty($errors) && $upload_success) {
        $sql_update = "UPDATE characters SET 
                        name = ?, birthname = ?, height = ?, weight = ?, origin = ?, 
                        strength = ?, affiliation = ?, planet = ?, universe = ?, 
                        superpower = ?, religions = ?, occupations = ?, description = ?, 
                        pictures = ? 
                        WHERE id = ?";
        
        $stmt_update = $db->conn->prepare($sql_update);
        $stmt_update->bind_param("ssiissssssssssi", 
            $name, $birthname, $height, $weight, $origin, $strength, 
            $affiliation, $planet, $universe, $superpower, $religions, 
            $occupations, $description, $picture_url, $character_id
        );
        
        if ($stmt_update->execute()) {
            $message = "Karakter berhasil diperbarui!";
            $message_type = 'success';
            $is_update_successful = true;

            $character_data = [
                'name' => $name, 'birthname' => $birthname, 'height' => $height, 'weight' => $weight, 
                'origin' => $origin, 'strength' => $strength, 'affiliation' => $affiliation, 
                'planet' => $planet, 'universe' => $universe, 'superpower' => $superpower, 
                'religions' => $religions, 'occupations' => $occupations, 
                'description' => $description, 'pictures' => $picture_url, 'id' => $character_id
            ];
            
            header("refresh:2;url=?p=characters");
        } else {
            $message = "Gagal memperbarui karakter: " . $stmt_update->error;
            $message_type = 'error';
        }
        $stmt_update->close();
    } else {

        $character_data = [
            'name' => $name, 'birthname' => $birthname, 'height' => $height, 'weight' => $weight, 
            'origin' => $origin, 'strength' => $strength, 'affiliation' => $affiliation, 
            'planet' => $planet, 'universe' => $universe, 'superpower' => $superpower, 
            'religions' => $religions, 'occupations' => $occupations, 
            'description' => $description, 'pictures' => $character_data['pictures'], 'id' => $character_id
        ];

        $message = implode("<br>", $errors);
        $message_type = 'error';
    }
}


if (!function_exists('esc')) {
    function esc($data) {
        return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('_post')) {
    function _post($key) { return $_POST[$key] ?? null; }
    function _get($key) { return $_GET[$key] ?? null; }
}
?>
<link rel="stylesheet" href="../css/create_character.css">
<div class="container">
    <div class="form-header">
        <h1><i class="fas fa-user-edit"></i> Edit Karakter: <?= esc($character_data['name'] ?? 'N/A') ?></h1>
        <a href="?p=characters" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($message): ?>
        <div class="message <?= $message_type ?>">
            <i class="fas fa-<?= $message_type === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="character-form">
        <div class="form-grid">
            <div class="form-column">
                <div class="form-group">
                    <label for="name">Nama Karakter <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required 
                            placeholder="Contoh: Spider-Man (Peter Parker)"
                            value="<?= esc($character_data['name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="birthname">Nama Asli <span class="required">*</span></label>
                    <input type="text" id="birthname" name="birthname" required 
                            placeholder="Contoh: Peter Benjamin Parker"
                            value="<?= esc($character_data['birthname'] ?? '') ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="height">Tinggi (cm) <span class="required">*</span></label>
                        <input type="number" id="height" name="height" required 
                                placeholder="178" value="<?= esc($character_data['height'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="weight">Berat (kg) <span class="required">*</span></label>
                        <input type="number" id="weight" name="weight" required 
                                placeholder="76" value="<?= esc($character_data['weight'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="origin">Asal</label>
                    <input type="text" id="origin" name="origin" 
                            placeholder="Contoh: New York City, Earth-616"
                            value="<?= esc($character_data['origin'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="planet">Planet</label>
                    <input type="text" id="planet" name="planet" 
                            placeholder="Contoh: Earth"
                            value="<?= esc($character_data['planet'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="universe">Universe</label>
                    <input type="text" id="universe" name="universe" 
                            placeholder="Contoh: Earth-616"
                            value="<?= esc($character_data['universe'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="religions">Agama</label>
                    <input type="text" id="religions" name="religions" 
                            placeholder="Contoh: Protestant"
                            value="<?= esc($character_data['religions'] ?? '') ?>">
                </div>
            </div>

            <div class="form-column">
                <div class="form-group">
                    <label for="strength">Kekuatan</label>
                    <input type="text" id="strength" name="strength" 
                            placeholder="Contoh: Enhanced human strength"
                            value="<?= esc($character_data['strength'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="affiliation">Afiliasi</label>
                    <input type="text" id="affiliation" name="affiliation" 
                            placeholder="Contoh: Avengers, X-Men"
                            value="<?= esc($character_data['affiliation'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="superpower">Superpower</label>
                    <textarea id="superpower" name="superpower" rows="3"
                                placeholder="Contoh: Wall-crawling, spider-sense, superhuman strength"><?= esc($character_data['superpower'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="occupations">Pekerjaan</label>
                    <textarea id="occupations" name="occupations" rows="3"
                                placeholder="Contoh: Photographer, Teacher, Scientist"><?= esc($character_data['occupations'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4"
                                placeholder="Deskripsi singkat karakter..."><?= esc($character_data['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="picture">Gambar Karakter (Biarkan kosong jika tidak diubah)</label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="picture" name="picture" accept="image/*">
                        <div class="file-upload-preview" id="imagePreview">
                            <?php if (!empty($character_data['pictures'])): ?>
                                <img src="<?= esc($character_data['pictures']) ?>" alt="Current Character Picture" class="current-picture">
                            <?php else: ?>
                                <span class="placeholder-text">Pilih file baru atau biarkan gambar lama.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <small class="form-hint">Format: JPG, PNG, GIF. Max 5MB. Gambar lama akan diganti jika Anda mengunggah file baru.</small>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Perbarui Karakter
            </button>
            <a href="?p=character" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
<script src="../../js/update_character.js"></script>
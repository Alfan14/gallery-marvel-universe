<?php
require_once __DIR__ . '/../../config/cloudinary.php';

$message = '';
$message_type = '';
$errors = [];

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
    
    $picture_url = '';
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        $file_type = $_FILES['picture']['type'];
        
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Format gambar harus JPG, PNG, atau GIF";
        } else {
            $picture_url = uploadToCloudinary($_FILES['picture']['tmp_name']);
            if (!$picture_url) {
                $errors[] = "Gagal mengupload gambar ke Cloudinary";
            }
        }
    } else {
        $errors[] = "Gambar karakter wajib diupload";
    }
    
    if (empty($errors)) {
        $sql = "INSERT INTO characters (name, birthname, height, weight, origin, strength, affiliation, planet, universe, superpower, religions, occupations, description, pictures) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->conn->prepare($sql);
        $stmt->bind_param("ssiissssssssss", 
            $name, $birthname, $height, $weight, $origin, $strength, 
            $affiliation, $planet, $universe, $superpower, $religions, 
            $occupations, $description, $picture_url
        );
        
        if ($stmt->execute()) {
            $message = "Karakter berhasil ditambahkan!";
            $message_type = 'success';
            
            header("refresh:2;url=?p=characters");
        } else {
            $message = "Gagal menambahkan karakter: " . $stmt->error;
            $message_type = 'error';
        }
        $stmt->close();
    } else {
        $message = implode("<br>", $errors);
        $message_type = 'error';
    }
}
?>
<link rel="stylesheet" href="../../css/create_character.css">
<div class="container">
    <div class="form-header">
        <h1><i class="fas fa-user-plus"></i> Tambah Karakter Baru</h1>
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
                           value="<?= esc(_post('name')) ?>">
                </div>

                <div class="form-group">
                    <label for="birthname">Nama Asli <span class="required">*</span></label>
                    <input type="text" id="birthname" name="birthname" required 
                           placeholder="Contoh: Peter Benjamin Parker"
                           value="<?= esc(_post('birthname')) ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="height">Tinggi (cm) <span class="required">*</span></label>
                        <input type="number" id="height" name="height" required 
                               placeholder="178" value="<?= esc(_post('height')) ?>">
                    </div>

                    <div class="form-group">
                        <label for="weight">Berat (kg) <span class="required">*</span></label>
                        <input type="number" id="weight" name="weight" required 
                               placeholder="76" value="<?= esc(_post('weight')) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="origin">Asal</label>
                    <input type="text" id="origin" name="origin" 
                           placeholder="Contoh: New York City, Earth-616"
                           value="<?= esc(_post('origin')) ?>">
                </div>

                <div class="form-group">
                    <label for="planet">Planet</label>
                    <input type="text" id="planet" name="planet" 
                           placeholder="Contoh: Earth"
                           value="<?= esc(_post('planet')) ?>">
                </div>

                <div class="form-group">
                    <label for="universe">Universe</label>
                    <input type="text" id="universe" name="universe" 
                           placeholder="Contoh: Earth-616"
                           value="<?= esc(_post('universe')) ?>">
                </div>

                <div class="form-group">
                    <label for="religions">Agama</label>
                    <input type="text" id="religions" name="religions" 
                           placeholder="Contoh: Protestant"
                           value="<?= esc(_post('religions')) ?>">
                </div>
            </div>

            <div class="form-column">
                <div class="form-group">
                    <label for="strength">Kekuatan</label>
                    <input type="text" id="strength" name="strength" 
                           placeholder="Contoh: Enhanced human strength"
                           value="<?= esc(_post('strength')) ?>">
                </div>

                <div class="form-group">
                    <label for="affiliation">Afiliasi</label>
                    <input type="text" id="affiliation" name="affiliation" 
                           placeholder="Contoh: Avengers, X-Men"
                           value="<?= esc(_post('affiliation')) ?>">
                </div>

                <div class="form-group">
                    <label for="superpower">Superpower</label>
                    <textarea id="superpower" name="superpower" rows="3"
                              placeholder="Contoh: Wall-crawling, spider-sense, superhuman strength"><?= esc(_post('superpower')) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="occupations">Pekerjaan</label>
                    <textarea id="occupations" name="occupations" rows="3"
                              placeholder="Contoh: Photographer, Teacher, Scientist"><?= esc(_post('occupations')) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Deskripsi singkat karakter..."><?= esc(_post('description')) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="picture">Gambar Karakter <span class="required">*</span></label>
                    <div class="file-upload-wrapper">
                        <input type="file" id="picture" name="picture" accept="image/*" required>
                        <div class="file-upload-preview" id="imagePreview"></div>
                    </div>
                    <small class="form-hint">Format: JPG, PNG, GIF. Max 5MB</small>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Simpan Karakter
            </button>
            <a href="?p=character" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
<script src="../../js/create_character.js">
</script>
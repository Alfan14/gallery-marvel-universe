<?php
$search = _get('search', '');

$query = "SELECT * FROM characters";

if ($search) {
    $search_escaped = mysqli_real_escape_string($db->conn, $search);
    $query .= " WHERE (name LIKE '%{$search_escaped}%' OR description LIKE '%{$search_escaped}%')";
}

$query .= " ORDER BY name ASC";

$characters = $db->get_results($query);
?>

<div class="galeri-page">
    <section class="galeri-header">
        <h1>Galeri Karakter Marvel</h1>
        <p>Jelajahi koleksi lengkap karakter Marvel kesayangan Anda</p>
    </section>

    <section class="galeri-filters">
        <form method="get" class="filter-form">
            <input type="hidden" name="m" value="galeri">
            
            <div class="search-box">
                <input type="text" name="search" placeholder="Cari karakter..." 
                       value="<?= esc($search) ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </section>

    <section class="galeri-grid">
        <?php if (empty($characters)): ?>
            <div class="no-results">
                <i class="fas fa-search"></i>
                <p>Tidak ada karakter ditemukan</p>
            </div>
        <?php else: ?>
            <?php foreach ($characters as $char): ?>
            <a href="?m=character&id=<?= $char->id ?>" class="character-card-link">
                <div class="character-card">
                    <img src="<?= esc(get_image_url($char->pictures)) ?>" 
                         alt="<?= esc($char->name) ?>"
                         onerror="this.src='assets/images/placeholder.png'">
                    <div class="card-info">
                        <h3><?= esc($char->name) ?></h3>
                        <span class="tag hero">Character</span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
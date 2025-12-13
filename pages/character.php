<?php
$id = _get('id', 0);

if (!$id) {
    redirect('index.php?m=galeri');
    exit;
}

$character = $db->get_row("SELECT * FROM characters WHERE id = " . intval($id));

if (!$character) {
    echo '<div class="alert alert-danger">Karakter tidak ditemukan!</div>';
    echo '<a href="?m=galeri" class="btn primary">Kembali ke Galeri</a>';
    exit;
}

$related = $db->get_results("SELECT * FROM characters WHERE id != " . intval($id) . " ORDER BY RAND() LIMIT 4");
?>

<div class="character-detail-page">
    <div class="breadcrumb">
        <a href="?m=home">Home</a>
        <span>/</span>
        <a href="?m=galeri">Galeri</a>
        <span>/</span>
        <span><?= esc($character->name) ?></span>
    </div>

    <section class="character-header">
        <div class="character-image">
          <img src="<?= esc(get_image_url($character->pictures)) ?>" 
                alt="<?= esc($character->name) ?>"
                onerror="this.src='assets/images/placeholder.png'">
        </div>
        
        <div class="character-info">
            <h1><?= esc($character->name) ?></h1>
            
            <?php if (!empty($character->birthname)): ?>
            <p class="real-name">
                <i class="fas fa-user"></i> 
                <strong>Nama Asli:</strong> <?= esc($character->birthname) ?>
            </p>
            <?php endif; ?>
            
            <span class="tag hero">Marvel Character</span>
            
            <?php if (!empty($character->description)): ?>
            <div class="description">
                <h3>Deskripsi</h3>
                <p><?= nl2br(esc($character->description)) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="character-details">
        <div class="detail-grid">
            <?php if (!empty($character->origin)): ?>
            <div class="detail-card">
                <i class="fas fa-book"></i>
                <h4>Asal</h4>
                <p><?= esc($character->origin) ?></p>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($character->occupations)): ?>
            <div class="detail-card">
                <i class="fas fa-pencil-alt"></i>
                <h4>Pekerjaan</h4>
                <p><?= esc($character->occupations) ?></p>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($character->superpower)): ?>
            <div class="detail-card full-width">
                <i class="fas fa-bolt"></i>
                <h4>Power & Abilities</h4>
                <p><?= nl2br(esc($character->superpower)) ?></p>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($character->affiliation)): ?>
            <div class="detail-card">
                <i class="fas fa-users"></i>
                <h4>Afiliasi</h4>
                <p><?= esc($character->affiliation) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($related)): ?>
    <section class="related-characters">
        <h2>Karakter Lainnya</h2>
        <div class="related-grid">
            <?php foreach ($related as $rel): ?>
            <a href="?m=character&id=<?= $rel->id ?>" class="character-card-link">
                <div class="character-card">
                    <img src="<?= esc(get_image_url($rel->pictures)) ?>" 
                         alt="<?= esc($rel->name) ?>"
                         onerror="this.src='assets/images/placeholder.png'">
                    <div class="card-info">
                        <h3><?= esc($rel->name) ?></h3>
                        <span class="tag hero">Character</span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <div class="back-button">
        <a href="?m=galeri" class="btn primary">
            <i class="fas fa-arrow-left"></i> Kembali ke Galeri
        </a>
    </div>
</div>
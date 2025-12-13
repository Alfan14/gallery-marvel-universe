<?php
$message = '';
$message_type = '';

$characters_per_page = 5; 
$current_page = (int)(_get('page') ?? 1);
$offset = ($current_page - 1) * $characters_per_page;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = _post('action');
    
    if ($action === 'delete') {
        $id = (int)_post('id');
        $sql = "DELETE FROM characters WHERE id = $id";
        $db->query($sql);
        
        if ($db->conn->affected_rows > 0) {
            $message = "Karakter berhasil dihapus!";
            $message_type = 'success';
        } else {
            $message = "Karakter tidak ditemukan.";
            $message_type = 'error';
        }
    }
}

$total_characters = $db->get_var("SELECT COUNT(*) FROM characters") ?? 0;
$total_pages = ceil($total_characters / $characters_per_page);

$characters = $db->get_results("
    SELECT id, name, birthname, pictures, affiliation 
    FROM characters 
    ORDER BY id ASC 
    LIMIT $characters_per_page OFFSET $offset
");
?>
<link rel="stylesheet" href="../../css/character_admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<div class="container character-management-container">
    <div class="form-header">
        <h1>Manajemen Karakter</h1>
        <a href="?p=character_create" class="btn btn-create">
            <i class="fas fa-plus"></i> TAMBAH KARAKTER BARU
        </a>
    </div>

    <?php if ($message): ?>
        <div class="message <?= $message_type ?>">
            <i class="fas fa-info-circle"></i> <?= esc($message) ?>
        </div>
    <?php endif; ?>

    <div class="character-table-wrapper">
        <table class="data-table character-table">
            <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 15%;">Gambar</th>
                    <th style="width: 25%;">Nama</th>
                    <th style="width: 25%;">Nama Asli</th>
                    <th style="width: 15%;">Afiliasi</th>
                    <th style="width: 15%;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($characters)): ?>
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data karakter.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($characters as $char): ?>
                        <tr>
                            <td><?= esc($char->id) ?></td>
                            <td>
                                <img src="<?= esc(get_image_url($char->pictures)) ?>" 
                                     alt="<?= esc($char->name) ?>"
                                     class="character-thumbnail"
                                     onerror="this.src='../assets/images/placeholder.png'">
                            </td>
                            <td><?= esc($char->name) ?></td>
                            <td><?= esc($char->birthname) ?></td>
                            <td><?= esc($char->affiliation) ?></td>
                            <td>
                                <a href="?p=character_edit&id=<?= $char->id ?>" class="action-link edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                
                                <form method="POST" class="delete-form" 
                                      onsubmit="return confirm('Yakin ingin menghapus karakter <?= esc($char->name) ?>?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $char->id ?>">
                                    <button type="submit" class="action-link delete">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total_pages > 1): ?>
    <div class="pagination-controls">
        <span class="page-info">Halaman <?= $current_page ?> dari <?= $total_pages ?> (Total: <?= $total_characters ?> Karakter)</span>
        <div class="pagination-buttons">
            <?php if ($current_page > 1): ?>
                <a href="?p=character&page=<?= $current_page - 1 ?>" class="pagination-btn prev">
                    <i class="fas fa-angle-left"></i> Previous
                </a>
            <?php else: ?>
                <span class="pagination-btn disabled"><i class="fas fa-angle-left"></i> Previous</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php 
                    $display_range = 2;
                    if ($i == 1 || $i == $total_pages || ($i >= $current_page - $display_range && $i <= $current_page + $display_range)):
                ?>
                    <a href="?p=character&page=<?= $i ?>" class="pagination-btn number <?= ($i == $current_page) ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php elseif ($i == $current_page - $display_range - 1 || $i == $current_page + $display_range + 1): ?>
                    <span class="pagination-dots">...</span>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <a href="?p=character&page=<?= $current_page + 1 ?>" class="pagination-btn next">
                    Next <i class="fas fa-angle-right"></i>
                </a>
            <?php else: ?>
                <span class="pagination-btn disabled">Next <i class="fas fa-angle-right"></i></span>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
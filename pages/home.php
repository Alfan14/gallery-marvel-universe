<?php
$characters = [
    ['image' => './assets/images/iron_man_placeholder.png', 'name' => 'Iron Man'],
    ['image' => './assets/images/hawkeye_placeholder.png', 'name' => 'Hawkeye'],
    ['image' => './assets/images/carol_danvers_placeholder.png', 'name' => 'Carol Danvers'],
    ['image' => './assets/images/hulk_placeholder.png', 'name' => 'Hulk'],
];

$movies = [
    ['image' => './assets/images/movie_infinity_war_placeholder.jpg', 'title' => 'Infinity War', 'rating' => '7.8'],
    ['image' => './assets/images/movie_endgame_placeholder.jpeg', 'title' => 'End Game', 'rating' => '8.6'],
    ['image' => './assets/images/movie_recent_placeholder.jpeg', 'title' => 'Recent Movie', 'rating' => '8.4'],
];

$footer_links = [
    'COMICS' => [
        ['text' => 'The Avengers', 'url' => '#'],
        ['text' => 'The X-Men', 'url' => '#'],
    ],
    'MOVIES' => [
        ['text' => 'The Avengers', 'url' => '#'],
        ['text' => 'Guardians of...', 'url' => '#'],
    ],
    'TV SERIES' => [
        ['text' => 'Loki', 'url' => '#'],
        ['text' => 'WandaVision', 'url' => '#'],
    ],
];
?>

<section class="hero-section">
    <div class="hero-content">
        <h1 class="text-uppercase">
            <span style="font-size: 0.7em; display: block; font-weight: 600;">BEST</span>
            CHARACTERS 
            <span style="display: block;">EVER MADE IN</span>
            COMICS
        </h1>
        <p>Eksplorasi karakter, cerita, dan semesta Marvel dengan sistem ahli kami. Telusuri lebih dalam sejarah komik.</p>
        
        <div class="hero-buttons">
            <a href="index.php?m=galeri" class="btn primary">
                EKPLORASI
            </a>
            <a href="#" class="btn secondary" onclick="alert('Fungsi trailer belum tersedia.')">
                <i class="fas fa-play"></i> TONTON TRAILER
            </a>
        </div>
    </div>

    <div class="hero-image">
        <img src="./assets/images/captain_america_placeholder.png" alt="Captain America" class="cap-img">
        <img src="./assets/images/spiderman_placeholder.png" alt="Spiderman" class="spider-img">
        </div>
</section>

<section class="movies-section">
    <div class="movies-left-panel">
        <img src="assets/images/gauntlet_placeholder.png" alt="Infinity Gauntlet" class="gauntlet-img">
    </div>
    <div class="movies-right-panel">
        <h2>Film & Serial Marvel Wajib Tonton</h2>
        <p>Daftar film dan serial yang wajib kamu tonton untuk memahami alur cerita utama MCU.</p>
        <div class="movie-list">
            </div>
        <a href="index.php?m=galeri" class="btn tertiary">Lihat Semua Film</a>
    </div>
</section>


<section class="characters-section" id="characters">
    <h2>Characters</h2>
    <div class="character-list">
        <?php foreach ($characters as $char): ?>
        <div class="character-card">
            <img src="<?= $char['image'] ?>" alt="<?= $char['name'] ?>">
            <p><?= $char['name'] ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="movies-section">
    <div class="movies-left-panel">
        <img src="./assets/images/gauntlet_placeholder.png" alt="Infinity Gauntlet" class="gauntlet-img">
    </div>
    <div class="movies-right-panel">
        <h2>Recent Avenger movies</h2>
        <p>Lihat detail film-film terbaru dan terpopuler dari Avengers.</p>
        <div class="movie-list">
            <?php foreach ($movies as $movie): ?>
            <div class="movie-card">
                <img src="<?= $movie['image'] ?>" alt="<?= $movie['title'] ?>">
                <p class="movie-rating"><?= $movie['rating'] ?>/10</p>
            </div>
            <?php endforeach; ?>
        </div>
        <a href="?m=galeri" class="btn tertiary">Lihat Semua</a>
    </div>
</section>

<section class="footer-links-section">
    <div class="links-container">
        <div class="logo-area">
            <h3>Marvel Fanbase</h3>
            <div class="social-icons">
                <i class="fab fa-facebook"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-youtube"></i>
            </div>
        </div>
        <?php foreach ($footer_links as $category => $links): ?>
        <div class="link-column">
            <h4><?= $category ?></h4>
            <ul>
                <?php foreach ($links as $link): ?>
                <li><a href="<?= $link['url'] ?>"><?= $link['text'] ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    </div>
</section>
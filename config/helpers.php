<?php
/**
 * helpers.php
 * Kumpulan fungsi-fungsi bantu untuk keamanan (Sanitasi XSS) dan kemudahan 
 * dalam mengambil data dari request (GET, POST).
 */

if (!function_exists('_get')) {
    /**
     * Mengambil nilai dari $_GET superglobal.
     * @param string $key Kunci data yang dicari.
     * @return mixed Nilai data, atau null jika tidak ditemukan.
     */
    function _get(string $key)
    {
        return $_GET[$key] ?? null;
    }
}

if (!function_exists('_post')) {
    /**
     * Mengambil nilai dari $_POST superglobal.
     * @param string $key Kunci data yang dicari.
     * @return mixed Nilai data, atau null jika tidak ditemukan.
     */
    function _post(string $key)
    {
        return $_POST[$key] ?? null;
    }
}

if (!function_exists('esc')) {
    /**
     * Fungsi Sanitasi Dasar (Escape) untuk mencegah Cross-Site Scripting (XSS).
     * Fungsi ini harus digunakan setiap kali data dari pengguna akan ditampilkan di HTML.
     *
     * @param mixed $data Data yang akan di-escape (string, number, atau null).
     * @return string Data yang sudah di-escape (aman untuk ditampilkan di HTML).
     */
    function esc($data)
    {
        if (is_null($data)) {
            return '';
        }
        if (!is_string($data)) {
            $data = (string)$data;
        }

        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url)
    {
        header("Location: " . $url);
        exit();
    }
}
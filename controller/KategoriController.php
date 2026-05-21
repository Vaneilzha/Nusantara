<?php
// web.musthes/controller/KategoriController.php
// JANGAN ADA SPASI ATAU KARAKTER SEBELUM <?php !!!

require_once __DIR__ . '/../model/Kategori.php';

class KategoriController {
    
    // Fungsi redirect yang aman
    private function safeRedirect($url) {
        if (!headers_sent()) {
            header("Location: " . $url);
            exit();
        } else {
            echo "<script>window.location.href = '" . $url . "';</script>";
            echo "<noscript><meta http-equiv='refresh' content='0;url=" . $url . "'></noscript>";
            exit();
        }
    }

    public function index() {
        $kategori = new Kategori();
        $data = $kategori->getAll();
        
        // Pastikan session sudah start
        if (session_status() === PHP_SESSION_NONE) {
        
        }
        
        $_SESSION['kategori_data'] = $data;
        
        include __DIR__ . '/../page/admin/admin-page/view_genre.php';
        exit();
    }

    public function create() {
        include __DIR__ . '/../page/admin/admin-page/input_genre.php';
        exit();
    }

    public function __construct() {
        $this->kategori = new Kategori();
    }
    
    public function store() {
        if (!empty($_POST['nama_kategori'])) {

            $this->kategori->store(
                $_POST['nama_kategori'],
                $_POST['deskripsi'] ?? ''
            );

            $this->safeRedirect('?page=kategori&action=index');

        } else {
            $this->safeRedirect('?page=kategori&action=create&error=1');
        }
    }


    public function delete() {
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $id = (int)$_GET['id'];
            $kategori = new Kategori();
            $kategori->delete($id);
            
            $this->safeRedirect('?page=kategori&action=index');
        } else {
            $this->safeRedirect('?page=kategori&action=index');
        }
    }
}

// JANGAN ADA SPASI ATAU KARAKTER SETELAH ?> 
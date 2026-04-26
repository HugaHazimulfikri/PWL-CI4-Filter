<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
    <h1><i class="bi bi-box-seam"></i> Daftar Produk</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item active">Produk</li>
        </ol>
    </nav>
</div><section class="section">
    <div class="row">
        
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card mb-4 shadow-sm">
                <div class="card-body mt-3">
                    <h5 class="card-title p-0 m-0 pb-1">Sepatu Sneakers</h5>
                    <span class="badge bg-light text-dark mb-2">Fashion</span>
                    
                    <p class="card-text small mb-3">
                        Deskripsi singkat produk bisa ditampilkan di sini sebagai pengisi ruang agar card tidak terlalu kosong.
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <h6 class="text-primary fw-bold m-0">Rp 250.000</h6>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-sm">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card mb-4 shadow-sm">
                <div class="card-body mt-3">
                    <h5 class="card-title p-0 m-0 pb-1">Tas Ransel</h5>
                    <span class="badge bg-light text-dark mb-2">Aksesoris</span>
                    
                    <p class="card-text small mb-3">
                        Tas ransel kuat dan tahan lama, cocok untuk kegiatan sehari-hari atau ke kampus.
                    </p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <h6 class="text-primary fw-bold m-0">Rp 150.000</h6>
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary btn-sm">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        </div>
</section>

<?= $this->endSection() ?>
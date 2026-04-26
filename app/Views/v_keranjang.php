<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
    <h1><i class="bi bi-cart3"></i> Keranjang Belanja</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item active">Keranjang</li>
        </ol>
    </nav>
</div><section class="section">
    <div class="row">
        
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Item di Keranjang Anda</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Kuantitas</th>
                                    <th scope="col" class="text-center">Subtotal</th>
                                    <th scope="col" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="fw-bold">Sepatu Sneakers</span><br>
                                        <small class="text-muted">Kategori: Fashion</small>
                                    </td>
                                    <td>Rp 250.000</td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm" value="1" min="1" style="width: 70px;">
                                    </td>
                                    <td class="text-center">Rp 250.000</td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm" title="Hapus Item"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <span class="fw-bold">Tas Ransel</span><br>
                                        <small class="text-muted">Kategori: Aksesoris</small>
                                    </td>
                                    <td>Rp 150.000</td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm" value="2" min="1" style="width: 70px;">
                                    </td>
                                    <td class="text-center">Rp 300.000</td>
                                    <td class="text-center">
                                        <button class="btn btn-danger btn-sm" title="Hapus Item"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Pesanan</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>Rp 550.000</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon</span>
                        <strong class="text-danger">- Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 align-items-center">
                        <span class="fw-bold">Total Harga</span>
                        <strong class="fs-5 text-primary">Rp 550.000</strong>
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Lanjut Checkout
                        </button>
                        <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Belanja Lagi
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>
<?= $this->extend('layout/kasir') ?>

<?= $this->section('content') ?>

<!-- Load Html5-QRCode Library -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<style>
    /* Un-mirror the camera if it looks backwards */
    #reader video {
        transform: scaleX(-1) !important; 
    }
</style>

<div class="container-fluid">

    <div class="row">
        <!-- LEFT COLUMN: SCANNER & PRODUCT LIST -->
        <div class="col-md-7">
            
            <!-- SCANNER CARD -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-qrcode me-2"></i> Scan Barcode
                </div>
                <div class="card-body text-center">
                    <div id="reader" style="width: 100%; min-height: 300px; background: #eee;"></div>
                    <p class="text-muted mt-2 small">Arahkan kamera ke barcode produk</p>
                    
                    <div class="mt-3">
                        <label class="form-label fw-bold">Atau Ketik Barcode Manual</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                            <input type="text" id="manual-barcode" class="form-control form-control-lg" placeholder="Scan atau ketik angka barcode...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- MANUAL SEARCH -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <i class="fas fa-search me-2"></i> Cari Produk Manual
                </div>
                <div class="card-body">
                    <input type="text" id="search-product" class="form-control form-control-lg mb-3" placeholder="Ketik nama produk...">
                    
                    <div class="d-grid gap-2" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover align-middle">
                            <tbody id="product-list">
                                <?php foreach($produk as $p): ?>
                                <tr class="product-item" data-name="<?= strtolower($p['nama']) ?>" data-id="<?= $p['id'] ?>" data-price="<?= $p['harga'] ?>" data-name-real="<?= $p['nama'] ?>">
                                    <td width="60">
                                        <img src="<?= base_url(!empty($p['foto']) ? 'uploads/produk/'.$p['foto'] : 'assets/img/no-image.jpg') ?>" class="rounded" width="50" height="50">
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= $p['nama'] ?></div>
                                        <div class="text-success small">Stok: <?= $p['stok'] ?></div>
                                    </td>
                                    <td class="text-end fw-bold text-primary">
                                        Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary btn-add-cart" 
                                            data-id="<?= $p['id'] ?>" 
                                            data-nama="<?= $p['nama'] ?>" 
                                            data-harga="<?= $p['harga'] ?>">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN: CART -->
        <div class="col-md-5">
            <div class="card shadow-lg border-0 h-100">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-shopping-cart me-2"></i> Keranjang</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    
                    <!-- CART ITEMS -->
                    <div class="flex-grow-1 overflow-auto mb-3" style="max-height: 500px;">
                        <table class="table table-striped" id="cart-table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cart-body">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">Keranjang kosong</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- SUMMARY -->
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2 fs-5">
                            <span>Total</span>
                            <span class="fw-bold text-success" id="grand-total">Rp 0</span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bayar</label>
                            <input type="number" id="input-bayar" class="form-control form-control-lg" placeholder="Jumlah uang">
                        </div>
                        <div class="d-flex justify-content-between mb-3 text-muted">
                            <span>Kembali</span>
                            <span class="fw-bold" id="kembalian">Rp 0</span>
                        </div>
                        
                        <button class="btn btn-primary w-100 btn-lg fw-bold" id="btn-bayar" disabled>
                            <i class="fas fa-print me-2"></i> Proses Pembayaran
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<!-- JAVASCRIPT LOGIC -->
<script>
    let cart = [];

    // --- 1. BARCODE SCANNER SETUP ---
    function onScanSuccess(decodedText, decodedResult) {
        // Handle hasil scan
        addToCartByBarcode(decodedText);
    }

    function addToCartByBarcode(barcode) {
        // Bersihkan barcode dari whitespace jika ada
        barcode = barcode.trim();
        if (barcode === "") return;

        fetch(`<?= base_url('kasir/checkout/get-barcode') ?>/${barcode}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const p = data.data;
                    addToCart(p.id, p.nama, parseInt(p.harga));
                    // Bersihkan input manual
                    document.getElementById('manual-barcode').value = '';
                } else {
                    alert('Produk tidak ditemukan: ' + barcode);
                    document.getElementById('manual-barcode').value = '';
                    document.getElementById('manual-barcode').focus();
                }
            })
            .catch(err => {
                console.error(err);
                alert('Gagal mengambil data produk');
            });
    }

    // Input manual barcode (Enter key)
    document.getElementById('manual-barcode').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            addToCartByBarcode(this.value);
        }
    });

    // Auto focus barcode input on load
    window.addEventListener('load', () => {
        document.getElementById('manual-barcode').focus();
    });

    function onScanFailure(error) {
        // handle scan failure, usually better to ignore and keep scanning.
        // console.warn(`Code scan error = ${error}`);
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { 
            fps: 20, 
            qrbox: {width: 400, height: 200},
            aspectRatio: 1.0,
            disableFlip: false,
            experimentalFeatures: {
                useBarCodeDetectorIfSupported: true
            }
        },
        /* verbose= */ false);
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);

    // --- 2. CART LOGIC ---
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', function() {
            addToCart(this.dataset.id, this.dataset.nama, parseInt(this.dataset.harga));
        });
    });

    function addToCart(id, nama, harga) {
        let existing = cart.find(item => item.id == id);
        if (existing) {
            existing.qty++;
        } else {
            cart.push({ id, nama, harga, qty: 1 });
        }
        renderCart();
    }

    function renderCart() {
        const tbody = document.getElementById('cart-body');
        tbody.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-5">Keranjang kosong</td></tr>';
            document.getElementById('btn-bayar').disabled = true;
        } else {
            cart.forEach((item, index) => {
                let subtotal = item.harga * item.qty;
                total += subtotal;
                tbody.innerHTML += `
                    <tr>
                        <td>${item.nama}</td>
                        <td>
                            <div class="input-group input-group-sm" style="width: 80px;">
                                <button class="btn btn-outline-secondary" onclick="updateQty(${index}, -1)">-</button>
                                <input type="text" class="form-control text-center px-0" value="${item.qty}" readonly>
                                <button class="btn btn-outline-secondary" onclick="updateQty(${index}, 1)">+</button>
                            </div>
                        </td>
                        <td class="text-end">Rp ${subtotal.toLocaleString('id-ID')}</td>
                        <td><button class="btn btn-sm btn-link text-danger" onclick="removeFromCart(${index})"><i class="fas fa-trash"></i></button></td>
                    </tr>
                `;
            });
            document.getElementById('btn-bayar').disabled = false;
        }

        document.getElementById('grand-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
        hitungKembalian(); // Recalculate change if total changed
    }

    window.updateQty = function(index, change) {
        cart[index].qty += change;
        if (cart[index].qty <= 0) {
            cart.splice(index, 1);
        }
        renderCart();
    }

    window.removeFromCart = function(index) {
        cart.splice(index, 1);
        renderCart();
    }

    // --- 3. FILTER PRODUCT ---
    document.getElementById('search-product').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();
        let items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            let name = item.dataset.name;
            if(name.includes(keyword)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // --- 4. PAYMENT CALCULATION ---
    document.getElementById('input-bayar').addEventListener('input', hitungKembalian);

    function hitungKembalian() {
        let total = parseInt(document.getElementById('grand-total').innerText.replace(/\D/g, '')) || 0;
        let bayar = parseInt(document.getElementById('input-bayar').value) || 0;
        let kembalian = bayar - total;

        let el = document.getElementById('kembalian');
        if (kembalian >= 0) {
            el.innerText = 'Rp ' + kembalian.toLocaleString('id-ID');
            el.classList.remove('text-danger');
            el.classList.add('text-success');
        } else {
             el.innerText = '- Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
             el.classList.add('text-danger');
             el.classList.remove('text-success');
        }
    }

    // --- 5. FINALIZE TRANSACTION ---
    document.getElementById('btn-bayar').addEventListener('click', function() {
        if (cart.length === 0) {
            alert('Keranjang masih kosong!');
            return;
        }

        let total = parseInt(document.getElementById('grand-total').innerText.replace(/\D/g, '')) || 0;
        let bayar = parseInt(document.getElementById('input-bayar').value) || 0;

        if (bayar < total) {
            alert('Jumlah bayar kurang!');
            return;
        }

        if (!confirm('Lanjutkan proses pembayaran?')) return;

        // Kirim data ke server
        fetch('<?= base_url('kasir/checkout/proses') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(cart)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Transaksi Berhasil!');
                // Reset semuannya
                cart = [];
                renderCart();
                document.getElementById('input-bayar').value = '';
                document.getElementById('kembalian').innerText = 'Rp 0';
                document.getElementById('manual-barcode').focus();
                
                // Optional: Bisa redirect ke struk/history
                // window.location.href = '<?= base_url('kasir/transaksi') ?>';
            } else {
                alert('Gagal: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memproses transaksi');
        });
    });

</script>

<?= $this->endSection() ?>

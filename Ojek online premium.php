
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Assessment - Ojek Online</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background: #ffffff;
    margin: 0;
    padding: 20px;
    display: flex;
    gap: 30px;
    justify-content: center;
    align-items: flex-start;
    flex-wrap: wrap;
}

.container {
    background: #a5a5a5;
    border-radius: 20px;
    padding: 35px;
    width: 380px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

h2, h3 {
    text-align: center;
    color: #1f2937;
    margin-bottom: 25px;
}

p {
    font-family: "Times New Roman", Times, serif;
    font-weight: bold;
    font-style: italic;
}

p::after {
    content: "";
    display: block;
    height: 2px;
    background: #000000;
    margin-top: 15px;
}

label {
    display: block;
    margin-bottom: 8px;
    margin-top: 18px;
    font-weight: 600;
    color: #4b5563;
}

input, select {
    width: 100%;
    padding: 14px;
    border: 2px solid #000000;
    border-radius: 10px;
    background: #ffffff;
    color: #374151;
    font-size: 16px;
    box-sizing: border-box;
}

input:focus, select:focus {
    outline: none;
    border-color: #000000;
}

button {
    width: 100%;
    margin-top: 24px;
    padding: 15px;
    background: #000000;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #ffffff;
    color: #000000;
    border: 2px solid #000000;
}

.output-card {
    border-left: 5px solid #000000;
}

.output-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px dashed rgba(0,0,0,0.08);
}

.output-label {
    color: #4b5563;
}

.output-value {
    color: #374151;
    font-weight: 600;
}

.total-price {
    color: #059669;
    font-size: 32px;
    font-weight: bold;
}

hr {
    border: 0;
    border-top: 1px solid rgba(0,0,0,0.1);
}
    </style>
</head>
<body>

<?php 
class User {
    public $nama;
    public $noHP;

    public function __construct($nama, $noHP) {
        $this->nama = $nama;
        $this->setnoHP($noHP); 
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }
    
    public function getStatus() {
        return "User";
    }

    public function setnoHP($noHP) {
        if (strlen($noHP) < 10 || !is_numeric($noHP)) {
            throw new Exception("Nomor HP harus berupa angka dan minimal 10 Digit!");
        }
        $this->noHP = $noHP;
    }
}

class Pelanggan extends User {
    public $poin;

    public function __construct($nama, $noHP, $poin = 1) {
        parent::__construct($nama, $noHP);
        $this->poin = $poin;
    }

    public function getStatus() {
        return "Member";
    }

    public function tambahPoin($totalBayar) {
        $this->poin = floor($totalBayar / 10000);
        return $this->poin;
    }
}

class Layanan {
    public $layanan;
    public $tarif;

    public function __construct($layanan) {
        $this->layanan = $layanan;
        $this->DaftarLayanan($layanan);
    }

    public function DaftarLayanan($layanan) {
        if ($layanan == "GoRide Reguler") {
            $this->tarif = 2500;
        } else if ($layanan == "GoRide Prioritas") {
            $this->tarif = 3000;
        } else if ($layanan == "GoCar") {
            $this->tarif = 4500;
        } else if ($layanan == "GoCar XL") {
            $this->tarif = 6000;
        } else if ($layanan == "GoFood") {
            $this->tarif = 2000;
        } else {
            $this->tarif = 0;
        }
    }

    public function getTarif() {
        return $this->tarif;
    }

    public function getLayanan() {
        return $this->layanan;
    }
}

class Voucher {
    public $kodeVoucher;
    public $diskonPersen;

    public function __construct($kodeVoucher = "") {
        $this->kodeVoucher = strtoupper(trim($kodeVoucher));

        if ($this->kodeVoucher == "HEMAT10") {
            $this->diskonPersen = 10;
        } elseif ($this->kodeVoucher == "HEMAT20") {
            $this->diskonPersen = 20;
        } elseif ($this->kodeVoucher == "HEMAT30") {
            $this->diskonPersen = 30;
        } else {
            $this->diskonPersen = 0;
        }
    }

    public function hitungDiskon($subtotal) {
        return ($subtotal * $this->diskonPersen) / 100;
    }
}

class Pembayaran {
    public function getMetode() { 
        return "Pembayaran"; 
    }
    public function getBiayaAdmin() {
         return 0; 
    }
}

class Ewallet extends Pembayaran {
    public function getMetode() { 
        return "Ewallet"; 
    }
    public function getBiayaAdmin() { 
        return 1000; 
    }
}

class TransferBank extends Pembayaran {
    public function getMetode() { 
        return "Transfer Bank"; 
    }
    public function getBiayaAdmin() { 
        return 2500; 
    }
}

class Cash extends Pembayaran {
    public function getMetode() { 
        return "Cash"; 
    }
    public function getBiayaAdmin() { 
        return 0; 
    }
}

class Transaksi {
    public $pelanggan;
    public $layanan;
    public $pembayaran;
    public $voucher;
    public $jarakTempuh;

    private static $totalTransaksi = 0;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function HitungSubtotal(){
        return $this->jarakTempuh * $this->layanan->getTarif();
    }
    public function HitungDiskon(){
        return $this->voucher->hitungDiskon($this->HitungSubtotal());
    }
    public function HitungBiayaAdmin(){
        return $this->pembayaran->getBiayaAdmin();
    }
    public function HitungTotal(){
        return $this->HitungSubtotal() - $this->HitungDiskon() + $this->HitungBiayaAdmin();
    }
    
    public static function getTotalTransaksi() {
        return self::$totalTransaksi;
    }
}
?>

<div class="container">
    <h2>FastJek</h2>
    <p>"Mengantar Lebih Cepat, Melayani Lebih Baik."</p>
    <form method="POST">
        <label for="nama">Nama Pengguna</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama" required>
        
        <label for="nomor">No Handphone</label>
        <input type="number" id="nomor" name="nomor" placeholder="08xx-xxxx-xxxx" required>
        
        <label for="km">Jarak Tempuh (KM)</label>
        <input type="number" id="km" step="1" name="km" placeholder="Harus Lebih Dari 0">
        
        <label for="option">Jenis Layanan</label>
        <select id="option" name="option">
            <option value="GoRide Reguler">GoRide Reguler</option>
            <option value="GoRide Prioritas">GoRide Prioritas</option>
            <option value="GoCar">GoCar</option>
            <option value="GoCar XL">GoCar XL</option>
            <option value="GoFood">GoFood</option>
        </select>

        <label for="pembayaran">Metode Pembayaran</label>
        <select id="pembayaran" name="pembayaran">
            <option value="Cash">Cash</option>
            <option value="Ewallet">E-Wallet</option>
            <option value="TransferBank">Transfer Bank</option>
        </select>

        <label for="voucher">Kode Voucher</label>
        <input type="text" id="voucher" name="voucher">

        <button type="submit" name="submit">Hitung Biaya Total</button>
    </form>
</div>

<?php 
if (isset($_POST['submit'])) {
    $inputNama = trim($_POST['nama']);
    $inputNomor = trim($_POST['nomor']);
    $inputKm = intval($_POST['km']);
    $inputLayanan = $_POST['option'];
    $inputMetode = $_POST['pembayaran'];
    $inputVoucher = $_POST['voucher'];

    $errors = [];

    if (empty($inputNama)) {
        $errors[] = "Nama tidak boleh kosong.";
    }
    if (strlen($inputNomor) < 10 || !is_numeric($inputNomor)) {
        $errors[] = "Nomor HP harus berupa angka dan minimal 10 digit.";
    }
    if ($inputKm <= 0) {
        $errors[] = "Jarak harus lebih dari 0 KM.";
    }

    if (!empty($errors)) {
        echo '<div class="container error-box">';
        echo '<h3>Terjadi Kesalahan:</h3><ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul></div>';
    } else {
        try {
            $pelanggan = new Pelanggan($inputNama, $inputNomor);
            $layanan = new Layanan($inputLayanan);
            $voucher = new Voucher($inputVoucher);

            $pembayaran = match ($inputMetode) {
                "Ewallet" => new Ewallet(),
                "TransferBank" => new TransferBank(),
                default => new Cash() 
            };

            $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $voucher, $inputKm);
            ?>

            <div class="container output-card">
                <h3>Detail Transaksi</h3>
                
                <div class="output-row">
                    <span class="output-label">Nama Pelanggan</span>
                    <span class="output-value"><?php echo htmlspecialchars($pelanggan->getNama()); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Status</span>
                    <span class="output-value"><?php echo $pelanggan->getStatus(); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">No. HP</span>
                    <span class="output-value"><?php echo htmlspecialchars($pelanggan->noHP); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Layanan</span>
                    <span class="output-value"><?php echo htmlspecialchars($layanan->getLayanan()); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Tarif per KM</span>
                    <span class="output-value">Rp <?php echo number_format($layanan->getTarif(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Jarak Tempuh</span>
                    <span class="output-value"><?php echo $transaksi->jarakTempuh; ?> KM</span>
                </div>
                <div class="output-row">
                    <span class="output-label">Metode Bayar</span>
                    <span class="output-value"><?php echo $pembayaran->getMetode(); ?></span>
                </div>

                <hr style="border: 0; border-top: 1px solid rgba(0,0,0,0.1); margin: 15px 0;">

                <div class="output-row">
                    <span class="output-label">Subtotal Jarak</span>
                    <span class="output-value">Rp <?php echo number_format($transaksi->HitungSubtotal(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Diskon (Voucher)</span>
                    <span class="output-value" style="color: #ef4444;">- Rp <?php echo number_format($transaksi->HitungDiskon(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Biaya Admin</span>
                    <span class="output-value">Rp <?php echo number_format($transaksi->HitungBiayaAdmin(), 0, ',', '.'); ?></span>
                </div>

                <div class="output-row" style="margin-top: 10px; padding-top: 10px; border-top: 2px solid rgba(0,0,0,0.05);">
                    <span class="output-label" style="font-weight: bold;">Total Bayar</span>
                    <span class="total-price">Rp <?php echo number_format($transaksi->HitungTotal(), 0, ',', '.'); ?></span>
                </div>
                <div class="output-row">
                    <span class="output-label">Biaya Admin</span>
                    <span class="output-value">Ke : <?php echo Transaksi::getTotalTransaksi(); ?></span>
                </div>
            </div>

            <?php 
        } catch (Exception $e) {
            echo '<div class="container error-box"><h3>Error:</h3>' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
} 
?>

</body>
</html>
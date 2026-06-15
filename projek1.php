<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ojol Mantap </title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background-color: #f0f2f5; 
            display: flex; 
            justify-content: center; 
            padding: 20px; 
        }
        .form-container { 
            background: #ffffff; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 8px 16px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
        }
        h1 { color: #2c3e50; text-align: center; margin-bottom: 25px; }
        .input-group { margin-bottom: 15px; }
        p { margin: 5px 0; font-weight: 600; color: #34495e; font-size: 14px; }
        input, select { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ced4da; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-size: 14px;
        }
        button { 
            width: 100%; 
            padding: 12px; 
            background-color: #27ae60; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            transition: background 0.3s;
            margin-top: 10px;
        }
        button:hover { background-color: #219150; }
        .output-box { 
            margin-top: 20px; 
            padding: 20px; 
            background: #eafaf1; 
            border-left: 5px solid #27ae60; 
            border-radius: 6px; 
        }
    </style>

    <script>
        function validateForm() {
            const nama = document.forms["ojolForm"]["nama"].value;
            const noHp = document.forms["ojolForm"]["noHp"].value;
            const jarak = document.forms["ojolForm"]["jarakTempuh"].value;

            if (nama.trim() === "") {
                alert("Nama pelanggan harus diisi!");
                return false;
            }
            if (noHp.length < 10) {
                alert("Nomor HP harus minimal 10 digit!");
                return false;
            }
            if (jarak <= 0 || jarak === "") {
                alert("Jarak tempuh harus diisi dan lebih dari 0!");
                return false;
            } return true;
        }
    </script>
</head>
<body>

<div class="form-container">
    <h1>Ojol Mantap</h1>
    <form name="ojolForm" method="POST" action="" onsubmit="return validateForm()">
        <div class="input-group">
            <p>Nama Pelanggan</p>
            <input type="text" name="nama">
        </div>

        <div class="input-group">
            <p>No Hp</p>
            <input type="text" name="noHp" oninput="this.value = this.value.replace(/[^0-9]/g, '');">
        </div>

        <div class="input-group">
            <p>Jarak Tempuh (KM)</p>
            <input type="number" name="jarakTempuh">
        </div>

        <div class="input-group">
            <p>Jenis Layanan</p>
            <select name="layanan">
                <option value="GoRide Reguler">GoRide Reguler</option>
                <option value="GoRide Prioritas">GoRide Prioritas</option>
                <option value="GoCar">GoCar</option>
                <option value="GoCar XL">GoCar XL</option>
                <option value="GoFood">GoFood</option>
            </select>
        </div>

        <div class ="input-group">
             <p>Jenis payment</p>
             <select name="metodePembayaran">
                <option value="ewalet">ewalet</option>
                <option value="transfer bank">transfer bank</option>
                <option value="cash">cash</option>
            </select>
        </div>

        <div class="input-group">
            <p>Kode Voucher (Opsional)</p>
            <input type="text" name="kodeVoucher" >
        </div>

        <button type="submit" name="submit">Pesan Sekarang</button>
    </form>
</div>

</body>
</html>
<?php

class User {
    public $nama;
    public $noHp;

    public function __construct($nama, $noHp) {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getStatus() {
        return "Member";
    }

    public function setnoHp($noHp) {
        $this->noHp = $noHp;
    }

    public function getnoHp() {
        return $this->noHp;
    }
}

class Pelanggan extends User {
    public $poin;

    public function __construct($nama, $noHp, $poin = 0) { 
        parent::__construct($nama, $noHp);
        $this->poin = $poin;
    }

    public function getStatus() {
        return parent::getStatus();
    }

    public function tambahPoint() {
        $this->poin += 10;
    }
}

class Layanan {
    public $jenisLayanan;

    public function __construct($jenisLayanan) {
        $this->jenisLayanan = $jenisLayanan;
    }

    public function getLayanan() {
        return $this->jenisLayanan;
    }

    public function getTarif() {
        switch ($this->jenisLayanan) {
            case "GoRide Reguler": return 2500;
            case "GoRide Prioritas": return 3000;
            case "GoCar": return 4500;
            case "GoCar XL": return 6000;
            case "GoFood": return 2000;
            default: return 0;
        }
    }
}

class Voucher {
    public $kodeVoucher;
    public $diskonPersen = 0;

    public function __construct($kodeVoucher) {
       $this->kodeVoucher = $kodeVoucher;
        $this->hitungDiskon();
    }

    public function hitungDiskon() {
        if ($this->kodeVoucher == "HEMAT10"){
            $this->diskonPersen = 0.1;
        } else if ($this->kodeVoucher == "HEMAT20"){
            $this->diskonPersen = 0.2;
        } else if ($this->kodeVoucher == "HEMAT30"){
            $this->diskonPersen = 0.3;
        } else {
            $this->diskonPersen = 0;
        }
    }
}

class Pembayaran {
    public $metode;

    public function __construct($metode) {
        $this->metode = $metode;
    }

    public function getMetode() {
        return $this->metode;
    }
}

class Transaksi {
    public $pelanggan;
    public $layanan;
    public $pembayaran;
    public $voucher; 
    public $jarakTempuh;

    public function __construct($pelanggan, $layanan, $pembayaran, $voucher, $jarakTempuh) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;
    }

    public function hitungSubTotal() {
         return $this->layanan->getTarif() * $this->jarakTempuh;
    }

    public function hitungDiskonMember() {
        if ($this->hitungSubTotal() > 50000) {
            return 0.05 * $this->hitungSubTotal();
        } else {
            return 0;
        }
    }
  
    public function hitungDiskonVoucher() {
        return $this->voucher->diskonPersen * $this->hitungSubTotal();
    }

    public function hitungBiayaAdmin() {
        return 2500;
    }
   
    public function hitungTotal() {
        return $this->hitungSubTotal() - $this->hitungDiskonMember() - $this->hitungDiskonVoucher() + $this->hitungBiayaAdmin();
    }
}

if (isset($_POST['submit'])) {
    $namaInput = $_POST['nama'];
    $noHpInput = $_POST['noHp'];
    $jarakInput = $_POST['jarakTempuh'];
    $layananInput = $_POST['layanan'];
    $metodeInput = $_POST['metodePembayaran'] ?? ''; 
    $voucherInput = $_POST['kodeVoucher'] ?? ""; 

    $pelanggan = new Pelanggan($namaInput, $noHpInput);
    $layanan = new Layanan($layananInput);
    $pembayaran = new Pembayaran($metodeInput); 
    $voucher = new Voucher($voucherInput); 
    
    $transaksi = new Transaksi($pelanggan, $layanan, $pembayaran, $voucher, $jarakInput);
    
    echo "<div class='output-box'>
        <b>Hasil Transaksi</b> <br> 
        Nama : {$pelanggan->getNama()}<br>
        No Hp: {$pelanggan->getnoHp()}<br>
        Status : {$pelanggan->getStatus()}<br>
        Metode payment : {$pembayaran->getMetode()}
        <hr>
        Layanan: {$layanan->getLayanan()}<br>
        Tarif per KM: Rp. {$layanan->getTarif()}<br>
        Jarak Tempuh: {$transaksi->jarakTempuh} KM<br>
        <hr>
        Sub Total: Rp. " . number_format($transaksi->hitungSubTotal(), 0, ',', '.') . "<br>
        Diskon Member: Rp. " . number_format($transaksi->hitungDiskonMember(), 0, ',', '.') . "<br>
        Diskon Voucher ({$voucher->kodeVoucher}): Rp. " . number_format($transaksi->hitungDiskonVoucher(), 0, ',', '.') . "<br>
        Biaya Admin: Rp. " . number_format($transaksi->hitungBiayaAdmin(), 0, ',', '.') . "<br><hr>
        <h3>Total Pembayaran: Rp. " . number_format($transaksi->hitungTotal(), 0, ',', '.') . "</h3>
    </div>";
}
?>
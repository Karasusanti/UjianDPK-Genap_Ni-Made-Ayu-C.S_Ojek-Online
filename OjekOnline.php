<?php
session_start();

if (!isset($_SESSION['riwayat_transaksi'])) {
    $_SESSION['riwayat_transaksi'] = [];
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ojek Online</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: white;
            margin: 0;
            background: #f0f2f5;
        }

        .container {
            width: 100%;
            max-width: 450px;
            margin: 0 auto; 
            background: #ffffff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input, select, .container {
            box-sizing: border-box;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .col {
            width: 100%;
        }

        input, select {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            display: block;
        }

        input::placeholder {
            color: #aaa;
        }

        select {
            appearance: none;
        }

        input:focus, select:focus {
            border-color: #af4c7f;
            outline: none;
            box-shadow: 0 0 5px rgba(191, 103, 163, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #ff3e8b, #e31377);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #4cccff, #1baedf);
            transform: scale(1.02);
        }

                
        .struk {
            margin-top: 25px;
            background: #fff; 
            padding: 20px;
            border: 2px dashed #333; 
            font-family: 'Courier New', Courier, monospace;
            color: #000;
            line-height: 1.5;
        }

        .struk h3 {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .line {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin: 4px 0;
        }

        .total {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 10px 0;
            margin: 15px 0;
            font-weight: bold;
            font-size: 16px;
        }

        .footer-struk {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }

        .main-wrapper {
            display: flex;
            justify-content: center;
            max-width: 1100px;
            margin: auto;
            align-items: flex-start;
            padding: 30px;
            gap: 30px;
        }

        .left-panel {
            width: 60%;
        }

        .right-panel {
            width: 40%;
            background: #f5f5f5;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            border-radius: 15px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .clearform {
            margin-top: 10px;
            text-align: center;
        }

        .struk {
            background: white;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 10px;
        }

                
    </style>
    

</head>
<body>
    <div class="main-wrapper">
        
    <div class="left-panel">

    <div class="container">
    <h2>Pesan Ojek Online</h2>
    <form method="POST">
        Nama:
        <input type="text" name="nama" required minlength="1">

        No HP:
        <input type="text" name="noHp" required minlength="10">

        Jarak (km):
        <input type="number" name="jarak" required min="1">

        Layanan:
        <select name="layanan">
            <option>Goride Reguler</option>
            <option>Goride Prioritas</option>
            <option>Gocar</option>
            <option>Gocar XL</option>
            <option>Gofood</option>
        </select>

        Pembayaran:
        <select name="pembayaran">
            <option>Ewallet</option>
            <option>Transfer Bank</option>
            <option>Cash</option>
        </select>

        Voucher:
        <select name="voucher">
            <option value="">Tidak ada voucher</option>
            <option value="HEMAT10">HEMAT10</option>
            <option value="HEMAT20">HEMAT20</option>
            <option value="HEMAT30">HEMAT30</option>
        </select>

        <button type="submit" name="submit">PESAN</button>
    </form>
    </div>
    </div>

    <div class="right-panel">
        <?php
            if (isset($_SESSION['riwayat_transaksi'])) {
                foreach ($_SESSION['riwayat_transaksi'] as $item) {
                    echo "<div class='struk'>";
                    echo "<h3>Struk Pembayaran</h3>";
                    echo "<div class='line'><span>Nama:</span> <span>" . $item['nama'] . "</span></div>";
                    echo "<div class='line'><span>Layanan:</span> <span>" . $item['layanan'] . "</span></div>";
                    echo "<div class='line'><span>Jarak:</span> <span>" . $item['jarak'] . " km</span></div>";
                    echo "<div class='line'><span>Subtotal:</span> <span>Rp " . number_format($item['subtotal'], 0, ',', '.') . "</span></div>";
                    echo "<div class='line'><span>Diskon Mbr:</span> <span>-Rp " . number_format($item['diskonMember'], 0, ',', '.') . "</span></div>";
                    echo "<div class='line'><span>Diskon Vch:</span> <span>-Rp " . number_format($item['diskonVoucherRp'], 0, ',', '.') . "</span></div>";
                    echo "<div class='line'><span>Admin:</span> <span>Rp " . number_format($item['admin'], 0, ',', '.') . "</span></div>";
                    
                    echo "<div class='total'>";
                    echo "<div class='line'><span>TOTAL:</span> <span>Rp " . number_format($item['total'], 0, ',', '.') . "</span></div>";
                    echo "</div>";
                    
                    echo "<div>Poin didapat: +" . $item['poin'] . "</div>";
                    echo "<div class='footer-struk'>TERIMA KASIH</div>";
                    echo "</div>";
            }
            }
        ?>
    </div>   

    <?php
    class User {
        public $nama;
        public $noHp;

        public function __construct($nama, $noHp){
            if(empty($nama)){
                exit("Nama tidak boleh kosong");
            } else {
                $this->nama = $nama;
            }

            if(strlen($noHp) < 10){
                exit("Nomor HP harus lebih dari 10 digit");
            } else {
                $this->noHp = $noHp;
            }
        }

        public function getNama(){
            return $this->nama;
        }

        public function getStatus(){
            return "member";
        }
    }

    class Pelanggan extends User {
        public $poin = 0;

        public function getStatus(){
            return "member";
        }

        public function tambahPoin($total){
            $this->poin += floor($total / 10000);
        }
    }

    class Layanan {
        private $jenisLayanan;
        public $tarif;

        public function __construct($jenis){
            $this->setJenisLayanan($jenis);
        }

        public function setJenisLayanan($jenis){
            $this->jenisLayanan = $jenis;

            if($jenis == "Goride Reguler"){
                $this->tarif = 2500;
            } else if($jenis == "Goride Prioritas"){
                $this->tarif = 3000;
            } else if($jenis == "Gocar"){
                $this->tarif = 4500;
            } else if($jenis == "Gocar XL"){
                $this->tarif = 6000;
            } else if($jenis == "Gofood"){
                $this->tarif = 2000;
            } else {
                $this->tarif = 0;
            }
        }

        public function getJenisLayanan(){
            return $this->jenisLayanan;
        }

        public function getTarif(){
            return $this->tarif;
        }
    }

    class Voucher {
        public $kodeVoucher;
        public $diskonPersen = 0;

        public function hitungDiskon(){
        if($this->kodeVoucher == "HEMAT10"){
            $this->diskonPersen = 10;
        } else if($this->kodeVoucher == "HEMAT20"){
            $this->diskonPersen = 20;
        } else if($this->kodeVoucher == "HEMAT30"){
            $this->diskonPersen = 30;
        } else {
            $this->diskonPersen = 0;
        }
        }
    }

    abstract class MetodePembayaran {
        public abstract function getMetode();
    }

    class Ewallet extends MetodePembayaran {
        public function getMetode(){
            return "Ewallet";
        }
    }

    class TransferBank extends MetodePembayaran {
        public function getMetode(){
            return "Transfer Bank";
        }
    }

    class Cash extends MetodePembayaran {
        public function getMetode(){
            return "Cash";
        }
    }

    class Transaksi {
        public $pelanggan;
        public $layanan;
        public $pembayaran;
        public $voucher;
        public $jarakTempuh;
        private static $totalTransaksi = 0;

        public function hitungSubTotal(){
            return $this->jarakTempuh * $this->layanan->getTarif();
        }

        public function diskonMember(){
            if($this->hitungSubTotal() > 50000){
                return $this->hitungSubTotal() * 0.05;
            }
            return 0;
        }

        public function hitungDiskonVoucher(){
            return $this->hitungSubTotal() * ($this->voucher->diskonPersen / 100);
        }

        public function hitungBiayaAdmin(){
        $metode = $this->pembayaran->getMetode();

        if($metode == "Ewallet"){
            return 1000;
        } else if($metode == "Transfer Bank"){
            return 2500;
        } else {
            return 0;
        }
        }

        public function hitungTotal(){
            $total = $this->hitungSubTotal()
                    - $this->diskonMember()
                    - $this->hitungDiskonVoucher()
                    + $this->hitungBiayaAdmin();

            self::$totalTransaksi++;
            $this->pelanggan->tambahPoin($total);
            return $total;
        }

        public static function getTotalTransaksi(){
            return self::$totalTransaksi;
        }
    }

    if(isset($_POST['submit'])){

        $pelanggan = new Pelanggan($_POST['nama'], $_POST['noHp']);
        $layanan = new Layanan($_POST['layanan']);

        if($_POST['pembayaran'] == "Ewallet"){
            $pembayaran = new Ewallet();
        } else if($_POST['pembayaran'] == "Transfer Bank"){
            $pembayaran = new TransferBank();
        } else {
            $pembayaran = new Cash();
        }

        $voucher = new Voucher();
        $voucher->kodeVoucher = $_POST['voucher'];
        $voucher->hitungDiskon();

        $transaksi = new Transaksi();
        $transaksi->pelanggan = $pelanggan;
        $transaksi->layanan = $layanan;
        $transaksi->pembayaran = $pembayaran;
        $transaksi->voucher = $voucher;
        $transaksi->jarakTempuh = $_POST['jarak'];

        $subtotal = $transaksi->hitungSubTotal();
        $diskonMember = $transaksi->diskonMember();
        $diskonVoucher = $transaksi->hitungDiskonVoucher();
        $total = $transaksi->hitungTotal();

        $data = [
        "nama" => $pelanggan->getNama(),
        "noHp" => $pelanggan->noHp,
        "jarak" => $_POST['jarak'],
        "layanan" => $layanan->getJenisLayanan(),
        "voucher" => $voucher->kodeVoucher,
        "diskonVoucher" => $voucher->diskonPersen,
        "subtotal" => $subtotal,
        "diskonMember" => $diskonMember,
        "diskonVoucherRp" => $diskonVoucher,
        "admin" => $transaksi->hitungBiayaAdmin(),
        "total" => $total,
        "poin" => $pelanggan->poin
        ];

        
            
        $_SESSION['riwayat_transaksi'][] = $data;
        }
        
        if(isset($_POST['clear'])){
            unset($_SESSION['riwayat_transaksi']);
        }
    ?>

<form method="post" name="clearForm">
    <button name="clear">Hapus Riwayat</button>
</form>

</div>


</body>
</html>
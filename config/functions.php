<?php

function getData($sql){
    global $koneksi;

    $result = mysqli_query($koneksi, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
}
return $rows;
}

function userLogin() {
    global $koneksi;

    if (!isset($_SESSION["ssLoginPOS"])) {
        return null;
    }

    $userActive = $_SESSION["ssLoginPOS"]["username"];
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$userActive'");

    if (mysqli_num_rows($result) === 0) {
        return null;
    }

    return mysqli_fetch_assoc($result);
}



function userMenu(){
    $uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri_segments = explode('/', $uri_path);
    $menu = $uri_segments[2];
    return $menu;
}

function menuHome(){
    if (userMenu() == 'dashboard.php'){
        return 'active';
    }else{
        return null;
    }
}

function menuSetting(){
    {
       if (userMenu() == 'user'){
        $result = 'menu-is-opening menu-open';
    } else {
        $result = null;
    }
    return $result;
}
}

function menuMaster() {
    if (userMenu() == 'supplier' || userMenu() == 'pelanggan' || userMenu() == 'barang') {
        $result = 'menu-is-opening menu-open';
    } else {
        $result = null;
    }
    return $result;
}


function menuUser(){
    if (userMenu() == 'user'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}
function menuSupplier(){
    if (userMenu() == 'supplier'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}

function menuPelanggan(){
    if (userMenu() == 'pelanggan'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}

function menuBarang(){
    if (userMenu() == 'barang'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}
function menuBeli(){
    if (userMenu() == 'pembelian'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}
function menuJual(){
    if (userMenu() == 'penjualan'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}
function laporanBeli(){
    if (userMenu() == 'laporan-pembelian'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}
function laporanJual(){
    if (userMenu() == 'laporan-penjualan'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}
function LaporanStock(){
    if (userMenu() == 'stock'){
        $result = 'active';
    }else{
        $result = null;
    }
    return $result;
}

function in_date($tgl){
    $tg = substr($tgl, 8, 2);
    $bl = substr($tgl, 5, 2);
    $thn = substr($tgl, 0, 4);

    return $tg . '-' . $bl . '-' . $thn;
}

function omzet(){
    global $koneksi;
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT SUM(total) AS omzet 
        FROM tbl_jual_head 
        WHERE tgl_jual >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    "));
    return number_format($data['omzet'], 0, ',', '.');
}

function getTrendPenjualan() {
    global $koneksi;
    return getData("
        SELECT DATE(tgl_jual) AS tanggal, SUM(total) AS total_harian
        FROM tbl_jual_head
        GROUP BY DATE(tgl_jual)
        ORDER BY tanggal ASC
        LIMIT 7
    ");
}

function getBarangTerlaris() {
    global $koneksi;

    $sql = "
        SELECT 
            jd.id_barang,
            b.nama_barang AS nama_brg,
            b.satuan_dasar,

            /* total terjual dalam satuan dasar */
            SUM(jd.qty * s.jumlah_isi) AS total_dasar

        FROM tbl_jual_detail jd

        JOIN tbl_barang b 
            ON jd.id_barang = b.id_barang

        /* jumlah_isi satuan yang digunakan saat transaksi */
        JOIN tbl_satuan s
            ON jd.id_satuan = s.id_satuan

        GROUP BY 
            jd.id_barang,
            b.nama_barang,
            b.satuan_dasar

        ORDER BY total_dasar DESC
        LIMIT 5
    ";

    return getData($sql);
}
?>
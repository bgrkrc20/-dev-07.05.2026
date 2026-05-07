<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Ödev Uygulamaları - Buğra Karaca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f4f7f6; }
        .card { border-radius: 15px; border: none; }
        .card-header { border-radius: 15px 15px 0 0 !important; }
    </style>
</head>
<body>

<div class="container py-5">
    <h2 class="text-center mb-5">PHP Form ve Fonksiyon Uygulamaları</h2>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Uygulama 1: Not Hesaplama Sistemi</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Vize (%40) ve Final (%60) notuna göre başarı durumu.</p>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Vize Notu</label>
                            <input type="number" name="vize" class="form-control" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Final Notu</label>
                            <input type="number" name="final" class="form-control" min="0" max="100" required>
                        </div>
                        <button type="submit" name="btn_not" class="btn btn-primary w-100">Notu Hesapla</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow h-100">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Uygulama 2: VKİ (Vücut Kitle İndeksi)</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Boy ve kilo verilerine göre sağlık endeksi hesaplama.</p>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Boy (Örn: 1.75)</label>
                            <input type="number" step="0.01" name="boy" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kilo (Örn: 80)</label>
                            <input type="number" name="kilo" class="form-control" required>
                        </div>
                        <button type="submit" name="btn_vki" class="btn btn-dark w-100">Endeksi Hesapla</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// --- FONKSİYONLAR ---

/**
 * Uygulama 1: Not Hesaplama Fonksiyonu
 * Refactoring: Tek bir dizi üzerinden tüm sonuçları döner.
 */
function Bgrk_NotHesapla($vize, $final) {
    $ortalama = ($vize * 0.4) + ($final * 0.6);
    // Finalden 50 altı alan direkt kalır (Baraj kuralı )
    $durum = ($ortalama >= 50 && $final >= 50) ? "Geçti" : "Kaldı";
    
    return [
        'sonuc' => "Ortalama: " . $ortalama . " (" . $durum . ")",
        'ikon' => ($durum == "Geçti") ? 'success' : 'error'
    ];
}

/**
 * Uygulama 2: VKİ Hesaplama Fonksiyonu
 */
function Bgrk_VkiHesapla($boy, $kilo) {
    $indeks = $kilo / ($boy * $boy);
    $indeks = round($indeks, 1);

    if ($indeks < 18.5) { $d = "Zayıf"; $i = "info"; }
    elseif ($indeks < 25) { $d = "Normal"; $i = "success"; }
    elseif ($indeks < 30) { $d = "Fazla Kilolu"; $i = "warning"; }
    else { $d = "Obez"; $i = "error"; }

    return [
        'sonuc' => "İndeks: " . $indeks . " - Durum: " . $d,
        'ikon' => $i
    ];
}

// --- FORM İŞLEMLERİ ---

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Uygulama 1 Tetiklendi mi?
    if (isset($_POST['btn_not'])) {
        $res = Bgrk_NotHesapla($_POST['vize'], $_POST['final']);
        $title = "Not Sonucu";
    } 
    // Uygulama 2 Tetiklendi mi?
    elseif (isset($_POST['btn_vki'])) {
        $res = Bgrk_VkiHesapla($_POST['boy'], $_POST['kilo']);
        $title = "Sağlık Analizi";
    }

    // Ortak SweetAlert Çıktısı
    if (isset($res)) {
        echo "<script>
            Swal.fire({
                title: '{$title}',
                text: '{$res['sonuc']}',
                icon: '{$res['ikon']}',
                confirmButtonColor: '#3085d6'
            });
        </script>";
    }
}
?>

</body>
</html>
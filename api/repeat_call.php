<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

if (!is_logged_in()) {
    echo json_encode(["ok"=>false,"error"=>"unauthorized"]);
    exit;
}

// ambil last called dari tabel calls
$stmt = $pdo->query("SELECT MAX(called_number) as lastCalled FROM calls");
$row = $stmt->fetch();
$lastCalled = $row['lastCalled'] ?? 0;

if ($lastCalled <= 0) {
    echo json_encode(["ok"=>false,"error"=>"no_call"]);
    exit;
}

// --- fungsi konversi angka ke file sama seperti di call_next.php ---
function numberToFiles($n) {
    $units = [1=>"satu","dua","tiga","empat","lima","enam","tujuh","delapan","sembilan",
              10=>"sepuluh",11=>"sebelas",12=>"duabelas",13=>"tigabelas",14=>"empatbelas",
              15=>"limabelas",16=>"enambelas",17=>"tujuhbelas",18=>"delapanbelas",19=>"sembilanbelas"];
    $tens = [20=>"duapuluh",30=>"tigapuluh",40=>"empatpuluh",50=>"limapuluh",
             60=>"enampuluh",70=>"tujuhpuluh",80=>"delapanpuluh",90=>"sembilanpuluh"];
    $hundreds = [100=>"seratus",200=>"duaratus",300=>"tigaratus",400=>"empatratus",500=>"limaratus"];

    if (isset($units[$n])) return [$units[$n].".mp3"];
    if (isset($tens[$n])) return [$tens[$n].".mp3"];
    if (isset($hundreds[$n])) return [$hundreds[$n].".mp3"];

    if ($n < 100) {
        $t = floor($n/10)*10;
        $u = $n%10;
        return [$tens[$t].".mp3", $units[$u].".mp3"];
    }
    if ($n < 200) return array_merge(["seratus.mp3"], numberToFiles($n-100));
    if ($n < 300) return array_merge(["duaratus.mp3"], numberToFiles($n-200));
    if ($n < 400) return array_merge(["tigaratus.mp3"], numberToFiles($n-300));
    if ($n < 500) return array_merge(["empatratus.mp3"], numberToFiles($n-400));
    if ($n == 500) return ["limaratus.mp3"];
    return [];
}

$files = array_merge(["antrian-nomor.mp3"], numberToFiles($lastCalled));

echo json_encode([
    "ok"=>true,
    "number"=>$lastCalled,
    "files"=>$files
]);

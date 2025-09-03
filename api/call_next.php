<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// require login
if (!is_logged_in()) {
    echo json_encode(["ok" => false, "error" => "unauthorized"]);
    exit;
}

// get last taken number for today
$stmt = $pdo->prepare("SELECT MAX(number) as lastTaken FROM tickets WHERE `date` = CURDATE()");
$stmt->execute();
$row = $stmt->fetch();
$lastTaken = (int)($row['lastTaken'] ?? 0);

// get last called number for today
$stmt = $pdo->prepare("SELECT MAX(called_number) as lastCalled FROM calls WHERE DATE(called_at) = CURDATE()");
$stmt->execute();
$row = $stmt->fetch();
$lastCalled = (int)($row['lastCalled'] ?? 0);

// case: no tickets taken yet
if ($lastTaken <= 0) {
    echo json_encode(["ok" => false, "error" => "no_ticket"]);
    exit;
}

// case: already called all taken tickets
if ($lastCalled >= $lastTaken) {
    echo json_encode(["ok" => false, "error" => "all_called"]);
    exit;
}

$next = $lastCalled + 1;

// log call
$ins = $pdo->prepare("INSERT INTO calls (called_number, called_at) VALUES (:n, NOW())");
$ins->execute([":n" => $next]);

// helper: convert number to file list
function numberToFiles($n) {
    $units = [
        1=>'satu',2=>'dua',3=>'tiga',4=>'empat',5=>'lima',6=>'enam',7=>'tujuh',8=>'delapan',9=>'sembilan',
        10=>'sepuluh',11=>'sebelas',12=>'duabelas',13=>'tigabelas',14=>'empatbelas',15=>'limabelas',
        16=>'enambelas',17=>'tujuhbelas',18=>'delapanbelas',19=>'sembilanbelas'
    ];
    $tens = [
        20=>'duapuluh',30=>'tigapuluh',40=>'empatpuluh',50=>'limapuluh',
        60=>'enampuluh',70=>'tujuhpuluh',80=>'delapanpuluh',90=>'sembilanpuluh'
    ];
    $hundreds = [
        100=>'seratus',200=>'duaratus',300=>'tigaratus',400=>'empatratus',500=>'limaratus'
    ];

    if (isset($units[$n])) return [$units[$n].".mp3"];
    if (isset($tens[$n])) return [$tens[$n].".mp3"];
    if (isset($hundreds[$n])) return [$hundreds[$n].".mp3"];

    if ($n < 100) {
        $t = intval(floor($n/10) * 10);
        $u = $n % 10;
        $files = [];
        if (isset($tens[$t])) $files[] = $tens[$t].".mp3";
        if ($u > 0 && isset($units[$u])) $files[] = $units[$u].".mp3";
        return $files;
    }

    if ($n < 200) return array_merge(["seratus.mp3"], numberToFiles($n-100));
    if ($n < 300) return array_merge(["duaratus.mp3"], numberToFiles($n-200));
    if ($n < 400) return array_merge(["tigaratus.mp3"], numberToFiles($n-300));
    if ($n < 500) return array_merge(["empatratus.mp3"], numberToFiles($n-400));
    if ($n === 500) return ["limaratus.mp3"];

    return [strval($n).".mp3"];
}

$files = array_merge(["antrian-nomor.mp3"], numberToFiles($next));

echo json_encode([
    "ok" => true,
    "number" => $next,
    "files" => $files
]);

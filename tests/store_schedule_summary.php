<?php
require __DIR__.'/../model/StoreLocationRules.php';
function verify($condition,$name){if(!$condition)throw new RuntimeException($name);echo "PASS $name\n";}
function store($days){return ['jadwal_json'=>json_encode($days)];}
$open=['status'=>'open','open'=>'10:00','close'=>'21:00'];
$closed=['status'=>'closed'];
$week=array_fill(1,7,$open);$week[6]=$week[7]=$closed;
verify(StoreLocationRules::weeklySummary(store($week))===[['days'=>'Senin – Jumat','hours'=>'Buka · 10:00 – 21:00'],['days'=>'Sabtu – Minggu','hours'=>'Tutup']],'weekdays and weekend');
verify(StoreLocationRules::weeklySummary(store(array_fill(1,7,$open)))===[['days'=>'Setiap hari','hours'=>'Buka · 10:00 – 21:00']],'all open same hours');
verify(StoreLocationRules::weeklySummary(store(array_fill(1,7,$closed)))===[['days'=>'Setiap hari','hours'=>'Tutup']],'all closed');
$week[2]=$closed;$week[6]=['status'=>'open','open'=>'12:00','close'=>'18:00'];
verify(StoreLocationRules::weeklySummary(store($week))===[['days'=>'Senin, Rabu – Jumat','hours'=>'Buka · 10:00 – 21:00'],['days'=>'Sabtu','hours'=>'Buka · 12:00 – 18:00'],['days'=>'Selasa, Minggu','hours'=>'Tutup']],'different hours and nonconsecutive days');
verify(StoreLocationRules::todayLabel(store($week),new DateTimeImmutable('2026-12-13T17:00:00Z'))==='Hari ini: Buka · 10:00 – 21:00','Jakarta Monday after UTC midnight offset');
verify(StoreLocationRules::todayLabel(store($week),new DateTimeImmutable('2026-12-13T02:00:00Z'))==='Hari ini: Tutup','Sunday closed');
$night=array_fill(1,7,['status'=>'open','open'=>'18:00','close'=>'02:00']);
verify(str_contains(StoreLocationRules::weeklySummary(store($night))[0]['hours'],'hari berikutnya'),'overnight hours retained');
verify(StoreLocationRules::weeklySummary([])===[] && StoreLocationRules::todayLabel([])==='Jadwal hari ini belum diatur','missing schedule no invented hours');

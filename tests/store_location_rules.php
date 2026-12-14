<?php
if (PHP_SAPI!=='cli') exit;
require dirname(__DIR__).'/model/StoreLocationRules.php';
function check($condition,$name) { if(!$condition) throw new RuntimeException($name); echo "PASS $name\n"; }
foreach(['https://maps.app.goo.gl/abc','https://goo.gl/maps/abc','https://www.google.com/maps?q=Depok','https://maps.google.com/?q=Depok'] as $u) check(StoreLocationRules::maps($u)===$u,'valid maps '.$u);
foreach(['https://maps.app.goo.gl.evil.test/abc','https://google.com/url?q=evil','javascript:alert(1)','http://maps.google.com/?q=Depok','https://google.com@evil.test/maps','https://maps.app.goo.gl/','https://maps.google.com:123/maps',''] as $u) check(StoreLocationRules::safeMaps($u)==='','reject invalid maps '.$u);
$week=array_fill(1,7,['status'=>'open','open'=>'09:00','close'=>'17:00']);$week[7]=['status'=>'closed'];$week[6]=['status'=>'open','open'=>'18:00','close'=>'02:00'];
$s=StoreLocationRules::schedule($week);check(count($s)===7 && $s[7]['open']==='' && StoreLocationRules::dayLabel($s[7])==='Tutup','seven days and closed day');
check(str_contains(StoreLocationRules::dayLabel($s[6]),'hari berikutnya'),'overnight schedule');
check(StoreLocationRules::savedSchedule(['jadwal_json'=>json_encode($s)])===$s,'schedule serialization');
foreach([[],array_replace($week,[1=>['status'=>'open','open'=>'25:00','close'=>'00:00']]),array_replace($week,[1=>['status'=>'open','open'=>'09:00','close'=>'09:00']])] as $bad){$reject=false;try{StoreLocationRules::schedule($bad);}catch(RuntimeException $e){$reject=true;}check($reject,'reject invalid schedule');}
check(StoreLocationRules::shippingDiscount(15000,0)===15000.0 && StoreLocationRules::shippingDiscount(15000,5000)===5000.0 && StoreLocationRules::shippingDiscount(3000,5000)===3000.0,'shipping voucher full and capped');
check(StoreLocationRules::photo(['foto_toko'=>'../secret'])==='' && StoreLocationRules::photo(['foto_toko'=>'assets/images/store/'.str_repeat('a',32).'.jpg'])!=='','photo path whitelist');

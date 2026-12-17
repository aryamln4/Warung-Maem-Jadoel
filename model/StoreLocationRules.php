<?php
declare(strict_types=1);
final class StoreLocationRules {
    public const DAYS = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'];
    public static function maps($value, int $max=255): string {
        if (!is_string($value)) throw new RuntimeException('Link Google Maps tidak valid.');
        $url=trim($value);
        if (strlen($url)>$max || preg_match('/[\x00-\x20\x7f]/', $url) || !filter_var($url,FILTER_VALIDATE_URL)) throw new RuntimeException('Gunakan link Google Maps dari tombol Bagikan (maksimal '.$max.' karakter).');
        $parts=parse_url($url); $host=strtolower($parts['host']??''); $path=$parts['path']??'';
        $allowed=($host==='maps.app.goo.gl' && strlen($path)>1) || ($host==='goo.gl' && str_starts_with($path,'/maps/')) || (in_array($host,['google.com','www.google.com','google.co.id','www.google.co.id'],true) && ($path==='/maps'||str_starts_with($path,'/maps/'))) || (in_array($host,['maps.google.com','maps.google.co.id'],true) && ($path===''||$path==='/'||$path==='/maps'||str_starts_with($path,'/maps/')));
        if (($parts['scheme']??'')!=='https' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port']) || !$allowed) throw new RuntimeException('Gunakan tautan HTTPS Google Maps yang valid.');
        return $url;
    }
    public static function safeMaps($value): string { try { return self::maps($value,2048); } catch (RuntimeException $e) { return ''; } }
    public static function schedule(array $input): array {
        $out=[];
        foreach(self::DAYS as $day=>$name) {
            $r=$input[$day]??null;
            if (!is_array($r)||!in_array($r['status']??null,['open','closed'],true)) throw new RuntimeException('Pilih status untuk '.$name.'.');
            if ($r['status']==='closed') { $out[$day]=['status'=>'closed','open'=>'','close'=>'']; continue; }
            $a=$r['open']??''; $b=$r['close']??'';
            if (!is_string($a)||!is_string($b)||!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D',$a)||!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D',$b)||$a===$b) throw new RuntimeException('Jam buka dan tutup '.$name.' harus valid dan berbeda.');
            $out[$day]=['status'=>'open','open'=>$a,'close'=>$b];
        }
        return $out;
    }
    public static function savedSchedule(array $store): array {
        $data=json_decode((string)($store['jadwal_json']??''),true);
        if (!is_array($data)) return [];
        try { return self::schedule($data); } catch (RuntimeException $e) { return []; }
    }
    public static function dayLabel(array $r): string {
        return $r['status']==='closed'?'Tutup':$r['open'].' – '.$r['close'].($r['close']<$r['open']?' (hari berikutnya)':'');
    }
    public static function hours(array $store): string {
        $schedule=self::savedSchedule($store);
        if (!$schedule) return trim((string)($store['jam_buka']??'')) ?: 'Jadwal belum diatur';
        $day=(int)(new DateTimeImmutable('now',new DateTimeZone('Asia/Jakarta')))->format('N');
        return self::DAYS[$day].': '.self::dayLabel($schedule[$day]);
    }
    // Jadwal hari ini berdasarkan zona waktu toko, bukan jam perangkat pengunjung.
    public static function todayLabel(array $store, ?DateTimeInterface $now=null): string {
        $schedule=self::savedSchedule($store);
        if (!$schedule) return 'Jadwal hari ini belum diatur';
        $local=$now ? DateTimeImmutable::createFromInterface($now)->setTimezone(new DateTimeZone('Asia/Jakarta')) : new DateTimeImmutable('now',new DateTimeZone('Asia/Jakarta'));
        $row=$schedule[(int)$local->format('N')];
        return 'Hari ini: '.($row['status']==='closed'?'Tutup':'Buka · '.self::dayLabel($row));
    }
    // Gabungkan hari yang memiliki jam identik; hari tutup selalu terakhir.
    public static function weeklySummary(array $store): array {
        $schedule=self::savedSchedule($store);
        if (!$schedule) return [];
        $groups=[]; $closed=[];
        foreach ($schedule as $day=>$row) {
            if ($row['status']==='closed') { $closed[]=$day; continue; }
            $key=$row['open'].'/'.$row['close'];
            if (!isset($groups[$key])) $groups[$key]=['days'=>[],'hours'=>'Buka · '.self::dayLabel($row)];
            $groups[$key]['days'][]=$day;
        }
        if ($closed) $groups['closed']=['days'=>$closed,'hours'=>'Tutup'];
        $out=[];
        foreach ($groups as $group) $out[]=['days'=>self::dayRanges($group['days']),'hours'=>$group['hours']];
        return $out;
    }
    private static function dayRanges(array $days): string {
        if (count($days)===7) return 'Setiap hari';
        $labels=[]; $start=$end=null;
        foreach ($days as $day) {
            if ($start===null) { $start=$end=$day; continue; }
            if ($day===$end+1) { $end=$day; continue; }
            $labels[]=self::DAYS[$start].($start===$end?'':' – '.self::DAYS[$end]);
            $start=$end=$day;
        }
        if ($start!==null) $labels[]=self::DAYS[$start].($start===$end?'':' – '.self::DAYS[$end]);
        return implode(', ',$labels);
    }
    /**
     * Normalisasi path foto dari database ke URL aset publik.
     * Mendukung format relatif lama (uploads/..., images/..., public/assets/...)
     * dan URL absolut dari domain website yang sama.
     */
    private static function normalizedImagePath($value): string {
        if (!is_string($value) || trim($value)==='') return '';
        $path=trim(str_replace('\\','/', $value));

        if (preg_match('~^https?://~i', $path)) {
            $parts=parse_url($path);
            $appHost=strtolower((string)parse_url(defined('APP_URL')?APP_URL:'', PHP_URL_HOST));
            $sourceHost=strtolower((string)($parts['host']??''));
            if (!$parts || $sourceHost==='' || ($appHost!=='' && $sourceHost!==$appHost)) return '';
            $path=(string)($parts['path']??'');
        }

        $path=ltrim($path,'/');
        $path=preg_replace('~^(?:\./)+~', '', $path) ?? $path;
        if (str_starts_with($path,'public_html/')) $path=substr($path,12);
        if (str_starts_with($path,'public/')) $path=substr($path,7);
        if (str_starts_with($path,'uploads/')) $path='assets/'.$path;
        elseif (str_starts_with($path,'images/')) $path='assets/'.$path;
        elseif (str_starts_with($path,'menu/')) $path='assets/uploads/'.$path;
        elseif (str_starts_with($path,'blog/')) $path='assets/uploads/'.$path;
        elseif (str_starts_with($path,'store/')) $path='assets/images/'.$path;
        elseif (str_starts_with($path,'payment/')) $path='assets/images/'.$path;

        // Sebagian data lama hanya menyimpan nama file tanpa folder. Cari nama
        // tersebut hanya pada direktori gambar yang memang diizinkan aplikasi.
        if (!str_contains($path,'/') && preg_match('/^[A-Za-z0-9._-]+\.(?:jpe?g|png|webp|gif)$/iD', $path) && defined('BASE_PATH')) {
            foreach (['assets/uploads/menu','assets/uploads/blog','assets/images/store','assets/images/payment'] as $folder) {
                $candidate=$folder.'/'.$path;
                if (is_file(BASE_PATH.'/public/'.$candidate)) { $path=$candidate; break; }
            }
        }

        if (str_contains($path,'..') || preg_match('/[\\x00-\\x20\\x7f]/', $path)) return '';
        $allowed='~^assets/(?:uploads/(?:menu|blog)/|images/(?:store|payment)/)[A-Za-z0-9._-]+\.(?:jpe?g|png|webp|gif)$~iD';
        return preg_match($allowed,$path)?$path:'';
    }

    public static function imageUrl($value): string {
        $path=self::normalizedImagePath($value);
        if ($path==='') return '';

        // Jangan kirim URL gambar yang file fisiknya sudah hilang dari hosting.
        // Dengan begitu katalog dapat menampilkan placeholder kategori, bukan ikon gambar rusak.
        if (defined('BASE_PATH')) {
            $absolutePath = BASE_PATH.'/public/'.$path;
            if (!is_file($absolutePath) || !is_readable($absolutePath)) return '';
        }

        $segments=explode('/',$path);
        $encoded=implode('/',array_map('rawurlencode',$segments));
        return (defined('APP_URL')?rtrim(APP_URL,'/'):'').'/'.$encoded;
    }

    public static function photo(array $store): string {
        $path=self::normalizedImagePath($store['foto_toko']??'');
        return preg_match('~^assets/images/store/[A-Za-z0-9._-]+\\.(?:jpe?g|png|webp)$~iD',$path)?$path:'';
    }
    public static function shippingDiscount(float $fee, float $cap): float { return round($cap>0?min($fee,$cap):$fee,2); }
}

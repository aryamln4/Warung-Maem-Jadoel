<?php
declare(strict_types=1);
/** Batas input sesuai skema SQL; tidak membulatkan diam-diam. */
final class AdminFormRules {
    public static function text($value, int $max, bool $required=false): string {
        if (!is_string($value)) throw new RuntimeException('Teks tidak valid.');
        $value=trim($value);
        $len=preg_match_all('/./us',$value);
        if ($len===false || $len>$max || ($required && $value==='')) throw new RuntimeException('Teks wajib diisi atau melebihi batas '.$max.' karakter.');
        return $value;
    }
    public static function decimal($value,int $whole,int $scale,bool $positive=false): float {
        if (!is_scalar($value) || !preg_match('/^\d{1,'.$whole.'}(?:\.\d{1,'.$scale.'})?$/D',(string)$value)) throw new RuntimeException('Jumlah atau harga tidak sesuai batas dan ketelitian database.');
        $n=(float)$value;
        if ($positive && $n<=0) throw new RuntimeException('Jumlah harus lebih dari nol.');
        return $n;
    }
    public static function integer($value,int $min=0,int $max=2147483647): int {
        $n=filter_var($value,FILTER_VALIDATE_INT);
        if ($n===false || $n<$min || $n>$max) throw new RuntimeException('Bilangan bulat tidak valid.');
        return $n;
    }
    public static function date($value): ?string {
        if ($value===null || $value==='') return null;
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$value) || !checkdate((int)substr($value,5,2),(int)substr($value,8,2),(int)substr($value,0,4)) || $value<'1000-01-01') throw new RuntimeException('Tanggal tidak valid.');
        return $value;
    }
    public static function unit($value): string {
        if (!in_array($value,['gram','kg','ml','liter','butir','pcs'],true)) throw new RuntimeException('Satuan bahan tidak valid.');
        return $value;
    }
    public static function recipeRows(array $ids,array $qty,array $notes,?array $units=null): array {
        if (array_keys($ids)!==array_keys($qty) || array_keys($ids)!==array_keys($notes) || ($units!==null && array_keys($ids)!==array_keys($units))) throw new RuntimeException('Baris resep tidak lengkap.');
        $rows=[];
        foreach($ids as $i=>$id) {
            if ($id==='' && $qty[$i]==='' && trim((string)$notes[$i])==='') continue;
            $id=self::integer($id,1);
            if (isset($rows[$id])) throw new RuntimeException('Bahan yang sama hanya boleh muncul satu kali.');
            $rows[$id]=['bahan_baku_id'=>$id,'jumlah'=>self::decimal($qty[$i],9,3,true),'keterangan'=>self::text($notes[$i],120)];
            if ($units!==null) $rows[$id]['satuan']=self::unit($units[$i]);
        }
        return array_values($rows);
    }
}

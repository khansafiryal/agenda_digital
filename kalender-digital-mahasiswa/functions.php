<?php
function load_data($file){
    if(!file_exists($file)) return [];
    $json = file_get_contents($file);
    return json_decode($json, true);
}

function save_data($file, $data){
    $dir = dirname($file);
    if(!is_dir($dir)) mkdir($dir, 0777, true);
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
}

function hitung_total_sks($jadwal){
    $total = 0;
    foreach($jadwal as $item){
        $total += isset($item['sks']) ? (int)$item['sks'] : 0;
    }
    return $total;
}

function tugas_mendekati_deadline($tugas){
    $soon = [];
    $now = new DateTime();
    foreach($tugas as $t){
        try {
            $dl_str = $t['deadline'] ?? '';
            $dl = false;
            if(strpos($dl_str, 'T') !== false){
                $dl = DateTime::createFromFormat('Y-m-d\TH:i', $dl_str);
            } else {
                $dl = new DateTime($dl_str);
            }
            if($dl && $dl > $now && $dl->diff($now)->days <= 2 && !($t['status'] ?? false)){
                $soon[] = $t;
            }
        } catch(Exception $e){
            continue;
        }
    }
    return $soon;
}

function datetimeformat($value){
    try{
        $dt = DateTime::createFromFormat('Y-m-d\TH:i', $value) ?: new DateTime($value);
        return $dt->format('H:i d-m-Y');
    } catch(Exception $e){
        return $value;
    }
}

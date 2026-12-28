<?php 
const LULUS = 50;                                  // pemalar | constant 
$markah  = [78, 45, 90];                           // berindeks | indexed 
$pelajar = ['nama' => 'Aisyah', 'aktif' => true];  // bersekutu | associative 
 
var_dump('5' == 5);     // true: nilai sahaja | value only 
var_dump('5' === 5);    // false: nilai dan jenis | value and type 
 
echo "<h1>Keputusan {$pelajar['nama']}</h1>"; 
foreach ($markah as $i => $m) { 
    $gred = $m >= LULUS ? 'Lulus' : 'Gagal'; 
    echo 'Ujian ' . ($i + 1) . ": $m ($gred)<br>"; 
} 
 
// Mengikut nilai: pemboleh ubah asal kekal | By value: the original is unchanged 
function tambah(int $n, int $bonus = 5): int 
{ 
    return $n + $bonus; 
} 
 
// Mengikut rujukan (&): pemboleh ubah asal berubah | By reference: the original changes 
function naikkan(int &$n, int $bonus = 5): void 
{ 
    $n += $bonus; 
} 
 
$a = 70; 
echo 'tambah(): ' . tambah($a) . ", a = $a<br>";   // 75, a = 70 
naikkan($a); 
echo "naikkan(): a = $a<br>";                      // a = 75
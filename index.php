<?php
include "Mahasiswa.php";

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001','Fulan','Teknik Informatika');

//Object 2
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001','Junior','Sistem Informasi');

//Object 3
$mahasiswaDKV = new Mahasiswa();
$mahasiswaDKV->setData('A13.2000.00001','Fulan','Teknik Informatika');

//Buat Array (Kesamping)
//print_r($mahasiswaTI->getData());
//print_r($mahasiswaSI->getData());
//print_r($mahasiswaDKV->getData());

$mahasiswaTI->tampilkanData();
$mahasiswaSI->tampilkanData();
$mahasiswaDKV->tampilkanData();
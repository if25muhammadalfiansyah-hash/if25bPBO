<?php

require('./Jasa.php');
require('./virtualaccount.php');
require('./qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\virtualaccount;
use Pbo\Marketplace\qris;

use Pbo\Marketplace\Jasa;

// object
$produk = new Jasa();

$produk ->setKode('P0001')
        ->setNama('Laptop')
        ->setHarga(10000000)
        ->setStok(5);

//hasil
echo "Produk: " . $produk->getNama();
echo "<br/>";

echo "Harga: " . $produk->getHarga();
echo "<br/>";

echo "Stok: " . $produk->getStok();
echo "<br/>";

echo "Pajak: " . $produk->pajak() . "%";
echo "<br/>";

echo "Total harga setelah pajak: Rp." . $produk->total();
echo "<br/>";

echo "Metode pembayaran: " . $produk->payment(new qris());
echo "Metode pembayaran: " . $produk->payment('tf');
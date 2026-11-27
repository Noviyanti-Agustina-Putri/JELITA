# Inventaris Kenney RPG Urban untuk Breath Hunter

Sumber: `kenney_rpg-urban-pack.zip` yang diberikan pengguna. Berkas asli tetap disimpan pada `Tilemap/`, `Tiles/`, `Preview.png`, `Sample.png`, dan `License.txt`. Metadata atlas: tile 16 × 16 px, margin 0 px, jarak 1 px. Tile individual di `Tiles/` sudah dipisah, sehingga renderer mengambilnya langsung tanpa menghitung ulang jarak atlas.

## Aset yang terlihat pada atlas

| Kelompok | Tile yang teridentifikasi | Pemakaian |
| --- | --- | --- |
| Karakter empat arah | Kelompok 23–26, 50–53, 77–80, 104–107, 131–134, 158–161, 185–188, 212–215, 239–242, 266–269, 293–296, 320–323, 347–350, 374–377, 401–404, 428–431, 455–458, 482–484 | Kelompok 23–26 dipilih sebagai detektif pemain. Keempat gambar memperlihatkan arah hadap; atlas tidak menunjukkan siklus langkah berulang untuk karakter ini. |
| Rumput, tepi taman, dan jalur | 0–15, 27–42, 54–69 | Tile 6 menjadi alas rumput; tile jalur abu-abu dipakai untuk trotoar. |
| Dinding dan fasad modular | 16–22, 43–49, 70–76, serta kelompok dinding tambahan di atlas | Dipakai untuk menyusun rumah, bangunan jalan, dan gedung sekolah dari bagian tile. |
| Jendela dan pintu | 281–285, 308–312, 335–339, 359–366, 386–398, 412–419, 443–446, 471–473 | Dipakai pada bangunan dan sebagai petunjuk ventilasi. |
| Jalan dan marka | 405–406, 432–468 | Menjadi referensi permukaan jalan/marka; jalur jalan pada peta dirangkai dari gambar tile dan marka pixel. |
| Pohon dan tanaman kota | 232–238, 259–265, 286–292, 313–319, 340–346, 367–373 | Pohon atlas dipakai untuk taman dan tepi jalan. |
| Kendaraan | 420–427, 453–454, 474–481 | Kendaraan kuning, hijau, dan merah menghias investigasi jalan raya. |
| Sepeda dan objek jalan | 162–169, 190–196, 217–223, 243–250, 408–411, 469–470 | Lampu/objek jalan, pagar, bangku, lampu lalu lintas, dan sepeda digunakan sesuai bentuk yang terlihat pada atlas. |
| Tempat sampah dan benda kecil | 251–254, serta objek kecil lain di atlas | Dipakai untuk petunjuk pengelolaan sampah. |

## Aset terpilih dan batasannya

- Detektif: tile 23–26, sprite 16 × 16 px. Arah hadap diganti saat bergerak ke atas, bawah, kiri, atau kanan. Pack menyediakan pose arah, tetapi tidak menyediakan siklus berjalan yang jelas untuk sprite terpilih.
- Misi rumah: fasad/jendela, pohon, dan tempat sampah dari pack. Rokok/asap rokok serta pembakaran sampah tidak tersedia sebagai objek khusus; efeknya digambar sebagai bentuk pixel tambahan di `public/js/breath-hunter.js`.
- Misi jalan: kendaraan, pohon, marka jalan, objek kota, dan sepeda dari pack.
- Misi sekolah: bangunan dirakit dari fasad, pintu, dan jendela pack, lalu diberi penanda teks “SEKOLAH”/“KELAS”. Pack tidak memuat bangunan sekolah khusus atau lapangan olahraga sekolah khusus.
- `Sample.png` hanya menjadi referensi komposisi kota; tidak dipasang sebagai latar permainan. `Preview.png` adalah lembar pratinjau, bukan aset gameplay.

## Lisensi

Salinan `License.txt` dari paket dipertahankan. Paket menyatakan lisensi Creative Commons Zero (CC0). Berkas sumber asli tidak diubah.

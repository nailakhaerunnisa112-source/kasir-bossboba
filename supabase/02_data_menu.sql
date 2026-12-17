-- =====================================================================
-- THE BOSSBOBA.IND — KASIR
-- File 2 dari 2: pengaturan toko dan data menu awal.
-- Jalankan SEKALI, setelah 01_struktur_database.sql.
--
-- Sumber menu & harga: website bossboba-slawi-site.vercel.app (Desember 2026).
-- Cek lagi ke pemilik toko sebelum dipakai jualan. Semua bisa diubah di menu Produk.
-- WhatsApp sengaja kosong karena nomornya belum diketahui (isi di menu Pengaturan).
-- =====================================================================
begin;

insert into public.store_settings (store_name, tagline, address, opening_hours, whatsapp, instagram, maps_url, receipt_footer)
values ('The BossBoba.Ind', 'Mau rasa apa hari ini, Boss?',
  'Jl. Prof. Muhammad Yamin No. 23, Pakembaran, Kec. Slawi, Kab. Tegal, Jawa Tengah 52415',
  'Setiap hari, 09.00–21.30 WIB', '', 'thebossboba.ind', '', 'Terima kasih, Boss! Ditunggu pesanan berikutnya.');

insert into public.categories (name, description, sort_order) values
  ('Signature', 'Racikan andalan yang dipajang paling depan.', 1),
  ('Boba Milk', 'Susu creamy dengan boba. Pilih rasanya, kenyalnya sama.', 2),
  ('Milk Cheese', 'Susu berperisa dengan krim keju di atasnya.', 3),
  ('Kopi & Teh', 'Dari es kopi susu sampai teh leci dengan popping boba.', 4),
  ('Segar & Yakult', 'Buat siang yang panas: soda, yogurt, yakult, dan smoothie.', 5),
  ('Milky', 'Susu buah tanpa kopi dan tanpa teh.', 6),
  ('Es Krim', 'Cone waffle, cup, sampai es krim di atas minuman.', 7),
  ('Camilan', 'Dimsum, gabin, dan jajanan buat teman minum.', 8);

insert into public.products (category_id, name, description, size, price, art_type, art_color, is_featured, sort_order)
select c.id, v.name, v.description, v.size, v.price, v.art_type, v.art_color, v.is_featured, v.sort_order
from (values
  ('Signature', 'Choco Delight Boba Milk', 'Susu cokelat pekat dengan boba di dasar cup.', '', 16000, 'boba', '#8A5238', true, 1),
  ('Signature', 'Brown Sugar Boba Milk with Cheese', 'Gula aren, susu, boba, lalu ditutup krim keju.', '', 19000, 'boba', '#D9A066', true, 2),
  ('Signature', 'Avocado with Milo', 'Alpukat lembut bertemu cokelat malt.', '', 16000, 'cup', '#A9C46C', true, 3),
  ('Signature', 'Brown Sugar Boba Milk', 'Ukuran L. Ada juga ukuran R seharga Rp6.000.', 'L', 14000, 'boba', '#B9794A', true, 4),
  ('Signature', 'Brown Sugar Boba Milk (R)', 'Ukuran R, menu termurah di daftar ini.', 'R', 6000, 'boba', '#B9794A', true, 5),
  ('Boba Milk', 'Taro Boba Milk', 'Manis talas, warnanya ungu lembut.', '', 15000, 'boba', '#A98BD6', false, 1),
  ('Boba Milk', 'Matcha Matchi Boba Milk', 'Teh hijau dan susu, pahitnya tipis.', '', 16000, 'boba', '#8FB35A', false, 2),
  ('Boba Milk', 'Red Velvet Boba Milk', 'Cokelat ringan berwarna merah muda.', '', 15000, 'boba', '#C9505C', false, 3),
  ('Boba Milk', 'Strawberry Boba Milk', 'Susu stroberi, segar dan manis.', '', 15000, 'boba', '#F284A0', false, 4),
  ('Boba Milk', 'Bubble Gum Boba Milk', 'Aroma permen karet, warnanya biru muda.', '', 15000, 'boba', '#7CCBE8', false, 5),
  ('Boba Milk', 'Oreo Crumble Boba Milk', 'Susu dengan remahan biskuit cokelat.', '', 16000, 'boba', '#8C8794', false, 6),
  ('Boba Milk', 'Vanilla Latte Boba Milk', 'Vanila dan kopi susu yang ringan.', '', 16000, 'boba', '#D3A878', false, 7),
  ('Boba Milk', 'Regal Boba Milk', 'Rasa biskuit marie yang gurih manis.', '', 16000, 'boba', '#DDAE62', false, 8),
  ('Boba Milk', 'Ovaltine Boba Milk', 'Rasa cokelat malt.', '', 15000, 'boba', '#A8714F', false, 9),
  ('Boba Milk', 'Choco Minty Boba Milk', 'Cokelat dengan sensasi mint dingin.', '', 16000, 'boba', '#86C5AE', false, 10),
  ('Milk Cheese', 'Taro with Cheese', 'Taro lembut bertemu gurihnya krim keju.', '', 19000, 'cup', '#A98BD6', false, 1),
  ('Milk Cheese', 'Strawberry with Cheese', 'Manis stroberi, ditutup gurih keju.', '', 19000, 'cup', '#F284A0', false, 2),
  ('Milk Cheese', 'Choco Delight with Cheese', 'Cokelat pekat dan krim keju.', '', 19000, 'cup', '#8A5238', false, 3),
  ('Kopi & Teh', 'Es Kopi Susu', 'Kopi susu dingin untuk sehari-hari.', '', 14000, 'cup', '#A9744C', false, 1),
  ('Kopi & Teh', 'Brown Sugar Coffee', 'Kopi susu dengan gula aren.', '', 14000, 'cup', '#96592F', false, 2),
  ('Kopi & Teh', 'Matcha Coffee', 'Lapisan matcha dan kopi.', '', 14000, 'cup', '#8AA653', false, 3),
  ('Kopi & Teh', 'Matchiato Coffee', 'Varian dari Coffee Series.', '', 14000, 'cup', '#B98B60', false, 4),
  ('Kopi & Teh', 'Milo Coffee', 'Cokelat malt dicampur kopi.', '', 14000, 'cup', '#7D4A31', false, 5),
  ('Kopi & Teh', 'Pink Coffee', 'Kopi susu bernuansa merah muda.', '', 14000, 'cup', '#DB9A93', false, 6),
  ('Kopi & Teh', 'Thai Coffee', 'Kopi dengan gaya teh Thailand.', '', 13000, 'cup', '#D0813F', false, 7),
  ('Kopi & Teh', 'Black Coffee Fizz', 'Kopi hitam bersoda.', '', 13000, 'cup', '#5A3323', false, 8),
  ('Kopi & Teh', 'Cappuccino Boba', 'Kopi susu dengan boba di dasarnya.', '', 15000, 'boba', '#C19A75', false, 9),
  ('Kopi & Teh', 'Dalgona Coffee Boba', 'Busa kopi di atas susu, ada bobanya.', '', 16000, 'boba', '#B9814F', false, 10),
  ('Kopi & Teh', 'Thai Tea Boba Milk (L)', 'Teh Thailand, susu, dan boba.', 'L', 14000, 'boba', '#E8964A', false, 11),
  ('Kopi & Teh', 'Thai Tea Boba Milk (R)', 'Rasa sama, ukuran R.', 'R', 6000, 'boba', '#E8964A', false, 12),
  ('Kopi & Teh', 'Lychee Tea Popping Boba', 'Teh leci dengan boba yang pecah di mulut.', '', 13000, 'boba', '#DF8A5B', false, 13),
  ('Kopi & Teh', 'Passion Tea', 'Teh markisa yang asam segar.', '', 13000, 'cup', '#EFA032', false, 14),
  ('Segar & Yakult', 'Blue Mocktail', 'Biru dingin dengan rasa segar.', '', 15000, 'cup', '#3D9BE0', false, 1),
  ('Segar & Yakult', 'Soda Gembira with Coconut Jelly', 'Soda susu merah muda dan jeli kelapa.', '', 15000, 'cup', '#F07B93', false, 2),
  ('Segar & Yakult', 'Berry Popping Yogurt', 'Yogurt beri dengan popping boba.', '', 14000, 'boba', '#D8659A', false, 3),
  ('Segar & Yakult', 'Mango Popping Yogurt', 'Yogurt mangga dengan popping boba.', '', 14000, 'boba', '#F5BE4B', false, 4),
  ('Segar & Yakult', 'Mango Yakult', 'Mangga dan yakult, asam manis.', '', 15000, 'cup', '#F7B53C', false, 5),
  ('Segar & Yakult', 'Berry Yakult', 'Beri dan yakult, segar ringan.', '', 15000, 'cup', '#D65C87', false, 6),
  ('Segar & Yakult', 'Mango Smoothie', 'Mangga yang diblender halus.', '', 14000, 'cup', '#F2A51F', false, 7),
  ('Segar & Yakult', 'Strawberry Smoothie', 'Stroberi yang diblender halus.', '', 14000, 'cup', '#E9657F', false, 8),
  ('Milky', 'Strawberry Milky', 'Susu dengan rasa stroberi.', '', 15000, 'cup', '#F08BA5', false, 1),
  ('Milky', 'Mango Milky', 'Susu dengan rasa mangga.', '', 15000, 'cup', '#F5B54A', false, 2),
  ('Milky', 'Banana Milky', 'Susu dengan rasa pisang.', '', 15000, 'cup', '#F2D45C', false, 3),
  ('Milky', 'Melon Milky', 'Susu dengan rasa melon.', '', 15000, 'cup', '#A8D27A', false, 4),
  ('Es Krim', 'Vanilla Waffle Cone', 'Es krim vanila di cone waffle.', '', 7000, 'cone', '#FBF0D4', false, 1),
  ('Es Krim', 'Chocolate Waffle Cone', 'Es krim cokelat di cone waffle.', '', 7000, 'cone', '#8A5238', false, 2),
  ('Es Krim', 'Vanilla Waffle Cone + Cup', 'Cone vanila yang disajikan dengan cup.', '', 9000, 'cone', '#FBF0D4', false, 3),
  ('Es Krim', 'Chocolate Waffle Cone + Cup', 'Cone cokelat yang disajikan dengan cup.', '', 9000, 'cone', '#8A5238', false, 4),
  ('Es Krim', 'Milk Tea Boba Ice Cream', 'Teh susu, boba, dan es krim.', '', 14000, 'boba', '#C99C6E', false, 5),
  ('Es Krim', 'Falooda Ice Cream', 'Minuman susu ala falooda dengan es krim.', '', 16000, 'cup', '#F39AB4', false, 6),
  ('Es Krim', 'Berry Sparkling Ice Cream', 'Soda beri dengan es krim.', '', 14000, 'cup', '#D4517F', false, 7),
  ('Es Krim', 'Mango Sparkling Ice Cream', 'Soda mangga dengan es krim.', '', 14000, 'cup', '#F6AC36', false, 8),
  ('Camilan', 'Dimsum Original, isi 4', 'Empat potong dimsum original.', '', 15000, 'snack', '#F8E7BE', false, 1),
  ('Camilan', 'Dimsum Mentai, isi 6', 'Disiram saus mentai yang gurih.', '', 25000, 'snack', '#F7A273', false, 2),
  ('Camilan', 'Dimsum Mozarella, isi 6', 'Dimsum dengan keju mozarella.', '', 28000, 'snack', '#F9DC7A', false, 3),
  ('Camilan', 'Bacimut', 'Camilan aci ukuran imut.', '', 10000, 'snack', '#EBCDA8', false, 4),
  ('Camilan', 'Cipuk', 'Jajanan dari menu Snack Boss.', '', 10000, 'snack', '#E3B58A', false, 5),
  ('Camilan', 'Mix Bacimut & Cipuk', 'Buat yang tidak mau memilih.', '', 17000, 'snack', '#D99A66', false, 6),
  ('Camilan', 'Otak-otak', 'Camilan ikan yang gurih.', '', 10000, 'snack', '#EAC79B', false, 7),
  ('Camilan', 'Gabin Strawberry', 'Biskuit gabin rasa stroberi.', '', 12000, 'snack', '#EE8FA4', false, 8),
  ('Camilan', 'Gabin Blackforest', 'Biskuit gabin rasa blackforest.', '', 12000, 'snack', '#7A4A35', false, 9),
  ('Camilan', 'Gabin Oreo Delight', 'Biskuit gabin rasa oreo.', '', 12000, 'snack', '#85808C', false, 10),
  ('Camilan', 'Gabin Melon', 'Biskuit gabin rasa melon.', '', 10000, 'snack', '#A5CF7C', false, 11),
  ('Camilan', 'Gabin Banana', 'Biskuit gabin rasa pisang.', '', 10000, 'snack', '#F1CF55', false, 12)
) as v(category, name, description, size, price, art_type, art_color, is_featured, sort_order)
join public.categories c on c.name = v.category and c.deleted_at is null;

commit;

-- Harus muncul: 8 kategori dan 64 produk.
select (select count(*) from public.categories) as kategori, (select count(*) from public.products) as produk;

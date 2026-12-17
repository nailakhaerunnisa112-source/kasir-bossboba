-- =====================================================================
-- THE BOSSBOBA.IND — KASIR
-- File 1 dari 2: tabel, keamanan (RLS), dan fungsi transaksi.
-- Cara pakai: Supabase > SQL Editor > New query > tempel semua > Run.
-- Jalankan SEKALI di project Supabase yang masih baru.
-- =====================================================================
begin;

-- Skema "private" tidak bisa diakses lewat API. Isinya fungsi pembantu.
create schema if not exists private;
revoke all on schema private from public;
grant usage on schema private to authenticated;

-- ---------------------------------------------------------------------
-- TABEL
-- ---------------------------------------------------------------------
create table public.profiles (
  id          uuid primary key references auth.users(id) on delete restrict,
  email       text not null,
  full_name   text not null default '',
  role        text not null default 'kasir' check (role in ('admin','kasir')),
  is_active   boolean not null default false,
  created_at  timestamptz not null default now(),
  updated_at  timestamptz not null default now()
);

create table public.categories (
  id          uuid primary key default gen_random_uuid(),
  name        text not null check (char_length(btrim(name)) between 1 and 60),
  description text not null default '',
  sort_order  integer not null default 0,
  is_active   boolean not null default true,
  deleted_at  timestamptz,
  created_at  timestamptz not null default now(),
  updated_at  timestamptz not null default now()
);
create unique index categories_name_unik on public.categories (lower(name)) where deleted_at is null;

create table public.products (
  id            uuid primary key default gen_random_uuid(),
  category_id   uuid not null references public.categories(id) on delete restrict,
  name          text not null check (char_length(btrim(name)) between 1 and 120),
  description   text not null default '',
  size          text not null default '',
  price         numeric(12,2) not null check (price >= 0),
  -- varian: [{"name":"Large","price":18000}, ...]. Kosong = tanpa varian.
  variants      jsonb not null default '[]'::jsonb check (jsonb_typeof(variants) = 'array'),
  image_path    text,
  art_type      text not null default 'cup' check (art_type in ('cup','boba','cone','snack')),
  art_color     text not null default '#C98F62' check (art_color ~ '^#[0-9A-Fa-f]{6}$'),
  is_available  boolean not null default true,
  is_featured   boolean not null default false,
  track_stock   boolean not null default false,
  stock         integer not null default 0 check (stock >= 0),
  low_stock     integer not null default 5 check (low_stock >= 0),
  sort_order    integer not null default 0,
  deleted_at    timestamptz,
  created_at    timestamptz not null default now(),
  updated_at    timestamptz not null default now()
);
create index products_kategori_idx on public.products (category_id) where deleted_at is null;
create index products_nama_idx on public.products (lower(name));

create table public.transactions (
  id              uuid primary key default gen_random_uuid(),
  trx_number      text not null unique,
  client_ref      uuid not null unique,          -- mencegah transaksi ganda
  cashier_id      uuid not null references public.profiles(id) on delete restrict,
  cashier_name    text not null,
  status          text not null check (status in ('menunggu','selesai','batal')),
  payment_method  text not null check (payment_method in ('tunai','qris')),
  item_count      integer not null check (item_count > 0),
  subtotal        numeric(14,2) not null check (subtotal >= 0),
  discount        numeric(14,2) not null default 0 check (discount >= 0 and discount <= subtotal),
  total           numeric(14,2) not null check (total >= 0),
  note            text not null default '',
  completed_at    timestamptz,
  cancelled_at    timestamptz,
  cancelled_by    uuid references public.profiles(id) on delete restrict,
  cancel_reason   text,
  created_at      timestamptz not null default now(),
  updated_at      timestamptz not null default now(),
  check (total = subtotal - discount)
);
create index transactions_created_idx on public.transactions (created_at desc);
create index transactions_completed_idx on public.transactions (completed_at) where status = 'selesai';
create index transactions_cashier_idx on public.transactions (cashier_id, created_at desc);

create table public.transaction_items (
  id              uuid primary key default gen_random_uuid(),
  transaction_id  uuid not null references public.transactions(id) on delete restrict,
  product_id      uuid not null references public.products(id) on delete restrict,
  line_no         integer not null,
  product_name    text not null,                 -- salinan nama saat dibeli
  variant_name    text not null default '',
  unit_price      numeric(12,2) not null,        -- salinan harga saat dibeli
  quantity        integer not null check (quantity > 0),
  line_total      numeric(14,2) not null,
  note            text not null default '',
  created_at      timestamptz not null default now(),
  updated_at      timestamptz not null default now()
);
create index transaction_items_trx_idx on public.transaction_items (transaction_id);
create index transaction_items_produk_idx on public.transaction_items (product_id);

create table public.payments (
  id              uuid primary key default gen_random_uuid(),
  transaction_id  uuid not null unique references public.transactions(id) on delete restrict,
  method          text not null check (method in ('tunai','qris')),
  amount          numeric(14,2) not null check (amount >= 0),
  cash_received   numeric(14,2),
  change_amount   numeric(14,2),
  status          text not null check (status in ('menunggu','lunas','dibatalkan','dikembalikan')),
  reference       text,                          -- nomor referensi QRIS
  verified_by     uuid references public.profiles(id) on delete restrict,
  verified_at     timestamptz,
  created_at      timestamptz not null default now(),
  updated_at      timestamptz not null default now()
);
-- Satu bukti QRIS hanya boleh dipakai untuk satu transaksi.
create unique index payments_referensi_unik on public.payments (upper(reference)) where reference is not null;

create table public.inventory_movements (
  id              uuid primary key default gen_random_uuid(),
  product_id      uuid not null references public.products(id) on delete restrict,
  product_name    text not null,
  type            text not null check (type in ('masuk','keluar','penjualan','retur')),
  quantity        integer not null check (quantity > 0),
  stock_before    integer not null,
  stock_after     integer not null,
  reason          text not null default '',
  transaction_id  uuid references public.transactions(id) on delete restrict,
  created_by      uuid references public.profiles(id) on delete restrict,
  created_at      timestamptz not null default now()
);
create index inventory_movements_idx on public.inventory_movements (product_id, created_at desc);

create table public.store_settings (
  id                    uuid primary key default gen_random_uuid(),
  singleton             boolean not null default true unique check (singleton),
  store_name            text not null,
  tagline               text not null default '',
  address               text not null default '',
  opening_hours         text not null default '',
  whatsapp              text not null default '',
  instagram             text not null default '',
  maps_url              text not null default '',
  receipt_footer        text not null default '',
  receipt_width         integer not null default 58 check (receipt_width in (58,80)),
  qris_image_path       text,
  discount_enabled      boolean not null default false,
  max_discount_percent  integer not null default 10 check (max_discount_percent between 0 and 100),
  landing_enabled       boolean not null default true,
  created_at            timestamptz not null default now(),
  updated_at            timestamptz not null default now()
);

create table public.audit_logs (
  id          uuid primary key default gen_random_uuid(),
  actor_id    uuid,
  actor_name  text not null default '',
  action      text not null,
  entity      text not null,
  entity_id   uuid,
  details     jsonb not null default '{}'::jsonb,
  created_at  timestamptz not null default now()
);
create index audit_logs_idx on public.audit_logs (created_at desc);

create table private.trx_counter (hari date primary key, terakhir integer not null);

-- ---------------------------------------------------------------------
-- FUNGSI PEMBANTU
-- ---------------------------------------------------------------------
create function private.is_staff() returns boolean
language sql stable security definer set search_path = '' as $$
  select exists (select 1 from public.profiles where id = (select auth.uid()) and is_active);
$$;

create function private.is_admin() returns boolean
language sql stable security definer set search_path = '' as $$
  select exists (select 1 from public.profiles where id = (select auth.uid()) and is_active and role = 'admin');
$$;

create function private.catat(p_action text, p_entity text, p_id uuid, p_details jsonb) returns void
language sql security definer set search_path = '' as $$
  insert into public.audit_logs (actor_id, actor_name, action, entity, entity_id, details)
  values (auth.uid(), coalesce((select full_name from public.profiles where id = auth.uid()), 'sistem'),
          p_action, p_entity, p_id, p_details);
$$;

create function private.set_updated_at() returns trigger
language plpgsql set search_path = '' as $$
begin new.updated_at := now(); return new; end $$;

do $$ declare t text; begin
  foreach t in array array['profiles','categories','products','transactions','transaction_items','payments','store_settings'] loop
    execute format('create trigger %I before update on public.%I for each row execute function private.set_updated_at()', t||'_updated_at', t);
  end loop;
end $$;

-- Setiap perubahan produk, kategori, dan pengaturan otomatis tercatat.
create function private.audit_row() returns trigger
language plpgsql security definer set search_path = '' as $$
declare lama jsonb := case when tg_op = 'UPDATE' then to_jsonb(old) else '{}'::jsonb end;
        baru jsonb := to_jsonb(new); beda jsonb;
begin
  select coalesce(jsonb_object_agg(k, jsonb_build_object('lama', lama->k, 'baru', baru->k)), '{}'::jsonb) into beda
  from jsonb_object_keys(baru) k
  where lama->k is distinct from baru->k and k not in ('updated_at','created_at','stock','id','singleton');
  if beda <> '{}'::jsonb then
    perform private.catat(case when tg_op = 'INSERT' then 'tambah' else 'ubah' end, tg_table_name, new.id, beda);
  end if;
  return null;
end $$;
create trigger products_audit after insert or update on public.products for each row execute function private.audit_row();
create trigger categories_audit after insert or update on public.categories for each row execute function private.audit_row();
create trigger settings_audit after update on public.store_settings for each row execute function private.audit_row();

-- Akun baru di Supabase Auth otomatis punya profil kasir yang BELUM AKTIF.
-- Admin yang mengaktifkan, jadi orang luar yang mendaftar tidak dapat akses.
create function private.handle_new_user() returns trigger
language plpgsql security definer set search_path = '' as $$
begin
  insert into public.profiles (id, email, full_name)
  values (new.id, coalesce(new.email,''), split_part(coalesce(new.email,''), '@', 1))
  on conflict (id) do nothing;
  return new;
end $$;
create trigger on_auth_user_created after insert on auth.users
  for each row execute function private.handle_new_user();
-- Akun yang telanjur dibuat sebelum file ini dijalankan ikut dibuatkan profil.
insert into public.profiles (id, email, full_name)
  select id, coalesce(email,''), split_part(coalesce(email,''), '@', 1) from auth.users
  on conflict (id) do nothing;

create function private.trx_json(p_id uuid) returns jsonb
language sql stable security definer set search_path = '' as $$
  select to_jsonb(t) || jsonb_build_object(
    'items', (select jsonb_agg(to_jsonb(i) order by i.line_no) from public.transaction_items i where i.transaction_id = t.id),
    'payment', (select to_jsonb(p) from public.payments p where p.transaction_id = t.id))
  from public.transactions t where t.id = p_id;
$$;

-- ---------------------------------------------------------------------
-- FUNGSI YANG DIPANGGIL APLIKASI (RPC)
-- Harga SELALU diambil dari tabel products, bukan dari browser.
-- Satu fungsi = satu database transaction: berhasil semua atau batal semua.
-- ---------------------------------------------------------------------
create function public.create_transaction(
  p_client_ref uuid, p_items jsonb, p_method text,
  p_cash numeric default null, p_discount numeric default 0, p_note text default ''
) returns jsonb
language plpgsql security definer set search_path = '' as $$
declare
  kasir public.profiles; toko public.store_settings; prod public.products;
  it jsonb; v_id uuid := gen_random_uuid(); v_no integer; v_hari date := (now() at time zone 'Asia/Jakarta')::date;
  v_qty integer; v_harga numeric; v_varian text; v_sub numeric := 0; v_count integer := 0; v_line integer := 0;
  v_disc numeric := coalesce(p_discount, 0); v_total numeric; ada uuid; r record; baris jsonb := '[]'::jsonb;
begin
  select * into kasir from public.profiles where id = auth.uid() and is_active;
  if not found then raise exception 'Akun tidak aktif atau belum login.'; end if;
  if p_client_ref is null then raise exception 'Kode pesanan tidak ada. Muat ulang halaman kasir.'; end if;

  -- Tombol bayar terpencet dua kali / internet putus: kembalikan transaksi yang sama.
  perform pg_advisory_xact_lock(hashtextextended(p_client_ref::text, 0));
  select id into ada from public.transactions where client_ref = p_client_ref and cashier_id = kasir.id;
  if found then return private.trx_json(ada); end if;

  if p_method is null or p_method not in ('tunai','qris') then raise exception 'Metode pembayaran tidak dikenal.'; end if;
  if p_items is null or jsonb_typeof(p_items) <> 'array' or jsonb_array_length(p_items) = 0 then raise exception 'Keranjang masih kosong.'; end if;
  if jsonb_array_length(p_items) > 100 then raise exception 'Terlalu banyak baris pesanan.'; end if;

  -- Kunci produk dengan urutan tetap supaya dua kasir tidak saling menunggu.
  perform 1 from public.products
    where id in (select (e->>'product_id')::uuid from jsonb_array_elements(p_items) e) order by id for update;

  for it in select * from jsonb_array_elements(p_items) loop
    select * into prod from public.products where id = (it->>'product_id')::uuid and deleted_at is null;
    if not found then raise exception 'Ada produk yang sudah dihapus. Muat ulang halaman kasir.'; end if;
    if not prod.is_available or not exists (select 1 from public.categories c where c.id = prod.category_id and c.is_active and c.deleted_at is null)
      then raise exception '% sedang tidak tersedia.', prod.name; end if;
    if coalesce(it->>'quantity','') !~ '^[0-9]{1,3}$' or (it->>'quantity')::integer not between 1 and 999
      then raise exception 'Jumlah % tidak valid.', prod.name; end if;
    v_qty := (it->>'quantity')::integer;
    v_varian := btrim(coalesce(it->>'variant',''));
    if jsonb_array_length(prod.variants) > 0 then
      select (v->>'price')::numeric into v_harga from jsonb_array_elements(prod.variants) v where v->>'name' = v_varian limit 1;
      if v_harga is null then raise exception 'Pilih varian untuk %.', prod.name; end if;
    else
      v_varian := ''; v_harga := prod.price;
    end if;
    v_line := v_line + 1; v_count := v_count + v_qty; v_sub := v_sub + v_harga * v_qty;
    baris := baris || jsonb_build_object('product_id', prod.id, 'line_no', v_line, 'name', prod.name, 'variant', v_varian,
      'price', v_harga, 'qty', v_qty, 'note', left(btrim(coalesce(it->>'note','')), 200));
  end loop;

  select * into toko from public.store_settings limit 1;
  if v_disc < 0 then raise exception 'Diskon tidak valid.'; end if;
  if v_disc > 0 and not coalesce(toko.discount_enabled, false) then raise exception 'Fitur diskon sedang dimatikan.'; end if;
  if v_disc > floor(v_sub * coalesce(toko.max_discount_percent, 0) / 100) then
    raise exception 'Diskon melebihi batas % persen.', coalesce(toko.max_discount_percent, 0); end if;
  v_total := v_sub - v_disc;
  if p_method = 'tunai' and (p_cash is null or p_cash < v_total) then raise exception 'Uang diterima kurang dari total.'; end if;
  if p_method = 'tunai' and p_cash > 100000000 then raise exception 'Uang diterima tidak wajar. Periksa lagi.'; end if;

  insert into private.trx_counter as c values (v_hari, 1)
    on conflict (hari) do update set terakhir = c.terakhir + 1 returning terakhir into v_no;

  insert into public.transactions (id, trx_number, client_ref, cashier_id, cashier_name, status, payment_method, item_count, subtotal, discount, total, note, completed_at)
  values (v_id, 'BB-' || to_char(v_hari,'YYMMDD') || '-' || lpad(v_no::text, greatest(4, length(v_no::text)), '0'), p_client_ref, kasir.id, kasir.full_name,
    case p_method when 'tunai' then 'selesai' else 'menunggu' end, p_method, v_count, v_sub, v_disc, v_total,
    left(btrim(coalesce(p_note,'')), 300), case p_method when 'tunai' then now() end);

  insert into public.transaction_items (transaction_id, product_id, line_no, product_name, variant_name, unit_price, quantity, line_total, note)
  select v_id, (b->>'product_id')::uuid, (b->>'line_no')::int, b->>'name', b->>'variant', (b->>'price')::numeric, (b->>'qty')::int,
         (b->>'price')::numeric * (b->>'qty')::int, b->>'note'
  from jsonb_array_elements(baris) b;

  insert into public.payments (transaction_id, method, amount, cash_received, change_amount, status, verified_by, verified_at)
  values (v_id, p_method, v_total, case p_method when 'tunai' then p_cash end, case p_method when 'tunai' then p_cash - v_total end,
    case p_method when 'tunai' then 'lunas' else 'menunggu' end,
    case p_method when 'tunai' then kasir.id end, case p_method when 'tunai' then now() end);

  -- Stok hanya berkurang untuk produk yang fitur stoknya dinyalakan.
  for r in
    select p.id, p.name, p.stock, s.q from (select product_id, sum(quantity)::int q from public.transaction_items where transaction_id = v_id group by 1) s
    join public.products p on p.id = s.product_id where p.track_stock order by p.id
  loop
    if r.stock < r.q then raise exception 'Stok % tinggal %.', r.name, r.stock; end if;
    update public.products set stock = stock - r.q where id = r.id;
    insert into public.inventory_movements (product_id, product_name, type, quantity, stock_before, stock_after, reason, transaction_id, created_by)
    values (r.id, r.name, 'penjualan', r.q, r.stock, r.stock - r.q, 'Penjualan', v_id, kasir.id);
  end loop;

  return private.trx_json(v_id);
end $$;

create function public.confirm_qris(p_id uuid, p_reference text) returns jsonb
language plpgsql security definer set search_path = '' as $$
declare t public.transactions; r text := upper(btrim(coalesce(p_reference,'')));
begin
  if not private.is_staff() then raise exception 'Akun tidak aktif atau belum login.'; end if;
  select * into t from public.transactions where id = p_id for update;
  if not found or not (private.is_admin() or t.cashier_id = auth.uid()) then raise exception 'Transaksi tidak ditemukan.'; end if;
  if t.status <> 'menunggu' then raise exception 'Transaksi ini sudah %.', t.status; end if;
  if r !~ '^[A-Z0-9-]{6,40}$' then raise exception 'Isi nomor referensi QRIS (6-40 huruf/angka) dari aplikasi merchant.'; end if;
  if exists (select 1 from public.payments where upper(reference) = r) then raise exception 'Nomor referensi ini sudah dipakai transaksi lain.'; end if;
  update public.payments set status = 'lunas', reference = r, verified_by = auth.uid(), verified_at = now() where transaction_id = p_id;
  update public.transactions set status = 'selesai', completed_at = now() where id = p_id;
  perform private.catat('verifikasi_qris', 'transactions', p_id, jsonb_build_object('nomor', t.trx_number, 'referensi', r));
  return private.trx_json(p_id);
end $$;

create function public.cancel_transaction(p_id uuid, p_reason text) returns jsonb
language plpgsql security definer set search_path = '' as $$
declare t public.transactions; m record; prod public.products; alasan text := btrim(coalesce(p_reason,''));
begin
  if not private.is_staff() then raise exception 'Akun tidak aktif atau belum login.'; end if;
  select * into t from public.transactions where id = p_id for update;
  if not found or not (private.is_admin() or t.cashier_id = auth.uid()) then raise exception 'Transaksi tidak ditemukan.'; end if;
  if t.status = 'batal' then raise exception 'Transaksi ini sudah dibatalkan.'; end if;
  if t.status = 'selesai' and not private.is_admin() then raise exception 'Hanya admin yang boleh membatalkan transaksi selesai.'; end if;
  if char_length(alasan) < 5 then raise exception 'Tulis alasan pembatalan (minimal 5 huruf).'; end if;

  for m in select product_id, quantity from public.inventory_movements where transaction_id = p_id and type = 'penjualan' order by product_id loop
    select * into prod from public.products where id = m.product_id for update;
    update public.products set stock = stock + m.quantity where id = prod.id;
    insert into public.inventory_movements (product_id, product_name, type, quantity, stock_before, stock_after, reason, transaction_id, created_by)
    values (prod.id, prod.name, 'retur', m.quantity, prod.stock, prod.stock + m.quantity, 'Pembatalan ' || t.trx_number, p_id, auth.uid());
  end loop;

  update public.payments set status = case when t.status = 'selesai' then 'dikembalikan' else 'dibatalkan' end where transaction_id = p_id;
  update public.transactions set status = 'batal', cancelled_at = now(), cancelled_by = auth.uid(), cancel_reason = left(alasan, 300) where id = p_id;
  perform private.catat('batal_transaksi', 'transactions', p_id,
    jsonb_build_object('nomor', t.trx_number, 'status_lama', t.status, 'total', t.total, 'alasan', alasan));
  return private.trx_json(p_id);
end $$;

create function public.adjust_stock(p_product uuid, p_type text, p_quantity integer, p_reason text) returns integer
language plpgsql security definer set search_path = '' as $$
declare prod public.products; baru integer;
begin
  if not private.is_admin() then raise exception 'Hanya admin yang boleh mengubah stok.'; end if;
  if p_type is null or p_type not in ('masuk','keluar') then raise exception 'Jenis perubahan stok tidak dikenal.'; end if;
  if p_quantity is null or p_quantity not between 1 and 100000 then raise exception 'Jumlah stok tidak valid.'; end if;
  select * into prod from public.products where id = p_product and deleted_at is null for update;
  if not found then raise exception 'Produk tidak ditemukan.'; end if;
  if not prod.track_stock then raise exception 'Nyalakan dulu fitur stok di produk ini.'; end if;
  baru := prod.stock + case p_type when 'masuk' then p_quantity else -p_quantity end;
  if baru < 0 then raise exception 'Stok % tinggal %.', prod.name, prod.stock; end if;
  update public.products set stock = baru where id = prod.id;
  insert into public.inventory_movements (product_id, product_name, type, quantity, stock_before, stock_after, reason, created_by)
  values (prod.id, prod.name, p_type, p_quantity, prod.stock, baru, left(btrim(coalesce(p_reason,'')), 200), auth.uid());
  return baru;
end $$;

create function public.update_staff(p_id uuid, p_name text, p_role text, p_active boolean) returns void
language plpgsql security definer set search_path = '' as $$
begin
  if not private.is_admin() then raise exception 'Hanya admin yang boleh mengatur pengguna.'; end if;
  if p_role is null or p_role not in ('admin','kasir') then raise exception 'Role tidak dikenal.'; end if;
  if char_length(btrim(coalesce(p_name,''))) not between 2 and 80 then raise exception 'Nama harus 2-80 huruf.'; end if;
  if p_id = auth.uid() and (p_role <> 'admin' or not coalesce(p_active, false)) then
    raise exception 'Kamu tidak bisa menurunkan role atau menonaktifkan akunmu sendiri.'; end if;
  update public.profiles set full_name = btrim(p_name), role = p_role, is_active = coalesce(p_active, false) where id = p_id;
  if not found then raise exception 'Pengguna tidak ditemukan.'; end if;
  perform private.catat('ubah_pengguna', 'profiles', p_id, jsonb_build_object('nama', btrim(p_name), 'role', p_role, 'aktif', p_active));
end $$;

-- Laporan: semua angka dihitung dari transaksi berstatus "selesai".
create function public.sales_report(p_from date, p_to date) returns jsonb
language plpgsql stable security definer set search_path = '' as $$
declare tz constant text := 'Asia/Jakarta'; a timestamptz; b timestamptz; a0 timestamptz; n integer; satuan text; langkah interval; fmt text;
begin
  if not private.is_admin() then raise exception 'Laporan hanya untuk admin.'; end if;
  if p_from is null or p_to is null or p_to < p_from then raise exception 'Rentang tanggal tidak valid.'; end if;
  n := p_to - p_from + 1;
  if n > 1100 then raise exception 'Rentang tanggal maksimal 3 tahun.'; end if;
  a := p_from::timestamp at time zone tz; b := (p_to + 1)::timestamp at time zone tz; a0 := (p_from - n)::timestamp at time zone tz;
  if n = 1 then satuan := 'hour'; langkah := '1 hour'; fmt := 'HH24:00';
  elsif n <= 92 then satuan := 'day'; langkah := '1 day'; fmt := 'YYYY-MM-DD';
  else satuan := 'month'; langkah := '1 month'; fmt := 'YYYY-MM'; end if;
  return (
    with t as materialized (select * from public.transactions where status = 'selesai' and completed_at >= a and completed_at < b),
    i as materialized (select i.* from public.transaction_items i join t on t.id = i.transaction_id),
    s as (select product_id, sum(quantity) qty, sum(line_total) total from i group by 1),
    ember as (select g from generate_series(date_trunc(satuan, p_from::timestamp), p_to::timestamp + case when n = 1 then interval '23 hours' else interval '0' end, langkah) g)
    select jsonb_build_object(
      'satuan', satuan,
      'ringkasan', (select jsonb_build_object('omzet', coalesce(sum(total),0), 'transaksi', count(*), 'rata', coalesce(round(avg(total)),0), 'produk', coalesce(sum(item_count),0), 'diskon', coalesce(sum(discount),0)) from t),
      'sebelumnya', (select jsonb_build_object('omzet', coalesce(sum(total),0), 'transaksi', count(*), 'rata', coalesce(round(avg(total)),0), 'produk', coalesce(sum(item_count),0))
                     from public.transactions where status = 'selesai' and completed_at >= a0 and completed_at < a),
      'grafik', (select coalesce(jsonb_agg(jsonb_build_object('label', to_char(e.g, fmt), 'omzet', coalesce(x.o,0), 'transaksi', coalesce(x.c,0)) order by e.g), '[]'::jsonb)
                 from ember e left join (select date_trunc(satuan, completed_at at time zone tz) g, sum(total) o, count(*) c from t group by 1) x using (g)),
      'terlaris', (select coalesce(jsonb_agg(x order by x.qty desc, x.total desc, x.nama), '[]'::jsonb) from (select p.name nama, s.qty, s.total from s join public.products p on p.id = s.product_id order by 2 desc, 3 desc, 1 limit 10) x),
      'terendah', (select coalesce(jsonb_agg(x order by x.qty, x.nama), '[]'::jsonb) from (select p.name nama, coalesce(s.qty,0) qty, coalesce(s.total,0) total from public.products p left join s on s.product_id = p.id where p.deleted_at is null and p.is_available order by 2, 1 limit 10) x),
      'metode', (select coalesce(jsonb_agg(x order by x.total desc), '[]'::jsonb) from (select payment_method metode, count(*) transaksi, sum(total) total from t group by 1) x))
  );
end $$;

-- ---------------------------------------------------------------------
-- ROW LEVEL SECURITY
-- ---------------------------------------------------------------------
alter table public.profiles enable row level security;
alter table public.categories enable row level security;
alter table public.products enable row level security;
alter table public.transactions enable row level security;
alter table public.transaction_items enable row level security;
alter table public.payments enable row level security;
alter table public.inventory_movements enable row level security;
alter table public.store_settings enable row level security;
alter table public.audit_logs enable row level security;
alter table private.trx_counter enable row level security;

create policy "profil sendiri atau admin" on public.profiles for select to authenticated
  using (id = (select auth.uid()) or (select private.is_admin()));

create policy "menu publik: kategori" on public.categories for select to anon using (is_active and deleted_at is null);
create policy "staf baca kategori"    on public.categories for select to authenticated using ((select private.is_staff()));
create policy "admin tambah kategori" on public.categories for insert to authenticated with check ((select private.is_admin()));
create policy "admin ubah kategori"   on public.categories for update to authenticated using ((select private.is_admin())) with check ((select private.is_admin()));

create policy "menu publik: produk" on public.products for select to anon using (deleted_at is null);
create policy "staf baca produk"    on public.products for select to authenticated using ((select private.is_staff()));
create policy "admin tambah produk" on public.products for insert to authenticated with check ((select private.is_admin()));
create policy "admin ubah produk"   on public.products for update to authenticated using ((select private.is_admin())) with check ((select private.is_admin()));

create policy "info toko publik"      on public.store_settings for select to anon using (true);
create policy "staf baca pengaturan"  on public.store_settings for select to authenticated using ((select private.is_staff()));
create policy "admin ubah pengaturan" on public.store_settings for update to authenticated using ((select private.is_admin())) with check ((select private.is_admin()));

create policy "transaksi sendiri atau admin" on public.transactions for select to authenticated
  using ((select private.is_admin()) or (cashier_id = (select auth.uid()) and (select private.is_staff())));
create policy "item ikut transaksi" on public.transaction_items for select to authenticated
  using (exists (select 1 from public.transactions t where t.id = transaction_id));
create policy "pembayaran ikut transaksi" on public.payments for select to authenticated
  using (exists (select 1 from public.transactions t where t.id = transaction_id));

create policy "admin baca mutasi stok" on public.inventory_movements for select to authenticated using ((select private.is_admin()));
create policy "admin baca audit"       on public.audit_logs for select to authenticated using ((select private.is_admin()));

-- ---------------------------------------------------------------------
-- HAK AKSES (GRANT). Tanpa ini Data API menolak semua permintaan.
-- Transaksi, pembayaran, stok, dan role TIDAK bisa ditulis langsung:
-- hanya lewat fungsi di atas.
-- ---------------------------------------------------------------------
revoke all on all tables in schema public from anon, authenticated;
grant usage on schema public to anon, authenticated, service_role;
grant select (id, name, description, sort_order, is_active, deleted_at) on public.categories to anon;
grant select (id, category_id, name, description, size, price, variants, image_path, art_type, art_color, is_available, is_featured, sort_order, deleted_at) on public.products to anon;
grant select (id, store_name, tagline, address, opening_hours, whatsapp, instagram, maps_url, landing_enabled) on public.store_settings to anon;

grant select on public.profiles, public.categories, public.products, public.store_settings, public.transactions,
  public.transaction_items, public.payments, public.inventory_movements, public.audit_logs to authenticated;
grant insert (name, description, sort_order, is_active), update (name, description, sort_order, is_active, deleted_at) on public.categories to authenticated;
grant insert (category_id, name, description, size, price, variants, image_path, art_type, art_color, is_available, is_featured, track_stock, low_stock, sort_order),
      update (category_id, name, description, size, price, variants, image_path, art_type, art_color, is_available, is_featured, track_stock, low_stock, sort_order, deleted_at)
  on public.products to authenticated;
grant update (store_name, tagline, address, opening_hours, whatsapp, instagram, maps_url, receipt_footer, receipt_width, qris_image_path, discount_enabled, max_discount_percent, landing_enabled)
  on public.store_settings to authenticated;

revoke execute on all functions in schema private from public, anon, authenticated;
grant execute on function private.is_staff(), private.is_admin() to authenticated;
revoke execute on function public.create_transaction(uuid,jsonb,text,numeric,numeric,text), public.confirm_qris(uuid,text),
  public.cancel_transaction(uuid,text), public.adjust_stock(uuid,text,integer,text), public.update_staff(uuid,text,text,boolean),
  public.sales_report(date,date) from public, anon;
grant execute on function public.create_transaction(uuid,jsonb,text,numeric,numeric,text), public.confirm_qris(uuid,text),
  public.cancel_transaction(uuid,text), public.adjust_stock(uuid,text,integer,text), public.update_staff(uuid,text,text,boolean),
  public.sales_report(date,date) to authenticated;

-- ---------------------------------------------------------------------
-- STORAGE: bucket "toko" untuk foto produk dan gambar QRIS
-- ---------------------------------------------------------------------
insert into storage.buckets (id, name, public, file_size_limit, allowed_mime_types)
values ('toko', 'toko', true, 2097152, array['image/jpeg','image/png','image/webp'])
on conflict (id) do update set public = excluded.public, file_size_limit = excluded.file_size_limit, allowed_mime_types = excluded.allowed_mime_types;

create policy "toko: admin lihat"  on storage.objects for select to authenticated using (bucket_id = 'toko' and (select private.is_admin()));
create policy "toko: admin unggah" on storage.objects for insert to authenticated with check (bucket_id = 'toko' and (select private.is_admin()));
create policy "toko: admin hapus"  on storage.objects for delete to authenticated using (bucket_id = 'toko' and (select private.is_admin()));

commit;
-- Beri tahu API supaya langsung mengenali tabel baru.
notify pgrst, 'reload schema';

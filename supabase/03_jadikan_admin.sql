-- Jadikan akunmu ADMIN.
-- 1. Buat dulu akunnya: Supabase > Authentication > Users > Add user.
-- 2. Ganti email dan nama di bawah ini, lalu Run.
update public.profiles
set role = 'admin', is_active = true, full_name = 'NAMA KAMU'
where email = lower('emailkamu@contoh.com')
returning email, full_name, role, is_active;

-- Hasilnya harus 1 baris. Kalau kosong, berarti emailnya salah ketik
-- atau akunnya belum dibuat di langkah 1.

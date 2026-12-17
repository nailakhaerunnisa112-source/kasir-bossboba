<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Mengubah pilihan filter tanggal menjadi tanggal awal dan akhir (WIB). */
class Rentang
{
    public const PILIHAN = [
        'hari' => 'Hari ini', '7hari' => '7 hari terakhir', '30hari' => '30 hari terakhir',
        'bulan' => 'Bulan ini', 'tahun' => 'Tahun ini', 'khusus' => 'Pilih tanggal',
    ];

    public function __construct(public string $pilihan, public Carbon $dari, public Carbon $sampai) {}

    public static function dari(Request $request, string $bawaan = 'hari'): self
    {
        $p = $request->query('rentang', $bawaan);
        $p = is_string($p) && isset(self::PILIHAN[$p]) ? $p : $bawaan;
        $kini = Carbon::now('Asia/Jakarta')->startOfDay();
        $tgl = function (string $nama) use ($request, $kini) {
            $v = $request->query($nama);

            return is_string($v) && Carbon::canBeCreatedFromFormat($v, 'Y-m-d') ? Carbon::createFromFormat('!Y-m-d', $v, 'Asia/Jakarta') : $kini->copy();
        };
        [$a, $b] = match ($p) {
            '7hari' => [$kini->copy()->subDays(6), $kini],
            '30hari' => [$kini->copy()->subDays(29), $kini],
            'bulan' => [$kini->copy()->startOfMonth(), $kini],
            'tahun' => [$kini->copy()->startOfYear(), $kini],
            'khusus' => [$tgl('dari'), $tgl('sampai')],
            default => [$kini->copy(), $kini],
        };

        return $a->gt($b) ? new self($p, $b, $a) : new self($p, $a, $b);
    }

    /** Filter kolom waktu untuk Supabase (disimpan dalam UTC). */
    public function filter(): array
    {
        $f = fn (Carbon $c) => $c->copy()->utc()->format('Y-m-d\TH:i:s\Z');

        return ['gte.'.$f($this->dari), 'lt.'.$f($this->sampai->copy()->addDay())];
    }

    public function label(): string
    {
        return $this->dari->isSameDay($this->sampai)
            ? $this->dari->translatedFormat('j F Y')
            : $this->dari->translatedFormat('j M Y').' – '.$this->sampai->translatedFormat('j M Y');
    }
}

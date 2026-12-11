<?php

if (! function_exists('ribuan')) {
    function ribuan($number, $decimal = 2, $separator = '.')
    {
        if (! is_numeric($number)) {
            return 'N/A';
        }

        // pastikan $decimal integer >= 0
        $decimal = max(0, intval($decimal));

        // casting aman (tetap biarkan tanda minus kalau ada)
        $number = (float) $number;

        // Format dasar: number_format selalu gunakan pemisah ribuan ($separator)
        // dan tanda desimal ',' sesuai format Indonesia.
        $formatted = number_format($number, $decimal, ',', $separator);

        // Jika decimal = 0, number_format mungkin tidak menyertakan koma,
        // jadi cek dulu ada pemisah koma atau tidak
        if (strpos($formatted, ',') === false) {
            return $formatted;
        }

        // Pisahkan bagian integer dan decimal dengan aman
        $parts = explode(',', $formatted, 2);
        $int = $parts[0];
        $dec = isset($parts[1]) ? $parts[1] : '';

        // Hilangkan trailing zero di bagian desimal
        $decTrimmed = rtrim($dec, '0');

        // Jika setelah dipangkas kosong → kembalikan bagian integer saja
        if ($decTrimmed === '') {
            return $int;
        }

        // Jika masih ada angka desimal → gabungkan kembali dengan koma
        return $int.','.$decTrimmed;
    }
}

if (! function_exists('short_number')) {
    function short_number($number, int $precision = 2): string
    {
        // Simpan tanda negatif
        $isNegative = $number < 0;

        // Gunakan nilai absolut untuk perhitungan
        $number = abs($number);

        if ($number < 1000) {
            $result = (string) ribuan($number);

            return $isNegative ? "-$result" : $result;
        }

        // Units
        $units = ['', 'K', 'M', 'B', 'T'];
        if (app()->getLocale() == 'id') {
            $units = ['', 'rb', 'jt', 'M', 'T'];
        }

        $unitIndex = 0;

        while ($number >= 1000 && $unitIndex < count($units) - 1) {
            $number /= 1000;
            $unitIndex++;
        }

        $result = round($number, $precision).$units[$unitIndex];

        return $isNegative ? "-$result" : $result;
    }
}

if (! function_exists('short_number_id')) {
    /**
     * Menyingkat angka dengan format Indonesia (Ribu, Juta, Miliar, Triliun)
     *
     * @param  int|float  $number
     */
    function short_number_id($number, int $precision = 1): string
    {
        if ($number < 1000) {
            return (string) $number;
        }

        $units = ['', 'rb', 'jt', 'M', 'T'];
        $unitIndex = 0;

        while ($number >= 1000 && $unitIndex < count($units) - 1) {
            $number /= 1000;
            $unitIndex++;
        }

        return round($number, $precision).''.$units[$unitIndex];
    }
}

if (! function_exists('calculate_discount_percent')) {
    function calculate_discount_percent($start, $end)
    {
        $percent = 0;
        if ($start > 0) {
            $percent = (($start - $end) / $start) * 100;
        }

        return round($percent, 0);
    }
}

if (! function_exists('calculate_discount')) {
    function calculate_discount($start, $end)
    {
        $discount = 0;
        if ($start > 0) {
            $discount = $start - $end;
        }

        return round($discount, 0);
    }
}

if (! function_exists('formatFileSize')) {
    function formatFileSize($bytes, $decimals = 2)
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
        $factor = floor((strlen($bytes) - 1) / 3);

        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)).' '.$units[$factor];
    }
}

if (! function_exists('terbilang')) {
    function terbilang($number)
    {
        $locale = app()->getLocale() ?? 'id';

        return $locale === 'en'
            ? terbilang_en($number)
            : terbilang_id($number);
    }
}

/* ===============================
 *  INDONESIA
 * =============================== */
if (! function_exists('terbilang_id')) {
    function terbilang_id($number)
    {
        $number = trim($number);

        if ($number < 0) {
            return 'minus '.terbilang_id(abs($number));
        }

        if (strpos($number, '.') !== false) {
            [$integer, $decimal] = explode('.', $number);

            // Hilangkan trailing zero → 50 → 5
            $decimal = rtrim($decimal, '0');

            // Jika setelah dibersihkan ternyata kosong, jangan sebut koma
            if ($decimal === '') {
                return terbilang_id($integer);
            }

            return terbilang_id($integer).' koma '.
                implode(' ', array_map(fn ($d) => terbilang_id($d), str_split($decimal)));
        }

        $words = [
            0 => 'nol', 1 => 'satu', 2 => 'dua', 3 => 'tiga', 4 => 'empat',
            5 => 'lima', 6 => 'enam', 7 => 'tujuh', 8 => 'delapan', 9 => 'sembilan',
            10 => 'sepuluh', 11 => 'sebelas',
        ];

        if ($number < 12) {
            return $words[$number];
        } elseif ($number < 20) {
            return terbilang_id($number - 10).' belas';
        } elseif ($number < 100) {
            return terbilang_id(intval($number / 10)).' puluh'.(($number % 10) ? ' '.terbilang_id($number % 10) : '');
        } elseif ($number < 200) {
            return 'seratus'.(($number - 100) ? ' '.terbilang_id($number - 100) : '');
        } elseif ($number < 1000) {
            return terbilang_id(intval($number / 100)).' ratus'.(($number % 100) ? ' '.terbilang_id($number % 100) : '');
        } elseif ($number < 2000) {
            return 'seribu'.(($number - 1000) ? ' '.terbilang_id($number - 1000) : '');
        } elseif ($number < 1_000_000) {
            return terbilang_id(intval($number / 1000)).' ribu'.(($number % 1000) ? ' '.terbilang_id($number % 1000) : '');
        } elseif ($number < 1_000_000_000) {
            return terbilang_id(intval($number / 1_000_000)).' juta'.(($number % 1_000_000) ? ' '.terbilang_id($number % 1_000_000) : '');
        } elseif ($number < 1_000_000_000_000) {
            return terbilang_id(intval($number / 1_000_000_000)).' miliar'.(($number % 1_000_000_000) ? ' '.terbilang_id($number % 1_000_000_000) : '');
        } elseif ($number < 1_000_000_000_000_000) {
            return terbilang_id(intval($number / 1_000_000_000_000)).' triliun'.(($number % 1_000_000_000_000) ? ' '.terbilang_id($number % 1_000_000_000_000) : '');
        }

        return 'angka terlalu besar';
    }
}

/* ===============================
 *  ENGLISH
 * =============================== */
if (! function_exists('terbilang_en')) {
    function terbilang_en($number)
    {
        $number = trim($number);

        if ($number < 0) {
            return 'minus '.terbilang_en(abs($number));
        }

        if (strpos($number, '.') !== false) {
            [$integer, $decimal] = explode('.', $number);

            // Remove trailing zeros
            $decimal = rtrim($decimal, '0');

            // If empty after trimming → no decimal part
            if ($decimal === '') {
                return terbilang_en($integer);
            }

            return terbilang_en($integer).' point '.
                implode(' ', array_map(fn ($d) => terbilang_en($d), str_split($decimal)));
        }

        $words = [
            0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four',
            5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine',
            10 => 'ten', 11 => 'eleven', 12 => 'twelve', 13 => 'thirteen',
            14 => 'fourteen', 15 => 'fifteen', 16 => 'sixteen', 17 => 'seventeen',
            18 => 'eighteen', 19 => 'nineteen',
        ];

        $tens = [
            2 => 'twenty', 3 => 'thirty', 4 => 'forty', 5 => 'fifty',
            6 => 'sixty', 7 => 'seventy', 8 => 'eighty', 9 => 'ninety',
        ];

        if ($number < 20) {
            return $words[$number];
        } elseif ($number < 100) {
            return $tens[intval($number / 10)].(($number % 10) ? ' '.terbilang_en($number % 10) : '');
        } elseif ($number < 1000) {
            return terbilang_en(intval($number / 100)).' hundred'.(($number % 100) ? ' '.terbilang_en($number % 100) : '');
        } elseif ($number < 1_000_000) {
            return terbilang_en(intval($number / 1000)).' thousand'.(($number % 1000) ? ' '.terbilang_en($number % 1000) : '');
        } elseif ($number < 1_000_000_000) {
            return terbilang_en(intval($number / 1_000_000)).' million'.(($number % 1_000_000) ? ' '.terbilang_en($number % 1_000_000) : '');
        } elseif ($number < 1_000_000_000_000) {
            return terbilang_en(intval($number / 1_000_000_000)).' billion'.(($number % 1_000_000_000) ? ' '.terbilang_en($number % 1_000_000_000) : '');
        } elseif ($number < 1_000_000_000_000_000) {
            return terbilang_en(intval($number / 1_000_000_000_000)).' trillion'.(($number % 1_000_000_000_000) ? ' '.terbilang_en($number % 1_000_000_000_000) : '');
        }

        return 'number too large';
    }
}

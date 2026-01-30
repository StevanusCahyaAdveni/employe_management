<?php

/**
 * Fungsi untuk mengkonversi nomor HP ke format internasional Indonesia (628xxx)
 * 
 * Fungsi ini akan:
 * - Menghapus semua spasi, tanda strip (-), titik (.), dan karakter non-numerik
 * - Mengkonversi berbagai format nomor HP Indonesia ke format 628xxx
 * - Handle format: 08xxx, +62, 62, 0062, (62), dll
 * 
 * @param string $phone Nomor HP yang akan dikonversi
 * @return string Nomor HP dalam format 628xxx atau string kosong jika invalid
 * 
 * @example
 * convertToWhatsAppFormat('0812-3456-7890')  → '6281234567890'
 * convertToWhatsAppFormat('+62 812 3456 7890') → '6281234567890'
 * convertToWhatsAppFormat('62-812-3456-7890')  → '6281234567890'
 * convertToWhatsAppFormat('812 3456 7890')     → '6281234567890'
 */
if (!function_exists('convertToWhatsAppFormat')) {
    function convertToWhatsAppFormat($phone)
    {
        // Return empty jika input kosong
        if (empty($phone)) {
            return '';
        }

        // Hapus semua karakter non-numerik kecuali + di awal
        // Ini akan menghapus spasi, -, ., (, ), dll
        $phone = preg_replace('/[^\d+]/', '', $phone);

        // Hapus tanda + jika ada
        $phone = str_replace('+', '', $phone);

        // Trim whitespace
        $phone = trim($phone);

        // Return empty jika setelah dibersihkan tidak ada angka
        if (empty($phone)) {
            return '';
        }

        // Konversi berbagai format ke 628xxx

        // Format: 0062xxx → 628xxx
        if (substr($phone, 0, 4) === '0062') {
            $phone = '62' . substr($phone, 4);
        }
        // Format: 08xxx → 628xxx
        elseif (substr($phone, 0, 2) === '08') {
            $phone = '62' . substr($phone, 1);
        }
        // Format: 8xxx (tanpa 0 atau 62) → 628xxx
        elseif (substr($phone, 0, 1) === '8' && substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }
        // Format: 62xxx (sudah benar, tidak perlu diubah)
        elseif (substr($phone, 0, 2) === '62') {
            // Already in correct format
        }
        // Format tidak dikenali, coba tambahkan 62 di depan
        else {
            // Jika dimulai dengan angka selain 0, 6, atau 8
            // Asumsikan user lupa menambahkan prefix
            if (preg_match('/^[0-9]/', $phone)) {
                $phone = '62' . ltrim($phone, '0');
            }
        }

        // Validasi: nomor HP Indonesia harus dimulai dengan 628 dan minimal 10 digit setelah 62
        // Format valid: 628xxxxxxxxx (minimal 12 digit total)
        if (substr($phone, 0, 3) !== '628' || strlen($phone) < 12) {
            return '';
        }

        return $phone;
    }
}

/**
 * Fungsi untuk format nomor HP yang sudah dalam format 628xxx ke format display
 * 
 * @param string $phone Nomor HP format 628xxx
 * @param string $style Style format: 'dash', 'space', 'standard'
 * @return string Nomor HP terformat untuk display
 * 
 * @example
 * formatPhoneDisplay('6281234567890', 'dash')     → '62-812-3456-7890'
 * formatPhoneDisplay('6281234567890', 'space')    → '62 812 3456 7890'
 * formatPhoneDisplay('6281234567890', 'standard') → '+62 812-3456-7890'
 */
if (!function_exists('formatPhoneDisplay')) {
    function formatPhoneDisplay($phone, $style = 'standard')
    {
        // Pastikan format 628xxx dulu
        $phone = convertToWhatsAppFormat($phone);

        if (empty($phone)) {
            return '';
        }

        // Extract parts: 62 | 8xx | xxxx | xxxx
        $countryCode = substr($phone, 0, 2);  // 62
        $operator = substr($phone, 2, 3);      // 8xx (812, 813, 851, dll)
        $remaining = substr($phone, 5);        // sisanya

        // Bagi sisanya menjadi 2 part (4 digit + sisanya)
        $part1 = substr($remaining, 0, 4);
        $part2 = substr($remaining, 4);

        switch ($style) {
            case 'dash':
                return $countryCode . '-' . $operator . '-' . $part1 . '-' . $part2;

            case 'space':
                return $countryCode . ' ' . $operator . ' ' . $part1 . ' ' . $part2;

            case 'standard':
            default:
                return '+' . $countryCode . ' ' . $operator . '-' . $part1 . '-' . $part2;
        }
    }
}

/**
 * Fungsi untuk mendapatkan WhatsApp Click to Chat URL
 * 
 * @param string $phone Nomor HP
 * @param string $message Pesan default (opsional)
 * @return string URL WhatsApp
 * 
 * @example
 * getWhatsAppURL('08123456789', 'Halo, saya ingin bertanya')
 * → 'https://wa.me/628123456789?text=Halo%2C%20saya%20ingin%20bertanya'
 */
if (!function_exists('getWhatsAppURL')) {
    function getWhatsAppURL($phone, $message = '')
    {
        $phone = convertToWhatsAppFormat($phone);

        if (empty($phone)) {
            return '#';
        }

        $url = 'https://wa.me/' . $phone;

        if (!empty($message)) {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }
}

/**
 * Fungsi untuk validasi nomor HP Indonesia
 * 
 * @param string $phone Nomor HP yang akan divalidasi
 * @return bool True jika valid, false jika tidak
 */
if (!function_exists('isValidIndonesianPhone')) {
    function isValidIndonesianPhone($phone)
    {
        $converted = convertToWhatsAppFormat($phone);

        // Valid jika hasil konversi tidak kosong dan dimulai dengan 628
        if (empty($converted) || substr($converted, 0, 3) !== '628') {
            return false;
        }

        // Cek panjang (minimal 12 digit: 62 + 8 + minimal 9 digit)
        if (strlen($converted) < 12 || strlen($converted) > 15) {
            return false;
        }

        return true;
    }
}

/**
 * Fungsi untuk mendapatkan operator dari nomor HP
 * 
 * @param string $phone Nomor HP
 * @return string Nama operator (Telkomsel, Indosat, XL, Tri, Smartfren, Axis)
 */
if (!function_exists('getPhoneOperator')) {
    function getPhoneOperator($phone)
    {
        $phone = convertToWhatsAppFormat($phone);

        if (empty($phone)) {
            return 'Unknown';
        }

        // Extract prefix operator (3-4 digit setelah 62)
        $prefix = substr($phone, 2, 4);

        // Telkomsel: 811, 812, 813, 821, 822, 823, 851, 852, 853
        if (in_array(substr($prefix, 0, 3), ['811', '812', '813', '821', '822', '823', '851', '852', '853'])) {
            return 'Telkomsel';
        }

        // Indosat: 814, 815, 816, 855, 856, 857, 858
        if (in_array(substr($prefix, 0, 3), ['814', '815', '816', '855', '856', '857', '858'])) {
            return 'Indosat';
        }

        // XL Axiata: 817, 818, 819, 859, 877, 878
        if (in_array(substr($prefix, 0, 3), ['817', '818', '819', '859', '877', '878'])) {
            return 'XL';
        }

        // Tri: 895, 896, 897, 898, 899
        if (in_array(substr($prefix, 0, 3), ['895', '896', '897', '898', '899'])) {
            return 'Tri';
        }

        // Smartfren: 881, 882, 883, 884, 885, 886, 887, 888, 889
        if (in_array(substr($prefix, 0, 3), ['881', '882', '883', '884', '885', '886', '887', '888', '889'])) {
            return 'Smartfren';
        }

        // Axis: 831, 832, 833, 838
        if (in_array(substr($prefix, 0, 3), ['831', '832', '833', '838'])) {
            return 'Axis';
        }

        return 'Unknown';
    }
}

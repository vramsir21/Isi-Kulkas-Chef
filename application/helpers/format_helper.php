<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('format_title_text'))
{
    function format_title_text($text)
    {
        $cleaned = trim((string)$text);
        if ($cleaned === '')
        {
            return '-';
        }

        return ucwords(strtolower($cleaned));
    }
}

if (!function_exists('format_sentence_text'))
{
    function format_sentence_text($text)
    {
        $cleaned = trim((string)$text);
        if ($cleaned === '')
        {
            return '-';
        }

        return ucfirst(strtolower($cleaned));
    }
}

if (!function_exists('format_qty'))
{
    function format_qty($value)
    {
        $num = (float)$value;
        if (floor($num) == $num)
        {
            return number_format($num, 0, ',', '.');
        }

        return rtrim(rtrim(number_format($num, 2, ',', '.'), '0'), ',');
    }
}

if (!function_exists('format_date_id'))
{
    function format_date_id($date_str)
    {
        if (empty($date_str))
        {
            return '-';
        }

        $timestamp = strtotime($date_str);
        if ($timestamp === false)
        {
            return '-';
        }

        $bulan = array(
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        );

        $d = date('d', $timestamp);
        $m = (int)date('n', $timestamp);
        $y = date('Y', $timestamp);

        return $d . ' ' . $bulan[$m] . ' ' . $y;
    }
}

if (!function_exists('format_unix_id'))
{
    function format_unix_id($unix_time)
    {
        if (empty($unix_time) || !is_numeric($unix_time))
        {
            return '-';
        }

        return date('d/m/Y H:i', (int)$unix_time);
    }
}

if (!function_exists('hitung_hari_kedaluwarsa'))
{
    function hitung_hari_kedaluwarsa($date_str)
    {
        if (empty($date_str))
        {
            return null;
        }

        $today = strtotime(date('Y-m-d'));
        $target = strtotime(date('Y-m-d', strtotime($date_str)));

        if ($target === false)
        {
            return null;
        }

        return (int)round(($target - $today) / 86400);
    }
}

if (!function_exists('status_bahan_badge'))
{
    function status_bahan_badge($stok, $stok_minimum, $tanggal_kedaluwarsa)
    {
        $sisa_hari = hitung_hari_kedaluwarsa($tanggal_kedaluwarsa);
        $stok_val = (float)$stok;
        $min_val = (float)$stok_minimum;

        if ($sisa_hari !== null && $sisa_hari < 0)
        {
            return array(
                'label' => 'Kedaluwarsa (' . abs($sisa_hari) . ' hr lalu)',
                'class' => 'badge-danger',
            );
        }

        if ($sisa_hari !== null && $sisa_hari <= 2)
        {
            $teks = $sisa_hari === 0 ? 'Kedaluwarsa Hari Ini' : 'Segera (' . $sisa_hari . ' hr)';
            return array(
                'label' => $teks,
                'class' => 'badge-warning',
            );
        }

        if ($stok_val <= 0)
        {
            return array(
                'label' => 'Stok Habis',
                'class' => 'badge-danger',
            );
        }

        if ($stok_val <= $min_val)
        {
            return array(
                'label' => 'Stok Menipis',
                'class' => 'badge-warning',
            );
        }

        return array(
            'label' => 'Aman',
            'class' => 'badge-success',
        );
    }
}

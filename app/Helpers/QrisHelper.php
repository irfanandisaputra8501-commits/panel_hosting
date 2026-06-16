<?php

namespace App\Helpers;

class QrisHelper
{
    /**
     * Membangun ulang QRIS dengan standar Tag 26 (Spesifik untuk Dana)
     */
    public static function generateDynamic($staticString, $amount)
    {
        // Data Merchant dari String User
        $merchantInfo = "0011ID.DANA.WWW011893600915394324696702099432469670303UMI";
        $merchantName = "Studio Foto IL.Lens";
        $city = "Kab. Pacitan";
        $postalCode = "63572";
        
        $payload = "000201"; // Payload Indicator
        $payload .= "010211"; // Point of Initiation (Tetapkan 11 untuk Dana Statik)
        
        // Merchant Account Information - DANA (Tag 26)
        $payload .= "26" . str_pad(strlen($merchantInfo), 2, '0', STR_PAD_LEFT) . $merchantInfo;
        
        // Global Information (Tag 51 - Backup)
        $gInfo = "0014ID.CO.QRIS.WWW0215ID10254153958840303UMI";
        $payload .= "51" . str_pad(strlen($gInfo), 2, '0', STR_PAD_LEFT) . $gInfo;

        $payload .= "52045111"; // MCC
        $payload .= "5303360"; // Currency IDR
        
        // Injection Amount (Tag 54)
        $amountStr = (string)round($amount);
        $payload .= "54" . str_pad(strlen($amountStr), 2, '0', STR_PAD_LEFT) . $amountStr;
        
        $payload .= "5802ID"; // Country
        $payload .= "59" . str_pad(strlen($merchantName), 2, '0', STR_PAD_LEFT) . $merchantName;
        $payload .= "60" . str_pad(strlen($city), 2, '0', STR_PAD_LEFT) . $city;
        $payload .= "61" . str_pad(strlen($postalCode), 2, '0', STR_PAD_LEFT) . $postalCode;
        
        $payload .= "6304";
        $payload .= self::crc16($payload);
        
        return $payload;
    }

    private static function crc16($data)
    {
        $crc = 0xFFFF;
        for ($i = 0; $i < strlen($data); $i++) {
            $x = (($crc >> 8) ^ ord($data[$i])) & 0xFF;
            $x ^= $x >> 4;
            $crc = (($crc << 8) ^ ($x << 12) ^ ($x << 5) ^ $x) & 0xFFFF;
        }
        return strtoupper(str_pad(dechex($crc & 0xFFFF), 4, '0', STR_PAD_LEFT));
    }
}

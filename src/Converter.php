<?php

namespace JpYenFormatter;

class Converter
{
    /**
     * 数値を指定された単位に変換する
     */
    public static function convert(int $number, string $unit, ?int $decimals = null): string
    {
        $unitMap = [
            '千'   => 1000,
            '万'   => 10000,
            '百万' => 1000000,
            '億'   => 100000000,
        ];

        if (!isset($unitMap[$unit])) {
            return $number . $unit;
        }

        $value = $number / $unitMap[$unit];

        // デフォルトは、割り切れない場合のみ小数点第一位まで表示
        if ($decimals === null) {
            // 割り切れるかどうかを判定（浮動小数点誤差を考慮）
            $decimals = abs($value - (int)$value) < 0.0001 ? 0 : 1;
        }

        return number_format($value, $decimals) . $unit;
    }
}

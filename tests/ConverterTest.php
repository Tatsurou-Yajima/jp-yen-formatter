<?php

namespace Tests;

use JpYenFormatter\Converter;
use PHPUnit\Framework\TestCase;

class ConverterTest extends TestCase
{
    /**
     * 千単位への変換テスト
     */
    public function test_convert_to_thousand(): void
    {
        $this->assertSame('1千', Converter::convert(1000, '千'));
        $this->assertSame('5千', Converter::convert(5000, '千'));
        $this->assertSame('1.5千', Converter::convert(1500, '千'));
        $this->assertSame('12.3千', Converter::convert(12300, '千'));
        $this->assertSame('12.34千', Converter::convert(12340, '千', 2));
    }

    /**
     * 万単位への変換テスト
     */
    public function test_convert_to_ten_thousand(): void
    {
        $this->assertSame('1万', Converter::convert(10000, '万'));
        $this->assertSame('5万', Converter::convert(50000, '万'));
        $this->assertSame('1.5万', Converter::convert(15000, '万'));
        $this->assertSame('12.3万', Converter::convert(123000, '万'));
        $this->assertSame('12.34万', Converter::convert(123400, '万', 2));
    }

    /**
     * 百万単位への変換テスト
     */
    public function test_convert_to_million(): void
    {
        $this->assertSame('1百万', Converter::convert(1000000, '百万'));
        $this->assertSame('5百万', Converter::convert(5000000, '百万'));
        $this->assertSame('1.5百万', Converter::convert(1500000, '百万'));
        $this->assertSame('12.3百万', Converter::convert(12300000, '百万'));
        $this->assertSame('12.34百万', Converter::convert(12340000, '百万', 2));
    }

    /**
     * 億単位への変換テスト
     */
    public function test_convert_to_hundred_million(): void
    {
        $this->assertSame('1億', Converter::convert(100000000, '億'));
        $this->assertSame('5億', Converter::convert(500000000, '億'));
        $this->assertSame('1.5億', Converter::convert(150000000, '億'));
        $this->assertSame('12.3億', Converter::convert(1230000000, '億'));
        $this->assertSame('12.34億', Converter::convert(1234000000, '億', 2));
    }

    /**
     * 小数点の指定テスト
     */
    public function test_convert_with_decimals(): void
    {
        $this->assertSame('1.23千', Converter::convert(1230, '千', 2));
        $this->assertSame('1.234万', Converter::convert(12340, '万', 3));
        $this->assertSame('1.2345百万', Converter::convert(1234500, '百万', 4));
        $this->assertSame('1.23456億', Converter::convert(123456000, '億', 5));
    }

    /**
     * 未定義の単位のテスト
     */
    public function test_convert_with_undefined_unit(): void
    {
        $this->assertSame('1000円', Converter::convert(1000, '円'));
    }

    /**
     * ゼロのテスト
     */
    public function test_convert_zero(): void
    {
        $this->assertSame('0万', Converter::convert(0, '万'));
        $this->assertSame('0.00万', Converter::convert(0, '万', 2));
    }

    /**
     * デフォルト動作のテスト（割り切れる場合と割り切れない場合）
     */
    public function test_convert_default_behavior(): void
    {
        // 割り切れる場合：小数点なし
        $this->assertSame('2千', Converter::convert(2000, '千'));
        $this->assertSame('3万', Converter::convert(30000, '万'));

        // 割り切れない場合：小数点第一位まで
        $this->assertSame('1.5千', Converter::convert(1500, '千'));
        $this->assertSame('2.3万', Converter::convert(23000, '万'));
        $this->assertSame('1.2百万', Converter::convert(1200000, '百万'));
        $this->assertSame('1.7億', Converter::convert(170000000, '億'));
    }

    /**
     * 大きな数値のテスト
     */
    public function test_convert_large_number(): void
    {
        $this->assertSame('1,000億', Converter::convert(100000000000, '億'));
        $this->assertSame('10,000万', Converter::convert(100000000, '万'));
    }
}

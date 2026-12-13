<?php

namespace Tests\Unit;

use App\Support\AddressNormalizer;
use PHPUnit\Framework\TestCase;

class AddressNormalizerTest extends TestCase
{
    public function test_different_formats_of_the_same_address_share_one_key(): void
    {
        $same = [
            ['1068 Chatsworth St N, Saint Paul, MN 55103', '1068 CHATSWORTH STREET NORTH, St. Paul, MN'],
            ['1068 Chatsworth St N, Saint Paul, MN 55103', '1068 Chatsworth St. N.'],
            ['1068 Chatsworth St N, Saint Paul, MN 55103', '1068 Chatsworth St N MN 55103'],
            ['1068 Chatsworth St N, Saint Paul, MN 55103', "  1068   chatsworth st n,\nSaint Paul "],
            ['123 Main St Apt 4, Minneapolis, MN', '123 Main Street #4, Minneapolis, MN 55401'],
            ['123 Main St, Apt 4, Minneapolis, MN 55401', '123 MAIN ST UNIT 4'],
            ['2814 Lyndale Ave S', '2814 Lyndale Avenue South, Minneapolis, MN 55408'],
        ];

        foreach ($same as [$first, $second]) {
            $this->assertSame(AddressNormalizer::key($first), AddressNormalizer::key($second), "{$first} / {$second}");
        }

        $this->assertSame('1068 chatsworth st n', AddressNormalizer::key('1068 Chatsworth St N, Saint Paul, MN 55103'));
    }

    public function test_different_addresses_never_share_a_key(): void
    {
        $different = [
            ['1068 Chatsworth St N, Saint Paul, MN', '1086 Chatsworth St N, Saint Paul, MN'],
            ['1068 Chatsworth St N', '1068 Chatsworth St S'],
            ['123 Main St Apt 4', '123 Main St Apt 5'],
            ['2814 Lyndale Ave S', '2814 Lyndale Ave N'],
        ];

        foreach ($different as [$first, $second]) {
            $this->assertNotSame(AddressNormalizer::key($first), AddressNormalizer::key($second), "{$first} / {$second}");
        }
    }

    public function test_empty_input_gives_an_empty_key(): void
    {
        $this->assertSame('', AddressNormalizer::key(null));
        $this->assertSame('', AddressNormalizer::key('   '));
        $this->assertSame('', AddressNormalizer::key(' ,, '));
    }

    public function test_clean_collapses_whitespace(): void
    {
        $this->assertSame('1068 Chatsworth St N, Saint Paul, MN 55103', AddressNormalizer::clean("  1068  Chatsworth St N,\n Saint Paul, MN   55103 "));
    }
}

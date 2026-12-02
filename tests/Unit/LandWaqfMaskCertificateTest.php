<?php

namespace Tests\Unit;

use App\Models\LandWaqf;
use PHPUnit\Framework\TestCase;

class LandWaqfMaskCertificateTest extends TestCase
{
    public function test_masks_standard_bpn_six_segment_certificate_number(): void
    {
        $this->assertSame('11.25.**.15.1.*****', LandWaqf::maskCertificateNumber('11.25.01.15.1.00085'));
        $this->assertSame('35.22.**.15.8.*****', LandWaqf::maskCertificateNumber('35.22.01.15.8.00123'));
    }

    public function test_masks_other_delimited_certificate_formats(): void
    {
        $this->assertSame('11.25.**.*****', LandWaqf::maskCertificateNumber('11.25.01.00085'));
        $this->assertSame('11.25.*****', LandWaqf::maskCertificateNumber('11.25.00085'));
        $this->assertSame('HM/*****', LandWaqf::maskCertificateNumber('HM/00123'));
        $this->assertSame('A.H. ***', LandWaqf::maskCertificateNumber('A.H. 276'));
    }

    public function test_masks_labeled_and_plain_certificate_formats(): void
    {
        $this->assertSame('00***, HP', LandWaqf::maskCertificateNumber('00004, HP'));
        $this->assertSame('12** Wakaf,', LandWaqf::maskCertificateNumber('1209 Wakaf,'));
        $this->assertSame('18** HM', LandWaqf::maskCertificateNumber('1821 HM'));
        $this->assertSame('* Wakaf,', LandWaqf::maskCertificateNumber('1 Wakaf,'));
        $this->assertSame('3**', LandWaqf::maskCertificateNumber('344'));
        $this->assertSame('00***', LandWaqf::maskCertificateNumber('00002'));
        $this->assertSame('1234******', LandWaqf::maskCertificateNumber('1234567890'));
    }

    public function test_handles_empty_or_dash_values(): void
    {
        $this->assertSame('-', LandWaqf::maskCertificateNumber(null));
        $this->assertSame('-', LandWaqf::maskCertificateNumber(''));
        $this->assertSame('-', LandWaqf::maskCertificateNumber('-'));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LandWaqf extends Model
{
    protected $connection = 'mysql_no_prefix';
    protected $table = 'vw_wakaf_detail';
    protected $primaryKey = 'ID_WAKAF';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'ID_WAKAF' => 'integer',
        'LUAS' => 'float',
        'TGL_AIW' => 'date',
        'TGL_SERT' => 'date',
        'ISDEL' => 'integer',
        'ISOK' => 'integer',
    ];

    protected $appends = ['nia'];

    public function getNiaAttribute()
    {
        return DB::connection('mysql_no_prefix')
            ->table('wk_wakaf')
            ->where('ID_WAKAF', $this->ID_WAKAF)
            ->value('NIA');
    }

    /**
     * Get masked certificate number for public display.
     */
    public function getMaskedNoSertAttribute(): string
    {
        return self::maskCertificateNumber($this->NO_SERT);
    }

    /**
     * Mask part of a land certificate number with asterisks (*) so the full number is never exposed publicly.
     *
     * Examples:
     * - "11.25.01.15.1.00085" => "11.25.**.15.1.*****"
     * - "11.25.01.00085"      => "11.25.**.*****"
     * - "11.25.00085"         => "11.25.*****"
     * - "HM/00123"            => "HM/*****"
     * - "A.H. 276"            => "A.H. ***"
     * - "00004, HP"           => "00***, HP"
     * - "1209 Wakaf,"         => "12** Wakaf,"
     * - "1821 HM"             => "18** HM"
     * - "344"                 => "3**"
     * - "00002"               => "00***"
     */
    public static function maskCertificateNumber(?string $value): string
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '-') {
            return '-';
        }

        $maskAlnum = static fn (string $part): string => preg_replace('/[A-Za-z0-9]/', '*', $part);

        // 1. Delimited formats (., /, -) such as BPN format: 11.25.01.15.1.00085
        if (preg_match('/[.\/\-]/', $trimmed)) {
            $tokens = preg_split('/([.\/\-])/', $trimmed, -1, PREG_SPLIT_DELIM_CAPTURE);
            $nonEmptySegmentIndices = [];
            for ($i = 0; $i < count($tokens); $i += 2) {
                if (trim($tokens[$i]) !== '') {
                    $nonEmptySegmentIndices[] = $i;
                }
            }

            $segCount = count($nonEmptySegmentIndices);
            if ($segCount >= 2) {
                if ($segCount >= 4) {
                    // Mask 3rd segment (index 2) and last segment, e.g. 11.25.01.15.1.00085 -> 11.25.**.15.1.*****
                    $thirdIdx = $nonEmptySegmentIndices[2];
                    $lastIdx = $nonEmptySegmentIndices[$segCount - 1];
                    $tokens[$thirdIdx] = $maskAlnum($tokens[$thirdIdx]);
                    $tokens[$lastIdx] = $maskAlnum($tokens[$lastIdx]);
                } else {
                    // 2–3 segments: mask last segment (e.g. 11.25.00085 -> 11.25.*****, A.H. 276 -> A.H. ***)
                    $lastIdx = $nonEmptySegmentIndices[$segCount - 1];
                    $tokens[$lastIdx] = $maskAlnum($tokens[$lastIdx]);
                }

                return implode('', $tokens);
            }
        }

        // 2. Multi-word / labeled formats with digits (e.g. "00004, HP", "1209 Wakaf,", "1821 HM")
        if (preg_match('/[\s,]/', $trimmed) && preg_match('/\d/', $trimmed)) {
            return preg_replace_callback('/\d+/', static function (array $matches): string {
                $digits = $matches[0];
                $len = strlen($digits);
                if ($len <= 2) {
                    return str_repeat('*', $len);
                }
                $keep = $len === 3 ? 1 : 2;
                return substr($digits, 0, $keep) . str_repeat('*', $len - $keep);
            }, $trimmed);
        }

        // 3. Single-token fallback (e.g. "344", "00002", "1822", "SHM12345", "1234567890")
        $len = mb_strlen($trimmed);
        if ($len <= 2) {
            return str_repeat('*', $len);
        }
        if ($len === 3) {
            return mb_substr($trimmed, 0, 1) . '**';
        }
        if ($len <= 5) {
            return mb_substr($trimmed, 0, 2) . str_repeat('*', $len - 2);
        }

        $keep = min(4, max(2, (int) floor($len * 0.4)));
        return mb_substr($trimmed, 0, $keep) . str_repeat('*', $len - $keep);
    }
}

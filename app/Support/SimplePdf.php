<?php

namespace App\Support;

class SimplePdf
{
    public static function fromLines(array $lines, string $title = 'Document', array $options = []): string
    {
        $pageWidth = 595;
        $pageHeight = 842;
        $maxLinesPerPage = 52;
        $pages = array_chunk($lines, $maxLinesPerPage);
        if (empty($pages)) {
            $pages = [['']];
        }

        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        $kids = [];
        $fontRegularObject = 3;
        $fontBoldObject = 4;
        $objects[$fontRegularObject] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $objects[$fontBoldObject] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>";

        $image = $options['profile_image'] ?? null;
        $imageObjectId = null;
        $nextObjectId = 5;
        if (is_array($image) && !empty($image['bytes']) && !empty($image['width']) && !empty($image['height'])) {
            $imageObjectId = $nextObjectId++;
            $imageLength = strlen((string) $image['bytes']);
            $imageWidth = (int) $image['width'];
            $imageHeight = (int) $image['height'];
            $objects[$imageObjectId] = "<< /Type /XObject /Subtype /Image /Width {$imageWidth} /Height {$imageHeight} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length {$imageLength} >>\nstream\n{$image['bytes']}\nendstream";
        }

        foreach ($pages as $index => $pageLines) {
            $pageObjectId = $nextObjectId++;
            $contentObjectId = $nextObjectId++;

            $stream = self::buildContentStream($pageLines, $imageObjectId !== null && $index === 0);
            $streamLength = strlen($stream);

            $xObjectPart = $imageObjectId !== null ? " /XObject << /Im1 {$imageObjectId} 0 R >>" : '';
            $objects[$pageObjectId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$pageWidth} {$pageHeight}] /Resources << /Font << /F1 {$fontRegularObject} 0 R /F2 {$fontBoldObject} 0 R >>{$xObjectPart} >> /Contents {$contentObjectId} 0 R >>";
            $objects[$contentObjectId] = "<< /Length {$streamLength} >>\nstream\n{$stream}\nendstream";
            $kids[] = "{$pageObjectId} 0 R";
        }

        $count = count($kids);
        $kidsValue = implode(' ', $kids);
        $objects[2] = "<< /Type /Pages /Kids [ {$kidsValue} ] /Count {$count} >>";

        ksort($objects);
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $offset = $offsets[$i] ?? 0;
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        $safeTitle = self::escapeText($title);
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R /Info << /Title ({$safeTitle}) >> >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private static function buildContentStream(array $lines, bool $hasProfileImage = false): string
    {
        $streamLines = [];
        $y = 804;
        $isJobStyle = isset($lines[0]) && str_starts_with((string) $lines[0], '@@JHEAD@@');
        if ($hasProfileImage && !$isJobStyle) {
            $streamLines[] = 'q 72 0 0 72 485 748 cm /Im1 Do Q';
        }
        foreach ($lines as $line) {
            $line = (string) $line;
            if ($line === '') {
                $y -= 8;
                continue;
            }

            if (str_starts_with($line, '@@DIV@@')) {
                $streamLines[] = sprintf('0.8 w 40 %.2F m 555 %.2F l S', $y, $y);
                $y -= 9;
                continue;
            }

            if (str_starts_with($line, '@@JHEAD@@')) {
                $raw = trim(substr($line, 9));
                $parts = array_map('trim', explode('||', $raw));
                $fullName = $parts[0] ?? '';
                $headline = $parts[1] ?? '';
                $phone = $parts[2] ?? '';
                $email = $parts[3] ?? '';
                $location = $parts[4] ?? '';

                $streamLines[] = '0.88 0.94 0.98 rg 35 660 525 155 re f 0 0 0 rg';
                if ($hasProfileImage) {
                    $streamLines[] = 'q 70 0 0 70 45 730 cm /Im1 Do Q';
                }

                if ($fullName !== '') {
                    $streamLines[] = self::textCommandAt($fullName, 26, true, 780, 150);
                }
                if ($headline !== '') {
                    $streamLines[] = self::textCommandAt($headline, 12, false, 756, 150);
                }

                $streamLines[] = '0.12 0.52 0.67 rg BT /F2 15 Tf 1 0 0 1 385 785 Tm (Contact Info) Tj ET 0 0 0 rg';
                $streamLines[] = '0.70 0.80 0.87 RG 0.8 w 385 779 m 552 779 l S';
                if ($phone !== '') {
                    $streamLines[] = self::textCommandAt('Phone: ' . $phone, 11, false, 764, 390);
                }
                if ($email !== '') {
                    $streamLines[] = self::textCommandAt('Email: ' . $email, 11, false, 744, 390);
                }
                if ($location !== '') {
                    $streamLines[] = self::textCommandAt('Location: ' . $location, 11, false, 724, 390);
                }

                $y = 705;
                continue;
            }

            if (str_starts_with($line, '@@JSM@@')) {
                $text = trim(substr($line, 7));
                $streamLines[] = self::textCommandAt($text, 11, false, $y, 42);
                $y -= 14;
                continue;
            }

            if (str_starts_with($line, '@@JSEC@@')) {
                $text = trim(substr($line, 8));
                $prefix = '';
                if ($text === 'Strengths & Skills') {
                    $prefix = '[*] ';
                } elseif ($text === 'Academics') {
                    $prefix = '[A] ';
                } elseif ($text === 'Experience') {
                    $prefix = '[E] ';
                } elseif ($text === 'Work History') {
                    $prefix = '[W] ';
                } elseif ($text === 'Projects') {
                    $prefix = '[P] ';
                }
                $safe = self::escapeText($prefix . $text);
                $streamLines[] = "0.12 0.52 0.67 rg BT /F2 15 Tf 1 0 0 1 40 {$y} Tm ({$safe}) Tj ET 0 0 0 rg";
                $streamLines[] = sprintf('0.8 w 40 %.2F m 555 %.2F l S', $y - 6, $y - 6);
                $y -= 22;
                continue;
            }

            if (str_starts_with($line, '@@JSKROW@@')) {
                $raw = trim(substr($line, 10));
                $parts = array_map('trim', explode('||', $raw));
                $xMap = [40, 145, 250, 355, 460];
                foreach ($xMap as $i => $x) {
                    $skill = $parts[$i] ?? '';
                    if ($skill === '') {
                        continue;
                    }
                    $streamLines[] = self::textCommandAt('+ ' . $skill, 11, false, $y, $x);
                }
                $y -= 16;
                continue;
            }

            if (str_starts_with($line, '@@JT4H@@') || str_starts_with($line, '@@JT4R@@')) {
                $isHeader = str_starts_with($line, '@@JT4H@@');
                $raw = trim(substr($line, 8));
                $parts = array_map('trim', explode('||', $raw));
                $xMap = [40, 220, 390, 500];
                foreach ($xMap as $i => $x) {
                    $value = $parts[$i] ?? '';
                    if ($value === '') {
                        continue;
                    }
                    $streamLines[] = self::textCommandAt($value, 11, $isHeader, $y, $x);
                }
                if (!$isHeader) {
                    $streamLines[] = sprintf('0.85 0.85 0.85 RG 0.4 w 40 %.2F m 555 %.2F l S', $y - 4, $y - 4);
                }
                $y -= 16;
                continue;
            }

            if (str_starts_with($line, '@@JT3H@@') || str_starts_with($line, '@@JT3R@@')) {
                $isHeader = str_starts_with($line, '@@JT3H@@');
                $raw = trim(substr($line, 8));
                $parts = array_map('trim', explode('||', $raw));
                $xMap = [40, 220, 390];
                foreach ($xMap as $i => $x) {
                    $value = $parts[$i] ?? '';
                    if ($value === '') {
                        continue;
                    }
                    $streamLines[] = self::textCommandAt($value, 11, $isHeader, $y, $x);
                }
                if (!$isHeader) {
                    $streamLines[] = sprintf('0.85 0.85 0.85 RG 0.4 w 40 %.2F m 555 %.2F l S', $y - 4, $y - 4);
                }
                $y -= 16;
                continue;
            }

            if (str_starts_with($line, '@@JBAND@@')) {
                $raw = trim(substr($line, 9));
                $parts = array_map('trim', explode('||', $raw, 2));
                $left = $parts[0] ?? '';
                $right = $parts[1] ?? '';
                $streamLines[] = sprintf('0.93 0.93 0.93 rg 40 %.2F 515 16 re f 0 0 0 rg', $y - 4);
                if ($left !== '') {
                    $streamLines[] = self::textCommandAt($left, 11, true, $y, 44);
                }
                if ($right !== '') {
                    $streamLines[] = self::textCommandRight($right, 11, true, $y, 552);
                }
                $y -= 18;
                continue;
            }

            if (str_starts_with($line, '@@JTXT@@')) {
                $text = trim(substr($line, 8));
                $streamLines[] = self::textCommandAt($text, 11, false, $y, 52);
                $y -= 14;
                continue;
            }

            if (str_starts_with($line, '@@H1@@')) {
                $text = trim(substr($line, 6));
                $streamLines[] = self::textCommand($text, $hasProfileImage ? 22 : 24, true, !$hasProfileImage, $y);
                $y -= 30;
                continue;
            }

            if (str_starts_with($line, '@@SUB@@')) {
                $text = trim(substr($line, 7));
                $streamLines[] = self::textCommand($text, 12, false, !$hasProfileImage, $y);
                $y -= 18;
                continue;
            }

            if (str_starts_with($line, '@@SEC@@')) {
                $text = trim(substr($line, 7));
                $streamLines[] = self::textCommand($text, 14, true, false, $y);
                $y -= 18;
                continue;
            }

            if (str_starts_with($line, '@@PRH@@')) {
                $raw = trim(substr($line, 7));
                $parts = array_map('trim', explode('||', $raw, 2));
                $left = $parts[0] ?? '';
                $right = $parts[1] ?? '';

                if ($left !== '') {
                    $streamLines[] = self::textCommand($left, 12, true, false, $y);
                }
                if ($right !== '') {
                    $streamLines[] = self::textCommandRight($right, 11, false, $y, 555);
                }

                $y -= 16;
                continue;
            }

            if (str_starts_with($line, '@@EDU4@@')) {
                $raw = trim(substr($line, 8));
                $parts = array_map('trim', explode('||', $raw));
                $title = $parts[0] ?? '';
                $institute = $parts[1] ?? '';
                $score = $parts[2] ?? '';
                $date = $parts[3] ?? '';

                if ($title !== '') {
                    $streamLines[] = self::textCommand($title, 11, true, false, $y);
                }
                if ($institute !== '') {
                    $streamLines[] = self::textCommandAt($institute, 11, false, $y, 235);
                }
                if ($score !== '') {
                    $streamLines[] = self::textCommandAt($score, 11, false, $y, 400);
                }
                if ($date !== '') {
                    $streamLines[] = self::textCommandRight($date, 11, false, $y, 555);
                }

                $y -= 16;
                continue;
            }

            if (str_starts_with($line, '@@EXP3@@')) {
                $raw = trim(substr($line, 8));
                $parts = array_map('trim', explode('||', $raw));
                $company = $parts[0] ?? '';
                $designation = $parts[1] ?? '';
                $duration = $parts[2] ?? '';

                if ($company !== '') {
                    $streamLines[] = self::textCommand($company, 11, true, false, $y);
                }
                if ($designation !== '') {
                    $streamLines[] = self::textCommandAt($designation, 11, false, $y, 255);
                }
                if ($duration !== '') {
                    $streamLines[] = self::textCommandRight($duration, 11, false, $y, 555);
                }

                $y -= 16;
                continue;
            }

            if (str_starts_with($line, '@@B@@')) {
                $text = trim(substr($line, 5));
                $streamLines[] = self::textCommand($text, 11, true, false, $y);
                $y -= 14;
                continue;
            }

            $text = str_starts_with($line, '@@TXT@@') ? trim(substr($line, 7)) : $line;
            $streamLines[] = self::textCommand($text, 11, false, false, $y);
            $y -= 14;
        }

        return implode("\n", $streamLines);
    }

    private static function textCommand(string $text, int $size, bool $bold, bool $center, float $y): string
    {
        $font = $bold ? '/F2' : '/F1';
        $safe = self::escapeText($text);
        $x = $center ? self::approxCenteredX($text, $size) : 40;

        return "BT {$font} {$size} Tf 1 0 0 1 {$x} {$y} Tm ({$safe}) Tj ET";
    }

    private static function textCommandRight(string $text, int $size, bool $bold, float $y, int $rightX): string
    {
        $font = $bold ? '/F2' : '/F1';
        $safe = self::escapeText($text);
        $approxTextWidth = (int) round(strlen($text) * $size * 0.48);
        $x = max(40, $rightX - $approxTextWidth);

        return "BT {$font} {$size} Tf 1 0 0 1 {$x} {$y} Tm ({$safe}) Tj ET";
    }

    private static function textCommandAt(string $text, int $size, bool $bold, float $y, int $x): string
    {
        $font = $bold ? '/F2' : '/F1';
        $safe = self::escapeText($text);

        return "BT {$font} {$size} Tf 1 0 0 1 {$x} {$y} Tm ({$safe}) Tj ET";
    }

    private static function approxCenteredX(string $text, int $size): int
    {
        $pageWidth = 595;
        $approxTextWidth = (int) round(strlen($text) * $size * 0.48);
        $x = (int) round(($pageWidth - $approxTextWidth) / 2);

        return max(40, $x);
    }

    private static function escapeText(string $text): string
    {
        return str_replace(
            ["\\", "(", ")"],
            ["\\\\", "\\(", "\\)"],
            $text
        );
    }
}

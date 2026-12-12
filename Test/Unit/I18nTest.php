<?php
declare(strict_types=1);

namespace MageOS\WidgetExamples\Test\Unit;

use PHPUnit\Framework\TestCase;

/**
 * The translation files list the same phrases; en_US keeps them as they are.
 */
class I18nTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private function read(string $locale): array
    {
        $file = dirname(__DIR__, 2) . '/i18n/' . $locale . '.csv';
        $rows = [];
        $handle = fopen($file, 'rb');
        $this->assertNotFalse($handle, $file);
        while (($row = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
            $this->assertCount(2, $row, $locale . ': ' . implode(',', $row));
            [$phrase, $translation] = array_map('strval', $row);
            $this->assertArrayNotHasKey($phrase, $rows, $locale . ': duplicate ' . $phrase);
            $rows[$phrase] = $translation;
        }
        fclose($handle);

        return $rows;
    }

    public function testItalianTranslatesEveryPhraseAndKeepsThePlaceholders(): void
    {
        $english = $this->read('en_US');
        $italian = $this->read('it_IT');

        $this->assertSame(array_keys($english), array_keys($italian));
        foreach ($english as $phrase => $text) {
            $this->assertSame($phrase, $text);
            $this->assertNotSame('', $italian[$phrase], $phrase);
            preg_match_all('/%\d+|<[^>]+>/', $phrase, $expected);
            preg_match_all('/%\d+|<[^>]+>/', $italian[$phrase], $actual);
            $this->assertSame($expected[0], $actual[0], $phrase);
        }
    }
}

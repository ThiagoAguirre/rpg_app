<?php
declare(strict_types=1);

namespace App\Test\TestCase\I18n;

use App\I18n\Languages;
use Cake\TestSuite\TestCase;

class LanguagesTest extends TestCase
{
    public function testSupportedLanguages(): void
    {
        $this->assertTrue(Languages::isSupported('en'));
        $this->assertTrue(Languages::isSupported('pt'));
        $this->assertTrue(Languages::isSupported('es'));
        $this->assertFalse(Languages::isSupported('fr'));
        $this->assertFalse(Languages::isSupported(null));
        $this->assertFalse(Languages::isSupported(''));
    }

    public function testDefaultIsEnglish(): void
    {
        $this->assertSame('en', Languages::DEFAULT);
        $this->assertSame('en', Languages::normalize(null));
        $this->assertSame('en', Languages::normalize('de'));
        $this->assertSame('pt', Languages::normalize('pt'));
    }

    public function testToLocale(): void
    {
        $this->assertSame('en_US', Languages::toLocale('en'));
        $this->assertSame('pt_BR', Languages::toLocale('pt'));
        $this->assertSame('es_ES', Languages::toLocale('es'));
        $this->assertSame('en_US', Languages::toLocale('xx'));
    }

    public function testRoutePattern(): void
    {
        $this->assertSame('en|pt|es', Languages::routePattern());
    }

    public function testSwitchPath(): void
    {
        $this->assertSame('/pt', Languages::switchPath('/en', 'pt'));
        $this->assertSame('/es/login', Languages::switchPath('/pt/login', 'es'));
        $this->assertSame('/en/reset-password/abc', Languages::switchPath('/es/reset-password/abc', 'en'));
        // Paths without a language prefix go to the language root.
        $this->assertSame('/pt', Languages::switchPath('/auth/google/callback', 'pt'));
        // "/english" must not be mistaken for the "en" prefix.
        $this->assertSame('/es', Languages::switchPath('/english', 'es'));
        // Unsupported target falls back to the default language.
        $this->assertSame('/en/login', Languages::switchPath('/pt/login', 'fr'));
    }
}

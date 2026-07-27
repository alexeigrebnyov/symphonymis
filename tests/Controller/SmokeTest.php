<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SmokeTest extends WebTestCase
{
    public function testDashboardRenders(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Медицинская система');
    }

    public function testPatientCreateFormRendersWithCsrfToken(): void
    {
        $client = self::createClient();
        $client->request('GET', '/patients/new');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form input[name="patient[_token]"]');
        self::assertSelectorExists('input[name="patient[medicalRecordNumber]"]');
    }
}

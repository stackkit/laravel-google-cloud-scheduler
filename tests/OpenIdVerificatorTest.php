<?php

namespace Tests;

use Google\Auth\AccessToken;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;

class OpenIdVerificatorTest extends TestCase
{
    #[Test]
    public function it_rejects_a_token_from_the_wrong_service_account()
    {
        // Act
        $response = $this->callWithTokenPayload(['email' => 'attacker@evil.com']);

        // Assert
        $response->assertStatus(500);
        $this->assertStringContainsString('Invalid service account email', $response->content());
    }

    #[Test]
    public function it_accepts_a_token_from_the_correct_service_account()
    {
        // Act
        $response = $this->callWithTokenPayload(['email' => 'scheduler@project.iam.gserviceaccount.com']);

        // Assert
        $response->assertOk();
        $this->assertStringContainsString('The application environment is [testing]', $response->content());
    }

    #[Test]
    #[TestWith([null])]
    #[TestWith([''])]
    public function it_requires_the_service_account_to_be_filled_in(?string $serviceAccount)
    {
        // Arrange
        config(['cloud-scheduler.service_account' => $serviceAccount]);

        // Act
        $response = $this->callWithTokenPayload([]);

        // Assert
        $response->assertStatus(500);
        $this->assertStringContainsString('Missing [cloud-scheduler.service_account] config', $response->content());
    }

    private function callWithTokenPayload(array $payload): TestResponse
    {
        $mock = $this->createMock(AccessToken::class);
        $mock->method('verify')->willReturn($payload);
        $this->app->instance(AccessToken::class, $mock);

        return $this->call(
            'POST',
            '/cloud-scheduler-job',
            server: ['HTTP_AUTHORIZATION' => 'Bearer google-signed-token'],
            content: 'php artisan env'
        );
    }
}

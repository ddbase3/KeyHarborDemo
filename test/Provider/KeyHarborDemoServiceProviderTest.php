<?php declare(strict_types=1);

namespace Base3\KeyHarborDemo\Test\Provider;

use Base3\CredentialFoundation\Api\ICredentialServiceProvider;
use Base3\KeyHarborDemo\Provider\KeyHarborDemoServiceProvider;
use PHPUnit\Framework\TestCase;

final class KeyHarborDemoServiceProviderTest extends TestCase {

	public function testProvidesThreeIndependentServices(): void {
		$provider = new KeyHarborDemoServiceProvider();

		self::assertInstanceOf(ICredentialServiceProvider::class, $provider);
		self::assertSame('keyharbordemoserviceprovider', $provider::getName());
		self::assertSame(
			[
				KeyHarborDemoServiceProvider::SERVICE_PING,
				KeyHarborDemoServiceProvider::SERVICE_ECHO,
				KeyHarborDemoServiceProvider::SERVICE_REPORT
			],
			array_map(
				static fn($service): string => $service->getServiceId(),
				$provider->getServices()
			)
		);
	}
}

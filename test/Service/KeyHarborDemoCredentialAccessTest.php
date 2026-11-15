<?php declare(strict_types=1);

namespace Base3\KeyHarborDemo\Test\Service;

use Base3\CoreFoundation\Accesscontrol\Api\IAccesscontrol;
use Base3\CoreFoundation\Api\IAssetResolver;
use Base3\CoreFoundation\Api\IMvcView;
use Base3\CoreFoundation\Api\IRequest;
use Base3\CoreFoundation\LinkTarget\Api\ILinkTargetService;
use Base3\CoreFoundation\Logger\Api\ILogger;
use Base3\CoreFoundation\Authorization\Api\IAuthorizationService;
use Base3\CoreFoundation\Authorization\Dto\AuthorizationDecision;
use Base3\CredentialFoundation\Api\ICredentialAccess;
use Base3\CredentialFoundation\Dto\CredentialAuthenticationResult;
use Base3\KeyHarborDemo\Display\KeyHarborDemoAdminDisplay;
use Base3\KeyHarborDemo\Provider\KeyHarborDemoServiceProvider;
use PHPUnit\Framework\TestCase;

/**
 * Verifies the current access-control flow used by the demo endpoint.
 */
final class KeyHarborDemoCredentialAccessTest extends TestCase {

	public function testUsesRequestIdentityAndAuthorizesOnlyTheSelectedService(): void {
		$request = $this->createMock(IRequest::class);
		$request->method('get')->willReturnCallback(
			static fn(string $key, mixed $default = null): mixed => $key === 'service_id'
				? KeyHarborDemoServiceProvider::SERVICE_PING
				: $default
		);

		$credentialAccess = $this->createMock(ICredentialAccess::class);
		$credentialAccess->expects(self::once())
			->method('authorizeService')
			->with(KeyHarborDemoServiceProvider::SERVICE_PING)
			->willReturn(CredentialAuthenticationResult::success(
				'credential-id',
				42,
				KeyHarborDemoServiceProvider::SERVICE_PING
			));

		$accesscontrol = $this->createMock(IAccesscontrol::class);
		$accesscontrol->method('getUserId')->willReturn(42);

		$authorization = $this->createMock(IAuthorizationService::class);
		$authorization->method('getDefaultAuthority')->willReturn('ilias');
		$authorization->method('decide')->willReturn(AuthorizationDecision::deny());

		$display = new KeyHarborDemoAdminDisplay(
			$request,
			$this->createStub(IMvcView::class),
			$this->createStub(IAssetResolver::class),
			$this->createStub(ILinkTargetService::class),
			$this->createStub(ILogger::class),
			$authorization,
			$accesscontrol,
			$credentialAccess
		);

		$response = json_decode($display->getOutput('json'), true, 512, JSON_THROW_ON_ERROR);

		self::assertTrue($response['ok']);
		self::assertSame(42, $response['authentication']['user_id']);
		self::assertSame('pong', $response['payload']['message']);
	}
}

<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use LDH\ServiceContainer\ServiceContainer;

class ServiceContainerTest extends TestCase
{
	private ServiceContainer $container;

	public function setUp(): void
	{
		$this->container = new ServiceContainer();
	}

	public function test_can_get_service_array()
	{
		$services = $this->container->getServices();
		$this->assertIsArray($services);
	}
}

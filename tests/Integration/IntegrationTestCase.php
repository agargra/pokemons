<?php

declare(strict_types=1);

namespace App\Tests\Integration;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DependencyInjection\ContainerInterface;

abstract class IntegrationTestCase extends WebTestCase
{
    protected static ?ContainerInterface $container = null;
    protected static ?EntityManagerInterface $entityManager = null;
    private static ?\Doctrine\DBAL\Connection $connection = null;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();

        // Boot kernel once for all tests
        $kernel = static::createKernel();
        $kernel->boot();

        self::$container = $kernel->getContainer();
        self::$entityManager = self::$container->get('doctrine.orm.entity_manager');
        self::$connection = self::$entityManager->getConnection();

        // Create schema once for all tests
        self::createSchema();
    }

    private static function createSchema(): void
    {
        if (!self::$entityManager) {
            return;
        }

        // Get all metadata
        $metadata = self::$entityManager->getMetadataFactory()->getAllMetadata();

        if (!empty($metadata)) {
            $schemaTool = new \Doctrine\ORM\Tools\SchemaTool(self::$entityManager);

            try {
                // Try to drop existing schema
                $schemaTool->dropSchema($metadata);
            } catch (\Exception $e) {
                // Schema might not exist, continue
            }

            // Create fresh schema
            $schemaTool->createSchema($metadata);
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Start transaction for each test
        self::$connection->beginTransaction();
    }

    protected function tearDown(): void
    {
        // Rollback transaction after each test
        if (self::$connection && self::$connection->isTransactionActive()) {
            self::$connection->rollBack();
        }

        // Clear entity manager
        if (self::$entityManager) {
            self::$entityManager->clear();
        }

        parent::tearDown();
    }

    protected function getService(string $serviceId): mixed
    {
        return self::$container->get($serviceId);
    }

    protected function getEntityManager(): EntityManagerInterface
    {
        return self::$entityManager;
    }
}

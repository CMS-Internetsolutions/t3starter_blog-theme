<?php

declare(strict_types=1);

namespace T3starter\T3starterBlogTheme\Tests\Unit\Configuration\Routes;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

final class DemandedPostsYamlTest extends TestCase
{
    public function testPaginationRouteTargetsDemandedPostsPlugin(): void
    {
        $configuration = Yaml::parseFile(dirname(__DIR__, 4) . '/Configuration/Routes/DemandedPosts.yaml');
        $routeEnhancer = $configuration['routeEnhancers']['BlogDemandedPosts'];

        self::assertSame('Blog', $routeEnhancer['extension']);
        self::assertSame('DemandedPosts', $routeEnhancer['plugin']);
        self::assertSame('Post::listByDemand', $routeEnhancer['defaultController']);
        self::assertSame('currentPage', $routeEnhancer['routes'][0]['_arguments']['page']);
    }
}

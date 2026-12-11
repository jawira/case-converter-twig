 <?php declare(strict_types=1);

namespace Jawira\CaseConverterTwigTests;

use Jawira\CaseConverterTwig\CaseConverterExtension;
use PHPUnit\Framework\Attributes\CoversClass;
use Twig\Test\IntegrationTestCase;

/**
 * @see https://twig.symfony.com/doc/3.x/advanced.html#testing-an-extension
 */
#[CoversClass(CaseConverterExtension::class)]
final class ExtensionTest extends IntegrationTestCase
{
  protected function getExtensions(): array
  {
    return [new CaseConverterExtension()];
  }

  protected static function getFixturesDirectory(): string
  {
    return __DIR__ . '/Fixtures/';
  }
}

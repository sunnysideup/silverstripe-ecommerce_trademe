<?php

declare(strict_types=1);

namespace Sunnysideup\EcommerceTrademe\Tasks;

use SilverStripe\Core\Environment;
use SilverStripe\Dev\BuildTask;
use SilverStripe\PolyExecution\PolyOutput;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use SilverStripe\ORM\DB;

/**
 * create CSV for TradeMe.
 */
class ResetTradeMeTask extends BuildTask
{
    /**
     * @var bool
     * @config
     */
    private static bool $is_enabled = false;

    /**
     * @inherit
     */
    protected string $title = 'Reset All TradeMe Details';

    /**
     * @inherit
     */
    protected static string $description = '';

    /**
     * @var bool
     */
    protected $debug = false;

    protected function execute(InputInterface $input, PolyOutput $output): int
    {
        Environment::increaseTimeLimitTo(600);
        foreach (['', '_Live'] as $extension) {
            DB::query('Update "Product' . $extension . '" SET ShowOnTradeMe = \'follow category\' WHERE ShowOnTradeMe !== \'always\' AND AlwaysShowOnTradeMe <> 1;');
        }

        return Command::SUCCESS;
    }
}

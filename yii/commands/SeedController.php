<?php
/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\commands;

use app\apps\Application\UseCase\Seed\MenuSeedUseCase;
use yii\console\Controller;
use yii\console\ExitCode;

class SeedController extends Controller
{
    public function __construct($id, $module, private readonly MenuSeedUseCase $menuSeedUseCase)
    {
        parent::__construct($id, $module);
    }

    /**
     * This command echoes what you have entered as the message.
     * @return int Exit code
     */
    public function actionIndex()
    {
        ($this->menuSeedUseCase)();

        return ExitCode::OK;
    }
}

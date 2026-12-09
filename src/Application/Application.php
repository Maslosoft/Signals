<?php

/**
 * Wireless Cross-Component Communication
 *
 * This software package is licensed under `AGPL-3.0-only, proprietary` license[s].
 *
 * @package maslosoft/signals
 * @license AGPL-3.0-only, proprietary
 *
 * @copyright Copyright (c) Peter Maselkowski <pmaselkowski@gmail.com>
 * @link https://maslosoft.com/signals/
 */

namespace Maslosoft\Signals\Application;

use Maslosoft\Signals\Application\Commands\BuildCommand;
use Maslosoft\Signals\Application\Commands\PreviewCommand;
use Maslosoft\Signals\Signal;
use Symfony\Component\Console\Application as ConsoleApplication;
use function method_exists;

/**
 * SignalsApplication
 *
 * @author Piotr Maselkowski <pmaselkowski at gmail.com>
 * @codeCoverageIgnore
 */
class Application extends ConsoleApplication
{

	public const Logo = <<<LOGO
   _____ _                   __
  / ___/(_)___ _____  ____ _/ /____
  \__ \/ / __ `/ __ \/ __ `/ / ___/
 ___/ / / /_/ / / / / /_/ / (__  )
/____/_/\__, /_/ /_/\__,_/_/____/
       /____/

LOGO;

	public function __construct()
	{
		parent::__construct('Signals', (new Signal)->getVersion());
        $commands = [
            new BuildCommand(),
            new PreviewCommand()
        ];

        // Provide compatibility with older and newer Symfony console API
        if(method_exists($this, 'add'))
        {
            foreach($commands as $command)
            {
                $this->add($command);
            }
        }
        elseif(method_exists($this, 'addCommand'))
        {
            foreach($commands as $command)
            {
                $this->addCommand($command);
            }
        }
	}

	public function getHelp(): string
	{
		return self::Logo . parent::getHelp();
	}

}

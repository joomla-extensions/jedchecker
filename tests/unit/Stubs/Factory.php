<?php

/**
 * @package    Joomla.JEDChecker
 *
 * @copyright  Copyright (C) 2026 Open Source Matters, Inc. All rights reserved.
 *
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Joomla\CMS;

/**
 * Minimal test stub of Joomla's Factory for request input access.
 */
class Factory
{
    private static array $input = [];

    public static function getApplication(): object
    {
        return new class () {
            public function getInput(): object
            {
                return Factory::getInput();
            }
        };
    }

    public static function getInput(): object
    {
        return new class (self::$input) {
            public function __construct(private array $values)
            {
            }

            public function exists(string $name): bool
            {
                return \array_key_exists($name, $this->values);
            }
        };
    }

    public static function setInput(array $input): void
    {
        self::$input = $input;
    }
}

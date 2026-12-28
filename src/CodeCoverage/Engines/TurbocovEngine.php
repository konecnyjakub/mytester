<?php
declare(strict_types=1);

namespace MyTester\CodeCoverage\Engines;

use MyTester\CodeCoverage\ICodeCoverageEngine;
use turbocov\CannotCollectException;
use function turbocov\{ensure_can_collect, get_executable_lines, start, stop};

/**
 * Turbocov engine for code coverage collector
 * Requires PHP extension turbocov
 *
 * @author Jakub Konečný
 */
final class TurbocovEngine implements ICodeCoverageEngine
{
    public function getName(): string
    {
        return "turbocov";
    }

    public function isAvailable(): bool
    {
        if (!extension_loaded("turbocov")) {
            return false;
        }
        try {
            ensure_can_collect();
            return true;
        } catch (CannotCollectException) {
            return false;
        }
    }

    public function start(): void
    {
        start();
    }

    public function collect(): array
    {
        $executed = stop();
        /** @var list<string> $files */
        $files = array_filter(array_keys($executed), file_exists(...));
        if ($files === []) {
            return [];
        }
        $executable = get_executable_lines($files);
        $result = [];
        foreach ($files as $file) {
            $result[$file] = array_replace($executable[$file] ?? [], $executed[$file]);
        }
        return $result;
    }
}

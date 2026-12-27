<?php
declare(strict_types=1);

namespace MyTester\ResultsFormatters;

use MyTester\Job;
use MyTester\JobResult;
use MyTester\TestCase;
use ReflectionFunction;

/**
 * GitHub Actions results formatter for Tester
 * Outputs assertion failures and warnings as annotations
 * @see https://docs.github.com/en/actions/reference/workflows-and-actions/workflow-commands
 *
 * @author Jakub Konečný
 */
final class GitHubActions extends AbstractResultsFormatter
{
    public function render(): string
    {
        ob_start();
        echo "\n";
        foreach ($this->testSuites as $testSuite) {
            foreach ($testSuite->jobs as $job) {
                switch ($job->result) {
                    case JobResult::FAILED:
                        printf(
                            "::error file=%s,line=%d,title=%s::%s\n",
                            $this->getFileName($job),
                            $this->getLine($job),
                            $this->escapeProperty($job->nameWithDataSet) . " failed",
                            $this->escapeData($job->output)
                        );
                        break;
                    case JobResult::WARNING:
                        printf(
                            "::warning file=%s,line=%d,title=%s::%s\n",
                            $this->getFileName($job),
                            $this->getLine($job),
                            $this->escapeProperty($job->nameWithDataSet) . " passed with warning",
                            $this->escapeData($job->output)
                        );
                        break;
                    case JobResult::SKIPPED:
                        $message = "::warning file=%s,line=%d,title=%s";
                        $params = [
                            $this->getFileName($job),
                            $this->getLine($job),
                            "Skipped " . $this->escapeProperty($job->nameWithDataSet),
                        ];
                        if (is_string($job->skip)) {
                            $message .= "::%s";
                            $params[] = $this->escapeData($job->skip);
                        }
                        printf($message . "\n", ...$params);
                        break;
                }
            }
        }
        return (string) ob_get_clean();
    }

    private function getFileName(Job $job): string
    {
        $rm = $job->getCallbackReflection();
        /** @var TestCase|null $testCase */
        $testCase = ($rm !== null && $rm->getClosureThis() !== null) ? $rm->getClosureThis() : null;
        if (!$testCase instanceof TestCase) {
            return "";
        }
        /** @var ReflectionFunction $rm */
        $fileName = (string) $rm->getFileName();
        $basePath = getenv("GITHUB_WORKSPACE");
        if (!is_string($basePath)) {
            $basePath = (string) getcwd();
        }
        $basePath = rtrim(str_replace(['\\', "/"], "/", $basePath), "/") . "/";
        if (str_starts_with($fileName, $basePath)) {
            return substr($fileName, strlen($basePath));
        }
        return $this->escapeProperty($fileName);
    }

    private function getLine(Job $job): int
    {
        $rm = $job->getCallbackReflection();
        /** @var TestCase|null $testCase */
        $testCase = ($rm !== null && $rm->getClosureThis() !== null) ? $rm->getClosureThis() : null;
        if (!$testCase instanceof TestCase) {
            return 1;
        }
        /** @var ReflectionFunction $rm */
        return (int) $rm->getStartLine();
    }

    private function escapeProperty(string $text): string
    {
        return str_replace(
            ["%", "\r", "\n", ":", ",",],
            ["%25", "%09", "%0A", "%3A", "%2C",],
            $text
        );
    }

    private function escapeData(string $text): string
    {
        return str_replace(
            ["%", "\r", "\n",],
            ["%25", "%09", "%0A",],
            $text
        );
    }
}

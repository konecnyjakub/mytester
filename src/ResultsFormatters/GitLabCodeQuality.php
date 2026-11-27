<?php
declare(strict_types=1);

namespace MyTester\ResultsFormatters;

use MyTester\Events\DeprecationTriggered;
use MyTester\Events\TestFinishedWithoutAssertions;
use MyTester\Events\TestIncomplete;
use MyTester\TestCase;
use ReflectionFunction;

/**
 * GitLab Code Quality results formatter for Tester
 * Outputs issues in tests into a file
 * @see https://docs.gitlab.com/ci/testing/code_quality/
 *
 * @author Jakub Konečný
 */
final class GitLabCodeQuality extends AbstractResultsFormatter
{
    /**
     * @var list<object>
     */
    private array $issues = [];

    public function __construct()
    {
        $this->baseFileName = "gl-code-quality-mytester.json";
    }

    public static function getSubscribedEvents(): iterable
    {
        return [
            DeprecationTriggered::class => [
                ["reportDeprecation",],
            ],
            TestFinishedWithoutAssertions::class => [
                ["reportTestWithoutAssertions",],
            ],
            TestIncomplete::class => [
                ["reportTestIncomplete",],
            ],
        ];
    }

    private function getFileName(string $fileName): string
    {
        return str_replace((string) getcwd() . DIRECTORY_SEPARATOR, "", (string) realpath($fileName));
    }

    private function getFingerprint(string $fileName, string $methodName, string $checkName): string
    {
        return sha1($this->getFileName($fileName) . $methodName . $checkName);
    }

    public function reportDeprecation(DeprecationTriggered $event): void
    {
        $rm = $event->source?->getCallbackReflection();
        /** @var TestCase|null $testCase */
        $testCase = ($rm !== null && $rm->getClosureThis() !== null) ? $rm->getClosureThis() : null;
        if (!$testCase instanceof TestCase) {
            return;
        }
        /** @var ReflectionFunction $rm */
        $this->issues[] = (object) [
            "check_name" => "deprecated",
            "description" => $event->message,
            "fingerprint" => $this->getFingerprint($event->fileName, $rm->getName(), "deprecated"),
            "location" => (object) [
                "path" => $this->getFileName($event->fileName),
                "lines" => (object) [
                    "begin" => $event->fileLine,
                ],
            ],
            "severity" => "minor",
        ];
    }

    public function reportTestWithoutAssertions(TestFinishedWithoutAssertions $event): void
    {
        $rm = $event->test->getCallbackReflection();
        /** @var TestCase|null $testCase */
        $testCase = ($rm !== null && $rm->getClosureThis() !== null) ? $rm->getClosureThis() : null;
        if (!$testCase instanceof TestCase) {
            return;
        }
        /** @var ReflectionFunction $rm */
        $this->issues[] = (object) [
            "check_name" => "test_no_assertions",
            "description" => "Test executed no assertions. A test without assertions does not verify any behavior.",
            "fingerprint" => $this->getFingerprint((string) $rm->getFileName(), $rm->getName(), "test_no_assertions"),
            "location" => (object) [
                "path" => $this->getFileName((string) $rm->getFileName()),
                "lines" => (object) [
                    "begin" => $rm->getStartLine(),
                ],
            ],
            "severity" => "major",
        ];
    }

    public function reportTestIncomplete(TestIncomplete $event): void
    {
        $rm = $event->test->getCallbackReflection();
        /** @var TestCase|null $testCase */
        $testCase = ($rm !== null && $rm->getClosureThis() !== null) ? $rm->getClosureThis() : null;
        if (!$testCase instanceof TestCase) {
            return;
        }
        /** @var ReflectionFunction $rm */
        $this->issues[] = (object) [
            "check_name" => "test_incomplete",
            "description" => "Test is not completed.",
            "fingerprint" => $this->getFingerprint((string) $rm->getFileName(), $rm->getName(), "test_incomplete"),
            "location" => (object) [
                "path" => $this->getFileName((string) $rm->getFileName()),
                "lines" => (object) [
                    "begin" => $rm->getStartLine(),
                ],
            ],
            "severity" => "major",
        ];
    }

    public function setOutputFileName(string $baseFileName): void
    {
        $this->baseFileName = $baseFileName;
    }

    public function render(): string
    {
        return (string) json_encode($this->issues, JSON_UNESCAPED_SLASHES);
    }
}

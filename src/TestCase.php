<?php
declare(strict_types=1);

namespace MyTester;

use MyTester\Annotations\Reader;
use Psr\EventDispatcher\EventDispatcherInterface;
use ReflectionClass;
use ReflectionMethod;

/**
 * One test suite
 *
 * @author Jakub Konečný
 * @property-read Job[] $jobs @internal
 */
abstract class TestCase
{
    use \Nette\SmartObject;
    use TAssertions;

    /** @deprecated */
    protected const string METHOD_PATTERN = '#^test[A-Z0-9_]#';

    /** @internal */
    public const string ANNOTATION_TEST = "test";
    /** @internal */
    public const string ANNOTATION_TEST_SUITE = "testSuite";
    /** @internal */
    public const string ANNOTATION_IGNORE_DEPRECATIONS = "ignoreDeprecations";
    /** @internal */
    public const string ANNOTATION_NO_ASSERTIONS = "noAssertions";
    /** @internal */
    public const string ANNOTATION_FLAKY_TEST = "flakyTest";
    /** @internal */
    public const string ANNOTATION_REPEAT_TEST = "repeat";

    protected ISkipChecker $skipChecker;
    protected IDataProvider $dataProvider;
    protected Reader $annotationsReader;

    /** @var Job[] */
    private array $jobs = [];

    private EventDispatcherInterface $eventDispatcher;

    public function __construct()
    {
        $this->annotationsReader = Reader::create();
        $this->skipChecker = new AnnotationsSkipChecker($this->annotationsReader);
        $this->dataProvider = new AnnotationsDataProvider($this->annotationsReader);
    }

    /**
     * @internal
     */
    final protected function getEventDispatcher(): EventDispatcherInterface
    {
        return $this->eventDispatcher;
    }

    /**
     * @internal
     */
    final public function setEventDispatcher(EventDispatcherInterface $eventDispatcher): void
    {
        $this->eventDispatcher = $eventDispatcher;
    }

    /**
     * Get list of test methods in current test suite
     *
     * @return string[]
     */
    protected function getTestMethodsNames(): array
    {
        $r = new ReflectionClass(static::class);
        return array_values(
            array_map(
                static fn (ReflectionMethod $rm) => $rm->getName(),
                array_filter(
                    $r->getMethods(ReflectionMethod::IS_PUBLIC),
                    fn (ReflectionMethod $rm) => str_starts_with($rm->getName(), "test") ||
                        $this->annotationsReader->hasAnnotation(static::ANNOTATION_TEST, static::class, $rm->getName())
                )
            )
        );
    }

    /**
     * Get list of callbacks that should be called after a job finishes
     *
     * @deprecated
     * @return callable[]
     */
    protected function getJobAfterExecuteCallbacks(string $methodName): array
    {
        return [];
    }

    /**
     * @internal
     */
    public function shouldCheckAssertions(string $methodName): bool
    {
        return !$this->annotationsReader->hasAnnotation(static::ANNOTATION_NO_ASSERTIONS, static::class) &&
            !$this->annotationsReader->hasAnnotation(
                static::ANNOTATION_NO_ASSERTIONS,
                static::class,
                $methodName
            );
    }

    protected function shouldReportDeprecations(string $methodName): bool
    {
        $reportDeprecationsClass = !$this->annotationsReader->hasAnnotation(
            static::ANNOTATION_IGNORE_DEPRECATIONS,
            static::class
        );
        $reportDeprecationsMethod = !$this->annotationsReader->hasAnnotation(
            static::ANNOTATION_IGNORE_DEPRECATIONS,
            static::class,
            $methodName
        );
        return $reportDeprecationsClass && $reportDeprecationsMethod;
    }

    protected function shouldSkip(string $methodName): bool|string
    {
        return $this->skipChecker->shouldSkip(static::class, $methodName);
    }

    protected function getMaxRetries(string $methodName): int
    {
        $value = $this->annotationsReader->getAnnotation(static::ANNOTATION_FLAKY_TEST, static::class, $methodName);
        if (is_int($value)) {
            return $value;
        }
        $value = $this->annotationsReader->getAnnotation(static::ANNOTATION_REPEAT_TEST, static::class, $methodName);
        if (is_int($value)) {
            return $value;
        }
        return 0;
    }

    protected function getRetryStrategy(string $methodName): ?RetryStrategy
    {
        if ($this->annotationsReader->hasAnnotation(static::ANNOTATION_FLAKY_TEST, static::class, $methodName)) {
            return new UntilSuccessRetryStrategy();
        } elseif ($this->annotationsReader->hasAnnotation(static::ANNOTATION_REPEAT_TEST, static::class, $methodName)) {
            return new UntilFailureRetryStrategy();
        }
        return null;
    }

    /**
     * Get list of jobs with parameters for current test suite
     *
     * @return Job[]
     */
    protected function getJobs(): array
    {
        if (count($this->jobs) === 0) {
            $methods = $this->getTestMethodsNames();
            foreach ($methods as $method) {
                /** @var callable $callback */
                $callback = [$this, $method];
                $job = [
                    "name" => $this->getJobName(static::class, $method),
                    "callback" => $callback,
                    "params" => [],
                    "skip" => $this->shouldSkip($method),
                    "onAfterExecute" => $this->getJobAfterExecuteCallbacks($method), // @phpstan-ignore method.deprecated
                    "dataSetName" => "",
                    "reportDeprecations" => $this->shouldReportDeprecations($method),
                    "maxRetries" => $this->getMaxRetries($method),
                    "retryStrategy" => $this->getRetryStrategy($method),
                ];

                $requiredParameters = (new ReflectionMethod($this, $method))->getNumberOfParameters();
                if ($requiredParameters === 0) {
                    $this->jobs[] = new Job(... $job);
                    continue;
                }

                $data = $this->dataProvider->getData($this, $method);
                if (!is_array($data)) {
                    $data = iterator_to_array($data);
                }
                if (count($data) === 0) {
                    $job["skip"] = "Method requires at least 1 parameter but data provider does not provide any.";
                    $this->jobs[] = new Job(... $job);
                    continue;
                }

                foreach ($data as $dataSetName => $value) {
                    if (!is_array($value) || count($value) < $requiredParameters) {
                        $job["skip"] = sprintf(
                            "Method requires at least %d parameter(s) but data provider provides only %d.",
                            $requiredParameters,
                            is_array($value) ? count($value) : 0
                        );
                        $this->jobs[] = new Job(... $job);
                        $job["params"] = [];
                        break;
                    } else {
                        $job["params"] = $value;
                    }
                    if (is_string($dataSetName)) {
                        $job["dataSetName"] = $dataSetName;
                    }
                    $this->jobs[] = new Job(... $job);
                    $job["params"] = [];
                    $job["dataSetName"] = "";
                }
            }
        }

        foreach ($this->jobs as $job) {
            $job->setEventDispatcher($this->eventDispatcher);
        }

        return $this->jobs;
    }

    /**
     * Get name of a test suite
     *
     * @param class-string|object $class
     * @internal
     */
    public function getSuiteName(string|object|null $class = null): string
    {
        $class = $class ?? static::class;
        /** @var string|null $annotation */
        $annotation = $this->annotationsReader->getAnnotation(static::ANNOTATION_TEST_SUITE, $class);
        if ($annotation !== null) {
            return $annotation;
        }
        return is_object($class) ? get_class($class) : $class;
    }

    /**
     * Get name for a job
     *
     * @param class-string|object $class
     */
    protected function getJobName(string|object $class, string $method): string
    {
        $annotation = $this->annotationsReader->getAnnotation(static::ANNOTATION_TEST, $class, $method);
        /** @var string|null $annotation */
        if ($annotation !== null) {
            return $annotation;
        }
        return $this->getSuiteName($class) . "::" . $method;
    }

    /**
     * Called at start of the suite
     *
     * @deprecated This method will not be run automatically in the next major version
     */
    public function startUp(): void
    {
    }

    /**
     * Called at end of the suite
     *
     * @deprecated This method will not be run automatically in the next major version
     */
    public function shutDown(): void
    {
    }

    /**
     * Called before each job
     *
     * @deprecated This method will not be run automatically in the next major version
     */
    public function setUp(): void
    {
    }

    /**
     * Called after each job
     *
     * @deprecated This method will not be run automatically in the next major version
     */
    public function tearDown(): void
    {
    }

    /**
     * Interrupts the job's run, it is reported as passed with warning
     */
    protected function markTestIncomplete(string $message = ""): void
    {
        throw new IncompleteTestException($message);
    }

    /**
     * Interrupts the job's run, it is reported as skipped
     */
    protected function markTestSkipped(string $message = ""): void
    {
        throw new SkippedTestException($message);
    }

    protected function runJob(Job $job): string
    {
        $this->resetCounter();
        if ($job->skip === false) {
            $this->eventDispatcher->dispatch(new Events\TestStarted($job));
        }
        $job->execute();
        if ($job->skip === false) {
            $this->eventDispatcher->dispatch(new Events\TestFinished($job));
        }
        $this->eventDispatcher->dispatch(match ($job->result) {
            JobResult::PASSED => new Events\TestPassed($job),
            JobResult::WARNING => new Events\TestPassedWithWarning($job),
            JobResult::FAILED => new Events\TestFailed($job),
            JobResult::SKIPPED => new Events\TestSkipped($job),
        });
        $this->resetCounter();
        return $job->result->output();
    }

    /**
     * Runs the test suite
     */
    public function run(): bool
    {
        $this->eventDispatcher->dispatch(new Events\TestSuiteStarted($this));
        $jobs = $this->getJobs();
        $passed = true;
        foreach ($jobs as $job) {
            $this->runJob($job);
            $passed = $passed && $job->result !== JobResult::FAILED;
        }
        $this->eventDispatcher->dispatch(new Events\TestSuiteFinished($this));
        return $passed;
    }
}

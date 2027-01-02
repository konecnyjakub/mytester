My Tester
=========

[![Total Downloads](https://poser.pugx.org/konecnyjakub/mytester/downloads)](https://packagist.org/packages/konecnyjakub/mytester) [![Latest Stable Version](https://poser.pugx.org/konecnyjakub/mytester/v/stable)](https://gitlab.com/konecnyjakub/mytester/-/releases) [![build status](https://gitlab.com/konecnyjakub/mytester/badges/master/pipeline.svg?ignore_skipped=true)](https://gitlab.com/konecnyjakub/mytester/-/commits/master) [![coverage report](https://gitlab.com/konecnyjakub/mytester/badges/master/coverage.svg)](https://gitlab.com/konecnyjakub/mytester/-/commits/master) [![License](https://poser.pugx.org/konecnyjakub/mytester/license)](https://gitlab.com/konecnyjakub/mytester/-/blob/master/LICENSE.md)

My Tester is an adaptable and extensible testing framework for PHP. It requires PHP 8.4 or later and Composer 2.2 or later.

Installation
------------

The best way to install My Tester is via Composer. Just add konecnyjakub/mytester to your (dev) dependencies.

Quick start
-----------

Setup PSR-4 autoload for *tests* and enable optimized autoloader in your project's *composer.json*:

```json
    "autoload-dev": {
        "psr-4": {
            "App\\": "tests/"
        }
    },
    "config": {
        "optimize-autoloader": true
    }
```

Create file SomethingTest.php in folder *tests* in your project:

```php
<?php
declare(strict_types=1);

final class SomethingTest extends MyTester\TestCase
{
    public function testA(): void
    {
        $actual = someCall();
        $text = anotherCall();
        $this->assertSame("abc", $actual);
        $this->assertSame("def", $text);
    }
}
```

Update Composer's autoloader:

```bash
composer dump-autoload
```

Or if you do not want to set up and update Composer's autoloader, just add *nette/robot-loader* to your (dev) dependencies:

```bash
composer require nette/robot-loader --dev
```

Run script mytester:

```bash
./vendor/bin/mytester
```

By default, My Tester reports total number of tests run; number of tests that passed, passed with warnings, failed or were skipped and the time it took to run all tests. If any tests failed or were skipped, the reason for it is shown. If PHP extension turbocov, pcov or xdebug is enabled, it also reports % of source code that is covered by your tests.

Usage
-----

### Test Case

My Tester uses object-oriented style to define tests. Your classes with tests have to extend MyTester\TestCase. All its public methods which name starts with "test" will be automatically launched when you call method "run". Call methods assert*Something* inside them. An example:

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    public function testA(): void
    {
        $actual = someCall();
        $text = anotherCall();
        $this->assertSame("abc", $actual);
        $this->assertSame("def", $text);
    }
}
```

Alternatively, any method can be also called if it is marked with attribute Test.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Test;

final class Tests extends \MyTester\TestCase
{
    #[Test("Method")]
    public function method(): void
    {
        $this->assertTrue(true);
    }
}
```

#### Assertions

An important part of a test method is assertions (verifying that actual results meet the expected ones). For that, the class TestCase provides a good number of methods whose names start with assert (technically they come from trait TAssertions).

| Method                                                                                                   | Description                                                                                                                                                            |
| -------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| assertSame(mixed $expected, mixed $actual)                                                               | Checks that both values are the same, uses operator ===                                                                                                                |
| assertNotSame(mixed $expected, mixed $actual)                                                            | Checks that the values are not the same, uses operator !==                                                                                                             |
| assertGreaterThan(int\|float $expected, int\|float $actual)                                              | Checks that $actual is greater than $expected                                                                                                                          |
| assertLessThan(int\|float $expected, int\|float $actual)                                                 | Checks that $actual is less than $expected                                                                                                                             |
| assertTrue(bool $actual)                                                                                 | Checks that $actual is true                                                                                                                                            |
| assertTruthy(mixed $actual)                                                                              | Checks that the expression is true (when converted to boolean)                                                                                                         |
| assertFalse(bool $actual)                                                                                | Checks that $actual is false                                                                                                                                           |
| assertFalsey(mixed $actual)                                                                              | Checks that the expression is false (when converted to boolean)                                                                                                        |
| assertNull(mixed $actual)                                                                                | Checks that $actual is null                                                                                                                                            |
| assertNotNull(mixed $actual)                                                                             | Checks that $actual is not null                                                                                                                                        |
| assertContains(string\|array $needle, string\|array $actual)                                             | Checks that $actual contains $needle                                                                                                                                   |
| assertCount(int $count, array\|Countable $value)                                                         | Checks that $value contains $count items                                                                                                                               |
| assertNotCount(int $count, array\|Countable $value)                                                      | Checks that $value does not contain $count items                                                                                                                       |
| assertType(string\|object $expected, mixed $value)                                                       | Checks that $value is of type $type, accepts both primitive types and class/interface names                                                                            |
| assertThrowsException(callable $callback, string $className, ?string $message = null, ?int $code = null) | Checks that $callback throws exception of type $className (or any of its children), if $message and/or $code are provided, those have to match too                     |
| assertNoException(callable $callback)                                                                    | Checks that $callback throws no exception                                                                                                                              |
| assertOutput(callable $callback, string $expected)                                                       | Checks that $callback prints $expected                                                                                                                                 |
| assertMatchesRegExp(string $expected, string $actual)                                                    | Checks that $actual matches regular expression $expected                                                                                                               |
| assertMatchesFile(string $filename, string $actual)                                                      | Checks that content of file $filename is $actual                                                                                                                       |
| assertArrayOfType(string\|object $expected, array $actual)                                               | Checks that $actual is an array consisting only of values of type $expected                                                                                            |
| assertTriggersDeprecation(callable $callback, string $expected = "")                                     | Checks that $callback triggers a deprecation (either with function trigger_error or Deprecated attribute), optionally a specific message can be checked with $expected |
| assertTriggersNoDeprecation(callable $callback)                                                          | Checks that $callback does not trigger any deprecation (either with function trigger_error or Deprecated attribute)                                                    |
| assertArrayHasKey(string\|int $key, array\|ArrayAccess $array)                                           | Checks that $array contains key $key                                                                                                                                   |
| assertArrayNotHasKey(string\|int $key, array\|ArrayAccess $array)                                        | Checks that $array does not contain key $key                                                                                                                           |
| assertSameSize(Countable\|array $expected, Countable\|array $actual)                                     | Checks that $actual has the same size as $expected                                                                                                                     |
| assertFileExists(string $fileName)                                                                       | Checks that file $fileName exists                                                                                                                                      |
| assertFileNotExists(string $fileName)                                                                    | Checks that file $fileName does not exist                                                                                                                              |
| assertDirectoryExists(string $directoryName)                                                             | Checks that directory $directoryName exists                                                                                                                            |
| assertDirectoryNotExists(string $directoryName)                                                          | Checks that directory $directoryName does not exist                                                                                                                    |

#### Parameters for test methods

Test methods of TestCase descendants can take one or more parameters. You can provide a name of a public method from the class which returns an array or an iterable object with DataProvider attribute. Example:

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\DataProvider;

final class Tests extends MyTester\TestCase
{
    #[DataProvider("dataProvider")]
    public function testParams(string $text, int $number): void
    {
        $this->assertContains("a", $text);
        $this->assertGreaterThan(0, $number);
    }

    #[DataProvider("dataProviderIterator")]
    public function testParamsIterator(string $text, int $number):void
    {
        $this->assertContains("a", $text);
        $this->assertGreaterThan(0, $number);
    }

    public function dataProvider(): array
    {
        return [
            ["abc", 1, ],
            ["abcd", 2, ],
        ];
    }

    public function dataProviderIterator(): iterable
    {
        yield ["abc", 1, ];
        yield ["abcd", 2, ];
    }
}
```

In the example both test methods will be run 2 times, first time with parameters "abc" and 1, second time with "abcd" and 2.

If a test method with data set fails, the faulty data set is shown along the test method name. It is possible to name a data set so the name is shown instead of the whole data, it is done by providing a string index to the element.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\DataProvider;

final class Tests extends MyTester\TestCase
{
    #[DataProvider("dataProvider")]
    public function testParams(string $text, int $number): void
    {
        $this->assertContains("a", $text);
        $this->assertGreaterThan(0, $number);
    }

    public function dataProvider(): array
    {
        return [
            "first" => ["abc", 1, ],
            "second" => ["abcd", 2, ],
        ];
    }
}
```

If you want to use a static method from a different class as data provider, use attribute DataProviderExternal instead. It takes 2 parameters: class name and method name, otherwise it works just like DataProvider.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\DataProviderExternal;

final class ExternalDataProvider
{
    public static function dataProviderArray(): array
    {
        return [
            "first" => ["abc", 1, ],
            ["abcd", 2, ],
        ];
    }
}


final class Tests extends \MyTester\TestCase {
    #[DataProviderExternal(ExternalDataProvider::class, "dataProviderArray")]
    public function testParams(string $text, int $number): void
    {
        $this->assertContains("a", $text);
        $this->assertGreaterThan(0, $number);
    }
}
```

If you do not want to define a method which returns the data sets, you can just use attribute Data. Unlike other similar attributes it can be used multiple times on a method and each instance define 1 data set. But it is not possible to name data sets this way. Example:

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Data;

final class Tests extends \MyTester\TestCase {
    #[Data(["abc", 1, ])]
    #[Data(["abcd", 2, ])]
    public function testParams(string $text, int $number): void
    {
        $this->assertContains("a", $text);
        $this->assertGreaterThan(0, $number);
    }
}
```

It is not possible to use different attribute for specifying a data provider together, only one type is used. Their priority is Data first, DataProvider second and DataProviderExternal third.

#### Custom names for tests

You can give test methods and whole test suites custom names that will be displayed in the output instead of standard NameOfClass::nameOfMethod. It is done via attribute Test/TestSuite. Example:

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Test;
use MyTester\Attributes\TestSuite;

#[TestSuite("MyTests")]
final class Tests extends MyTester\TestCase
{
    #[Test("Custom name")]
    public function testTestName(): void
    {
        $this->assertTrue(true);
    }
}
```

#### Flaky tests

By default, all tests are only run 1 time. There might be tests that are known to occasionally fail (they are called flaky), it is possible to mark with attribute FlakyTest so they will be retried on failure. It is possible to specify max times that they can be retried, the default is 2 times.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\FlakyTest;

final class Tests extends MyTester\TestCase
{
    #[FlakyTest(1)]
    public function testFlaky(): void
    {
        $this->assertSame(1, rand(0, 1));
    }
}
```

If you want to discover which tests are flaky, you can use attribute Repeat which repeats the test for specified number of times or until it fails.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Repeat;

final class Tests extends MyTester\TestCase
{
    #[Repeat(2)]
    public function testFlaky(): void
    {
        $this->assertSame(1, rand(0, 1));
    }
}
```

#### Skipping tests

It is possible to unconditionally skip a test. Just use attribute Skip. Example:

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Skip;

final class Tests extends MyTester\TestCase
{
    #[Skip()]
    public function testTestName(): void
    {
        $this->assertTrue(false);
    }
}
```

You can also add conditions when the test should be skipped. For that you need to use a specific attribute. One supported is RequiresPhpVersion, if your version of PHP is lesser than its value, the test is skipped. You can also use attribute RequiresPhpExtension where the test will be skipped when that extension is not loaded. If you use attribute RequiresSapi, the test will not be executed if the current sapi is different. With attribute RequiresOsFamily, you can skip a test if tests are run on a different OS family (taken from constant PHP_OS_FAMILY). With attribute RequiresPackage you can skip a test if a Composer package is not installed; if you have installed package composer/semver, you can also pass a version constraint as second parameter. Attribute RequiresEnvVariable allows skipping a test if an env variable is not set, optionally you can also provide value that it should have. Skipped tests are shown in output. Examples:

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Skip;
use MyTester\Attributes\RequiresEnvVariable;
use MyTester\Attributes\RequiresOsFamily;
use MyTester\Attributes\RequiresPackage;
use MyTester\Attributes\RequiresPhpVersion;
use MyTester\Attributes\RequiresPhpExtension;
use MyTester\Attributes\RequiresSapi;

final class Tests extends MyTester\TestCase
{
    #[RequiresPhpVersion("5.4.1")]
    #[RequiresPhpExtension("abc")]
    #[RequiresSapi("cgi")]
    #[RequiresOsFamily("Solaris")]
    #[RequiresPackage("phpstan/phpstan")]
    #[RequiresEnvVariable("TEST")]
    public function testTestName(): void
    {
        $this->assertTrue(false);
    }
}
```

Attributes RequiresPhpExtension and RequiresEnvVariable can be used multiple times on one method/class. If multiple conditions are provided, all have to be met, otherwise the test will be skipped.

If the condition is too complicated (or you don't want to use an attribute for any reason), you can call method markTestSkipped from the test method. It optionally accepts a message explaining why it is skipped.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Skip;

final class Tests extends MyTester\TestCase
{
    public function testTestName(): void
    {
        $this->markTestSkipped("Optional message");
        $this->assertTrue(false);
    }
}
```

If you want to skip all test methods in a test suite (both unconditionally and based on conditions), just use the above-mentioned attributes on the class.

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\Skip;

#[Skip]
final class Tests extends MyTester\TestCase
{
    public function testTestName(): void
    {
        $this->assertTrue(false);
    }
}
```

#### Incomplete tests

If a test is not completely written yet, you can mark it as incomplete and it will be passed with warning. Just call method markTestIncomplete. You can optionally pass it a message explaining why it is incomplete. Once the method is called, no other assertions will be performed in the method where it is called.

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    public function testIncomplete(): void
    {
        $this->assertTrue(true);
        $this->markTestIncomplete("Optional message");
    }
}
```

#### Tests without assertions

By default, if a test method performs no assertions, it is reported as passed with warnings. If you do not set a different results formatter (see below), it will print a warning `Method name passed with warning: No assertions were performed.`. It is possible to suppress that warning by adding attribute NoAssertions on a test method or the whole class, then it is reported as passed (assuming there are no other issues). Example:

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\NoAssertions;

final class Tests extends MyTester\TestCase
{
    #[NoAssertions]
    public function testNoAssertions(): void
    {
    }
}
```

#### Unexpected errors/exceptions

If an unexpected Error or Exception is thrown, it is reported as a failure for that test method. If you expect some test code to cause an error/exception and want that, you can just use method assertThrowsException. Conversely if no exception/error should be caused by code, you can test it with method assertNoException.

#### Deprecations

If a test method triggers deprecation, it is reported as a warning for the test method. It can be caused by calling function **trigger_error** with level _E_USER_DEPRECATED_ or on PHP 8.4 and later by using anything that is marked with attribute **Deprecated**, e.g. calling a method/function or using a class constant.

It is possible to check that code in a test method triggers a deprecation with method assertTriggersDeprecation, you can even check for a specific message; in that case it is not reported by My Tester (but still might be by other tools that check your code, e.g. PHPStan with deprecation rules). Conversely with method assertTriggersNoDeprecation you can check that code triggers no deprecation.

If you do not want to have deprecations reported in a test method or a whole TestCase (because you are e.g. deliberately testing deprecated code), you can suppress those warnings if you add attribute MyTester\Attributes\IgnoreDeprecations to the method/class. Then if the test method successfully completes without any other warnings/errors/assertion failures, it is reported as passed.

#### Setup and clean up

If you need to do some things before/after each test in TestCase, create a non-static public method in the class and add attribute MyTester\Attributes\BeforeTest or MyTester\Attributes\AfterTest. And if you add attribute MyTester\Attributes\BeforeTestSuite or MyTester\Attributes\AfterTestSuite, they will be automatically called at start/end of suite.

Running tests
-------------

The easiest way to run your test cases is to use the provided script *vendor/bin/mytester*. It scans folder *your_project_root/tests* (by default) for *Test.php files and runs TestCases in them. You can tell it to use a different folder by specifying it as the script's first argument:

```bash
./vendor/bin/mytester tests/unit
```

If you have correctly configured Composer to autoload your test suites and use optimized autoloader, you are all set. If Composer cannot find them, install package nette/robot-loader and it will be used to find and load them.

By default, all test suites found in the folder are run but it is possible to choose only some to run. One way is through groups, you assign a test suite to one or more groups and then name the group(s) that should be run or omitted. Examples:

```php
declare(strict_types=1);

use MyTester\Attributes\Group;

#[Group("one")]
#[Group("abc")]
final class FirstTest extends \MyTester\TestCase
{
}

#[Group("two")]
#[Group("abc")]
final class SecondTest extends \MyTester\TestCase
{
}

#[Group("def")]
final class ThirdTest extends \MyTester\TestCase
{
}
```

```bash
./vendor/bin/mytester tests/unit --filterOnlyGroups one # only FirstTest is run
./vendor/bin/mytester tests/unit --filterOnlyGroups abc # only FirstTest and SecondTest are run
./vendor/bin/mytester tests/unit --filterOnlyGroups one,two # only FirstTest and SecondTest are run
./vendor/bin/mytester tests/unit --filterExceptGroups def # only FirstTest and SecondTest are run
./vendor/bin/mytester tests/unit --filterExceptGroups one,two # only ThirdTest is run
```

It is also possible to exclude test suites from specified subfolders. This is done via argument *--filterExceptFolders*; it can be passed multiple times and each value is interpreted as subfolder of the provided or guessed base folder.

```bash
./vendor/bin/mytester tests/unit --filterExceptFolders feature1
```

It is possible to execute a custom script before tests are run, just use argument *--bootstrap*.

```bash
./vendor/bin/mytester tests/unit --bootstrap tests/bootstrap.php
```

### Listing filtered test suites

If you only want to list test suites that match your filters (or all test suites if you do not provide any filters) without running them, you can pass argument **--list-test-suites**.

### PHPT tests

Automated tests runner can also run .phpt files in the provided folder, you just need to add package *konecnyjakub/phpt-runner* to your (dev) dependencies. If you want to (temporarily) disable .phpt tests, pass *--noPhpt* to the script.

All .phpt files are considered one test suite, each file is reported as a test just like a method in a TestCase descendant.

For description of the file format, see https://php.github.io/php-src/miscellaneous/writing-tests.html.

### Colorized output

Automated tests runner can print results with colors, but it is not enabled by default. To use colors just pass argument *--colors* to the script.

```bash
./vendor/bin/mytester tests/unit --colors
```

### Results format

It is possible to display results of tests in a different format and for some formats even put them into a file that can be processed by your continuous integration system, just pass argument *--results* to the script. Supported formats at the moment are JUnit, TAP and TextDox (value is name of the format lower cased).

JUnit prints the results into file junit.xml, TAP and TestDox by default show the results in console/terminal. TestDox uses custom names set by attributes TestSuite/Test if they are set, otherwise just class name and method name.

```bash
./vendor/bin/mytester tests/unit --results junit
```

```bash
./vendor/bin/mytester tests/unit --results tap
```

```bash
./vendor/bin/mytester tests/unit --results testdox
```

It is also possible to generate a GitLab requirements report. Firstly, you have to specify which requirements a test method is supposed to check via attribute GitLabRequirements

```php
<?php
declare(strict_types=1);

use MyTester\Attributes\GitLabRequirements;

final class Tests extends MyTester\TestCase
{
    #[GitLabRequirements(1, 2)]
    public function testTestName(): void
    {
        $this->assertTrue(false);
    }
}
```

and then you can use the results formatter

```bash
./vendor/bin/mytester tests/unit --results gitlab-requirements
```

By default, it creates a file named requirements.json. All tests for a requirement have to pass for the requirement to be marked as passed; if any test fails, it is marked as failed. Skipped tests are not taken into account except the situation where all tests for a requirement are skipped, then the requirement is not present in the report.

If you want to get warnings (deprecations, no assertions and incomplete tests) in form of GitLab Code Quality report, there is a formatter for that.

```bash
./vendor/bin/mytester tests/unit --results gitlab-codequality
```

By default, it creates a file named gl-code-quality-mytester.json.

With

```bash
./vendor/bin/mytester tests/unit --results github
```

GitHub Actions annotations will be printed, only failed tests and (any kind of) warnings will be reported.

If you want to change the file for output with format JUnit, GitLab Requirements or GitLab Code Quality or want to print the results into a file with formats TAP and TestDox, just append it after the formatter's name.

```bash
./vendor/bin/mytester tests/unit --results junit:custom_name.xml
```

You can use the argument multiple times to for example write the results into console and also generate a machine-readable report.

```bash
./vendor/bin/mytester tests/unit --results console --results junit:custom_name.xml
```

### Code coverage

My Tester automatically generates report % of code coverage when possible. It is done in class MyTester\Tester, so it is available in the provided script *vendor/bin/mytester* and our extension for Nette DI container (see below). You just need to run the script with pcov or (alternatively) turbocov or xdebug extension enabled. pcov or turbocov is highly recommended as it was created specifically for this purpose and does not have the overhead of a debugger. 

If you use turbocov, make sure that it is properly configured because unlike with pcov, you have to set paths for your sources. See https://github.com/shipmonk-rnd/turbocov/ for details. There is no point in configuring xdebug or turbocov to collect branch code coverage data because My Tester cannot use it at the moment.

It is also able to generate full code coverage reports. Supported formats are Cobertura and text. Just pass argument *--coverage* to the script, the value is generally the name of the format in lower case. Both of them put the report into a file, for Cobertura it is coverage.xml, for text coverage.txt.

```bash
./vendor/bin/mytester tests/unit --coverage cobertura
```

```bash
./vendor/bin/mytester tests/unit --coverage text
```

It is possible to change the name for output for formats Cobertura and text, just append it after the formatter's name.

```bash
./vendor/bin/mytester tests/unit --coverage cobertura:cobertura.xml
```

You can pass the argument multiple times if you want to generate multiple code coverage reports.

```bash
./vendor/bin/mytester tests/unit --coverage cobertura:cobertura.xml --coverage text
```

### Automated tests runner extensions

Automated tests runner's functionality can be extended by extensions. Extensions have to implement the *MyTester\TesterExtension* interface, they can add listeners to events that are fired during automated tests runner's life cycle. Listeners are set in method getSubscribedEvents, it is possible to add them only for events that are necessary. Every event has a class in namespace MyTester\Events. For now, custom extensions cannot be registered when using the script *vendor/bin/mytester*.

Some automated tests runner's functionality (printing My Tester and PHP version, generating code coverage reports, saving errors into files) is actually implemented via extensions. They have to be added manually which means that custom scripts do not have to use that functionality (and do not by default). The script *vendor/bin/mytester* and Nette DI container (see below) extension have all of them enabled.

### Configuration file

If you do not want to repeat above-mentioned options every time you run the mytester script, you can use a configuration file from current working directory. They are tried in this order: mytester.neon, mytester.dist.neon, mytester.toml, mytester.dist.toml, mytester.yaml, mytester.dist.yaml, mytester.json, mytester.dist.json, mytester.ini, mytester.dist.ini. But if a configuration file is present and you also specify a command line option, the command line option overrides the value from file. All options in a file are optional, you can specify only those that you want to change from their default value.

Not all command line options can be used in a file. The list of usable options and possible values follow.

**colors**: true/false (whether to colorize output)

**phptTests**: true/false (whether to run phpt tests)

**folder**: string (where to look for tests)

**filterOnlyGroups**: array of strings (to run only tests with specified groups)

**filterExceptGroups**: array of strings (to run only tests without specified groups)

**filterExceptFolders**: array of strings (to run only tests that are not in specified folders)

**resultsFormatters**: array of strings (to use specified results formatters)

**bootstrap**: string (script to run before tests)

Nette applications
------------------

If you are developing a Nette application, you may want to use our extension for Nette DI container. It combines automated tests runner with powers of dependency injection. In other words, it automatically runs your test cases and passed them their dependencies from DI container. Its usage is simple, just add these lines to your config file:

```neon
extensions:
    mytester: MyTester\Bridges\NetteDI\MyTesterExtension
```

Then you get service of type MyTester\Tester from the container and run its method execute. It automatically ends the script with 0/1 depending on whether all tests passed.

```php
<?php
declare(strict_types=1);

$container->getByType(MyTester\Tester::class)->execute();
```

The extension expects your test cases to be placed in *your_project_root/tests*. If they are in a different folder, you have to add folder parameter to the extension:

```neon
mytester:
    folder: %wwwDir%/tests
```

You can also run test suites only from named groups or run all test suites except those in named groups.

```neon
mytester:
    filterOnlyGroups:
        - one
        - two
    filterExceptGroups:
        - abc
        - def
```

If you want to exclude test suite from certain subfolders of the base folder, just use parameter filterExceptFolders.

```neon
mytester:
    filterExceptFolders:
        - feature1
        - feature3
```

If you need to do some tasks before/after your tests, you can use automated tests runner extensions. Just register them with option extensions.

```neon
mytester:
    extensions:
        - MyExtensionClass
```

Colors in output can be enabled by setting option colors to true:

```neon
mytester:
    colors: true
```

It is also possible to generate code coverage reports with the extension, just use setting coverage. You can generate multiple reports at the same time, just add multiple elements to the array. You can also change the generated report's file name, just add : and the chosen file name. See section Code coverage for supported formats and values.

```neon
mytester:
    coverage:
        - cobertura
        - text:report.txt
```

If no format is set, only the total percent of code coverage will be reported.

My Tester contains a few utilities that make testing Nette applications easier. You can get the DIC container or any service from it in your test cases with trait MyTester\Bridges\NetteDI\TCompiledContainer.

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    use \MyTester\Bridges\NetteDI\TCompiledContainer;

    public function testService(): void
    {
        $service = $this->getService(\App\Model\MyClass::class);
        $this->assertTrue($service->someMethod());
    }
}
```

You can also recreate the container with new config.

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    use \MyTester\Bridges\NetteDI\TCompiledContainer;

    public function testService(): void
    {
        $config = [...];
        $this->refreshContainer($config);
    }
}
```

If you want to create a new container but preserve the stored one, just pass false as second argument. This is useful if you want to check that a configuration works correctly (or throws an exception) but want to keep the stored container for later tests.

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    use \MyTester\Bridges\NetteDI\TCompiledContainer;

    public function testService(): void
    {
        $config = [...];
        $newContainer = $this->refreshContainer($config, false);
    }
}
```

You can also test output of your components (either against a string or contents of a file) or just verify that it can be attached to a container.

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    use \MyTester\Bridges\NetteApplication\TComponent;

    public function testRender(): void
    {
        $component = new \Nette\Application\UI\Component();
        $this->attachToPresenter($component);
        $this->assertRenderOutput($component, "<div>test</div>");
        $this->assertRenderOutputFile($component,  __DIR__ . "/component_output.txt");
    }
}
```

There is also a helper for log in and log out.

```php
<?php
declare(strict_types=1);

final class Tests extends MyTester\TestCase
{
    use \MyTester\Bridges\NetteSecurity\TUser;
    public function testUser(): void
    {
        $this->assertFalse($this->isUserLoggedIn());

        /** @var User $user */
        $user = ContainerFactory::create(false)->getByType(User::class);
        $this->login(1, ["tester",], ["one" => "abc", "two" => "def",]);
        $this->assertTrue($this->isUserLoggedIn());
        $this->assertSame(1, $user->id);
        $this->assertSame(1, $user->identity->getId());
        $this->assertSame(["tester",], $user->roles);
        $this->assertSame(["tester",], $user->identity->getRoles());
        $this->assertSame(["one" => "abc", "two" => "def",], $user->identity->getData());

        $this->logout();
        $this->assertFalse($this->isUserLoggedIn());
        $this->assertNull($user->identity);
    }
}
```

Using traits TCompiledContainer, TComponent and TUser requires setting up the container, see tests/NetteDI.php as an example.

More examples
-------------

For more examples of usage, see included tests of My Tester (in folder tests).

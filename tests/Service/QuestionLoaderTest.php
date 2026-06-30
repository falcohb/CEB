<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\DTO\Question;
use App\Service\QuestionLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class QuestionLoaderTest extends TestCase
{
    private QuestionLoader $loader;

    protected function setUp(): void
    {
        $this->loader = new QuestionLoader(\dirname(__DIR__, 2) . '/data/questions');
    }

    public function testAvailableSubjects(): void
    {
        self::assertSame(
            ['mathematiques', 'eveil_histoire_geo', 'sciences'],
            $this->loader->getAvailableSubjects(),
        );
    }

    #[DataProvider('subjectCountProvider')]
    public function testLoadBySubjectReturnsQuestions(string $subject): void
    {
        $questions = $this->loader->loadBySubject($subject);

        self::assertNotEmpty($questions);
        self::assertContainsOnlyInstancesOf(Question::class, $questions);
        foreach ($questions as $question) {
            self::assertSame($subject, $question->subject);
        }
    }

    /** @return array<string, array{string}> */
    public static function subjectCountProvider(): array
    {
        return [
            'maths'    => ['mathematiques'],
            'eveil'    => ['eveil_histoire_geo'],
            'sciences' => ['sciences'],
        ];
    }

    public function testLoadAllMergesEverySubject(): void
    {
        $all = $this->loader->loadAll();
        $sum = \count($this->loader->loadBySubject('mathematiques'))
            + \count($this->loader->loadBySubject('eveil_histoire_geo'))
            + \count($this->loader->loadBySubject('sciences'));

        self::assertCount($sum, $all);
    }

    public function testUnknownSubjectReturnsEmpty(): void
    {
        self::assertSame([], $this->loader->loadBySubject('francais'));
    }

    public function testQuestionIdsAreUnique(): void
    {
        $ids = array_map(static fn (Question $q) => $q->id, $this->loader->loadAll());

        self::assertSame(array_values(array_unique($ids)), $ids, 'Duplicate question IDs found');
    }

    public function testEveryQuestionHasAValidType(): void
    {
        $validTypes = ['qcm_single', 'qcm_multiple', 'true_false', 'grid', 'ordering'];

        foreach ($this->loader->loadAll() as $question) {
            self::assertContains($question->type, $validTypes, "Invalid type on {$question->id}");
        }
    }

    public function testGetQuestionByIdRoundTrip(): void
    {
        $first = $this->loader->loadAll()[0];

        $found = $this->loader->getQuestionById($first->id);

        self::assertNotNull($found);
        self::assertSame($first->id, $found->id);
    }

    public function testGetQuestionByIdReturnsNullForUnknown(): void
    {
        self::assertNull($this->loader->getQuestionById('does_not_exist'));
    }

    public function testLoadByYearFiltersOnYear(): void
    {
        $questions = $this->loader->loadByYear(2025);

        self::assertNotEmpty($questions);
        foreach ($questions as $question) {
            self::assertSame(2025, $question->year);
        }
    }

    public function testGetRandomQuestionsRespectsCount(): void
    {
        $questions = $this->loader->getRandomQuestions(20, 'sciences');

        self::assertCount(20, $questions);
    }

    public function testGetRandomUnansweredExcludesGivenIds(): void
    {
        $pool = $this->loader->loadBySubject('sciences');
        $excludeIds = array_map(static fn (Question $q) => $q->id, \array_slice($pool, 0, 5));

        $result = $this->loader->getRandomUnansweredQuestions(20, $excludeIds, 'sciences');

        $resultIds = array_map(static fn (Question $q) => $q->id, $result);
        foreach ($excludeIds as $excluded) {
            self::assertNotContains($excluded, $resultIds);
        }
    }

    #[DataProvider('subjectLabelProvider')]
    public function testSubjectLabel(string $subject, string $expectedLabel): void
    {
        self::assertSame($expectedLabel, QuestionLoader::getSubjectLabel($subject));
    }

    /** @return array<string, array{string, string}> */
    public static function subjectLabelProvider(): array
    {
        return [
            'maths'    => ['mathematiques', 'Mathématiques'],
            'eveil'    => ['eveil_histoire_geo', 'Éveil - Histoire/Géo'],
            'sciences' => ['sciences', 'Sciences'],
            'fallback' => ['unknown', 'unknown'],
        ];
    }

    public function testSubjectIconFallback(): void
    {
        self::assertSame('📝', QuestionLoader::getSubjectIcon('unknown'));
        self::assertSame('🔬', QuestionLoader::getSubjectIcon('sciences'));
    }
}

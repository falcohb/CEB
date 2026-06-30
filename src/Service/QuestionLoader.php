<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\Choice;
use App\DTO\GridRow;
use App\DTO\Question;
use Symfony\Component\Yaml\Yaml;

class QuestionLoader
{
    /** @var array<string, Question[]> */
    private array $cache = [];

    /** @var Question[]|null */
    private ?array $allQuestionsCache = null;

    public function __construct(
        private string $questionsDir,
    ) {}

    private const SUBJECT_FILES = [
        'mathematiques' => 'mathematiques.yaml',
        'eveil_histoire_geo' => 'eveil_histoire_geo.yaml',
        'sciences' => 'sciences.yaml',
    ];

    /** @return Question[] */
    public function loadBySubject(string $subject): array
    {
        if (isset($this->cache[$subject])) {
            return $this->cache[$subject];
        }

        $file = self::SUBJECT_FILES[$subject] ?? null;
        if (!$file) {
            return [];
        }

        $path = $this->questionsDir . '/' . $file;
        if (!file_exists($path)) {
            return [];
        }

        $data = Yaml::parseFile($path);
        $questions = [];

        foreach ($data['questions'] ?? [] as $q) {
            $questions[] = $this->hydrateQuestion($q);
        }

        $this->cache[$subject] = $questions;
        return $questions;
    }

    /** @return Question[] */
    public function loadAll(): array
    {
        if ($this->allQuestionsCache !== null) {
            return $this->allQuestionsCache;
        }

        $all = [];
        foreach (array_keys(self::SUBJECT_FILES) as $subject) {
            $all = array_merge($all, $this->loadBySubject($subject));
        }

        $this->allQuestionsCache = $all;
        return $all;
    }

    /** @return Question[] */
    public function getRandomQuestions(int $count, ?string $subject = null): array
    {
        $pool = $subject ? $this->loadBySubject($subject) : $this->loadAll();

        if (count($pool) <= $count) {
            $selected = $pool;
            shuffle($selected);
            return $selected;
        }

        $keys = array_rand($pool, $count);
        if (!is_array($keys)) {
            $keys = [$keys];
        }

        $selected = [];
        foreach ($keys as $key) {
            $selected[] = $pool[$key];
        }
        shuffle($selected);

        return $selected;
    }

    /**
     * @param string[] $excludeIds
     * @return Question[]
     */
    public function getRandomUnansweredQuestions(int $count, array $excludeIds, ?string $subject = null): array
    {
        $pool = $subject ? $this->loadBySubject($subject) : $this->loadAll();

        if ($excludeIds) {
            $pool = array_values(array_filter($pool, fn(Question $q) => !in_array($q->id, $excludeIds, true)));
        }

        if (empty($pool)) {
            return [];
        }

        if (count($pool) <= $count) {
            shuffle($pool);
            return $pool;
        }

        $keys = array_rand($pool, $count);
        if (!is_array($keys)) {
            $keys = [$keys];
        }

        $selected = [];
        foreach ($keys as $key) {
            $selected[] = $pool[$key];
        }
        shuffle($selected);

        return $selected;
    }

    public function getQuestionById(string $id): ?Question
    {
        foreach ($this->loadAll() as $question) {
            if ($question->id === $id) {
                return $question;
            }
        }
        return null;
    }

    /** @return Question[] */
    public function loadByYear(int $year): array
    {
        return array_filter($this->loadAll(), fn(Question $q) => $q->year === $year);
    }

    /** @return string[] */
    public function getAvailableSubjects(): array
    {
        return array_keys(self::SUBJECT_FILES);
    }

    public static function getSubjectLabel(string $subject): string
    {
        return match ($subject) {
            'mathematiques' => 'Mathématiques',
            'eveil_histoire_geo' => 'Éveil - Histoire/Géo',
            'sciences' => 'Sciences',
            default => $subject,
        };
    }

    public static function getSubjectIcon(string $subject): string
    {
        return match ($subject) {
            'mathematiques' => '🧮',
            'eveil_histoire_geo' => '🌍',
            'sciences' => '🔬',
            default => '📝',
        };
    }

    /** @param array<string, mixed> $data */
    private function hydrateQuestion(array $data): Question
    {
        $choices = [];
        foreach ($data['choices'] ?? [] as $c) {
            $choices[] = new Choice(
                label: $c['label'],
                correct: $c['correct'] ?? false,
            );
        }

        $gridRows = [];
        foreach ($data['gridRows'] ?? [] as $r) {
            $gridRows[] = new GridRow(
                label: $r['label'],
                correctColumns: $r['correctColumns'] ?? [],
            );
        }

        return new Question(
            id: $data['id'],
            year: $data['year'],
            subject: $data['subject'],
            type: $data['type'],
            points: $data['points'] ?? 1,
            question: $data['question'],
            choices: $choices,
            explanation: $data['explanation'] ?? null,
            images: $data['images'] ?? [],
            gridColumns: $data['gridColumns'] ?? [],
            gridRows: $gridRows,
            gridMultiple: $data['gridMultiple'] ?? false,
            correctOrder: $data['correctOrder'] ?? [],
        );
    }
}

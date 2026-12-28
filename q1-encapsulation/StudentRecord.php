<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 1: Encapsulation
declare(strict_types=1);

class StudentRecord
{
    // Course code => score. Private: it can only be changed through addScore().
    private array $scores = [];

    // Constructor property promotion: the parameters below are also the class's properties.
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits, got '$studentId'");
        }
        $this->setName($name); // re-use the name rules (trim, not empty)
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space, 3 digits, e.g. "DCIT 201"
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false; // course already added
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    // Returns null if the course has not been added.
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }
        $score = $this->scores[$courseCode];

        // match(true) runs the first arm whose condition is true.
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }
}

<?php
declare(strict_types=1);

// Name: Daniel Ohene Bampo
// Student ID: 22482933
// Question 1: Encapsulation

class StudentRecord
{
    public readonly string $studentId;
    private string $name;
    private array $scores = [];

    public function __construct(string $studentId, string $name)
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

        $this->studentId = $studentId;
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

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

        return round(
            array_sum($this->scores) / count($this->scores),
            2
        );
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}

// Test program
echo "STUDENT ACADEMIC RECORD\n";

$student = new StudentRecord("22482933", "Daniel Ohene Bampo");

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;

echo "\nAdding scores:\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 202", 76));
var_dump($student->addScore("DCIT 203", 68));

echo "\nTesting invalid entries:\n";

var_dump($student->addScore("DCIT 204", 105));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit 205", 70));

echo "\nAcademic Results:\n";

echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . PHP_EOL;
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . PHP_EOL;
echo "Missing Course Grade: " . $student->getGrade("DCIT 299") . PHP_EOL;

echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

echo "\nTesting private property:\n";

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Error: Cannot access private scores property." . PHP_EOL;
}

echo "\nTesting readonly student ID:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Student ID cannot be changed." . PHP_EOL;
}
<?php
declare(strict_types=1);

// Name: Daniel Ohene Bampo
// Student ID: 22482933
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: " . $count . PHP_EOL
            . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $columns = empty($rows) ? [] : array_keys($rows[0]);

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            array_values($row)
        );

        return implode(",", $values) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . PHP_EOL . PHP_EOL;

        $output .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $output .= "|";
        foreach ($columns as $column) {
            $output .= " --- |";
        }

        return $output . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace("|", "\\|", (string)$value),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |" . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . "/output";

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . "." . $e->getFileExtension();

    $filePath = $outputDirectory . "/" . $filename;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return "output/" . $filename;
}

// TEST PROGRAM

echo "REPORT EXPORTERS\n\n";

$studentScores = [
    [
        "Student ID" => "22482933",
        "Name" => "Daniel Ohene Bampo",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22482934",
        "Name" => "Ama Mensah",
        "Course" => "DCIT 202",
        "Score" => 76
    ],
    [
        "Student ID" => "22482935",
        "Name" => "Kojo Asante",
        "Course" => "DCIT 203",
        "Score" => 68
    ]
];

$csvExporter = new CsvExporter(
    "Student Scores Report",
    "2026-12-28"
);

$markdownExporter = new MarkdownExporter(
    "Student Scores Report",
    "2026-12-28"
);

echo "CSV REPORT:\n";
echo $csvExporter->export($studentScores);

echo "\nMARKDOWN REPORT:\n";
echo $markdownExporter->export($studentScores);

echo "\nSAVING REPORTS:\n";

$csvPath = saveReport(
    $csvExporter,
    $studentScores,
    "student_scores"
);

$markdownPath = saveReport(
    $markdownExporter,
    $studentScores,
    "student_scores"
);

echo "CSV saved to: " . $csvPath . PHP_EOL;
echo "Markdown saved to: " . $markdownPath . PHP_EOL;

echo "\nTESTING ABSTRACT CLASS:\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );
} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class." . PHP_EOL;
}
<?php

namespace App\Services\Labels;

use App\Core\Database;
use App\Core\XlsxReader;

class LabelService
{
    /**
     * Imports a roster .xlsx file into a new batch.
     *
     * Accepts either English or Arabic column headers (name/الاسم,
     * department/القسم, stage/المرحلة), in any column order.
     *
     * @return array{id:int, count:int}
     */
    public static function importFromXlsx(string $filePath, string $title): array
    {
        $rows = XlsxReader::readAssoc($filePath);
        if (empty($rows)) {
            throw new \RuntimeException('لم يتم العثور على بيانات في الملف.');
        }

        $pdo = Database::conn();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('INSERT INTO batches (title, created_at) VALUES (?, ?)');
            $stmt->execute([$title, date('Y-m-d H:i:s')]);
            $batchId = (int) $pdo->lastInsertId();

            $insert = $pdo->prepare(
                'INSERT INTO students (batch_id, name, department, stage) VALUES (?, ?, ?, ?)'
            );

            $count = 0;
            foreach ($rows as $row) {
                $name = self::firstPresent($row, ['name', 'الاسم']);
                if ($name === null || trim($name) === '') {
                    continue;
                }

                $department = self::firstPresent($row, ['department', 'القسم']);
                $stage = self::firstPresent($row, ['stage', 'المرحلة']);

                $insert->execute([$batchId, trim($name), $department, $stage]);
                $count++;
            }

            if ($count === 0) {
                throw new \RuntimeException('لم يتم التعرّف على عمود الأسماء في الملف.');
            }

            $pdo->commit();
            return ['id' => $batchId, 'count' => $count];
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function firstPresent(array $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
                return (string) $row[$key];
            }
        }

        return null;
    }

    public static function listBatches(): array
    {
        $sql = 'SELECT b.id, b.title, b.created_at, COUNT(s.id) AS student_count
                FROM batches b
                LEFT JOIN students s ON s.batch_id = b.id
                GROUP BY b.id
                ORDER BY b.id DESC';

        return Database::conn()->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function getBatch(int $id): ?array
    {
        $stmt = Database::conn()->prepare('SELECT * FROM batches WHERE id = ?');
        $stmt->execute([$id]);
        $batch = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $batch ?: null;
    }

    public static function getStudents(int $batchId): array
    {
        $stmt = Database::conn()->prepare(
            'SELECT name, department, stage FROM students WHERE batch_id = ? ORDER BY id'
        );
        $stmt->execute([$batchId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function deleteBatch(int $id): void
    {
        $stmt = Database::conn()->prepare('DELETE FROM batches WHERE id = ?');
        $stmt->execute([$id]);
    }
}

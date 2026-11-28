<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Application\Service\TransactionManagerInterface;
use PDO;

final readonly class PdoTransactionManager implements TransactionManagerInterface
{
    public function __construct(private PDO $pdo) {}

    public function beginTransaction(): void
    {
        if (!$this->pdo->inTransaction()) {
            $this->pdo->beginTransaction();
        }
    }

    public function commit(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->commit();
        }
    }

    public function rollBack(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }
}

<?php

namespace App\Repository;

use App\Model\UserStaff;
use PDO;

class UserStaffRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function findByUsername(string $username): ?UserStaff
    {
        $statement = $this->connection->prepare("SELECT id, username, password FROM staff WHERE username = ?");
        $statement->execute([$username]);

        try {
            if ($row = $statement->fetch()) {
                $staff = new UserStaff();
                $staff->id = $row['id'];
                $staff->username = $row['username'];
                $staff->password = $row['password'];
                return $staff;
            } else {
                return null;
            }
        } finally {
            $statement->closeCursor();
        }
    }
    public function countByCondition(string $whereClause = "", array $params = []): int
    {
        $sql = "SELECT COUNT(*) FROM parents";
        if (!empty($whereClause)) {
            $sql .= " WHERE " . $whereClause;
        }

        $statement = $this->connection->prepare($sql);
        $statement->execute($params);
        return (int) $statement->fetchColumn();
    }
}
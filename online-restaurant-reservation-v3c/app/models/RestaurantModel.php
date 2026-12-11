<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/db_connection.php';

/** Restaurant persistence operations. */
final class RestaurantModel
{
    public function __construct(private PDO $pdo) {}
    public function all(): array
    { return $this->pdo->query('SELECT restaurant_id,name,location,phone FROM restaurants ORDER BY restaurant_id')->fetchAll(); }
    /** Search restaurant names and locations, with an optional location filter. */
    public function search(string $term = '', string $location = ''): array
    {
        $statement = $this->pdo->prepare(
            'SELECT restaurant_id, name, location, phone
             FROM restaurants
             WHERE (:name_term = \'\' OR name LIKE :name_pattern OR location LIKE :location_pattern)
               AND (:filter_location = \'\' OR location = :selected_location)
             ORDER BY restaurant_id'
        );
        $pattern = '%' . $term . '%';
        $statement->execute([
            'name_term' => $term,
            'name_pattern' => $pattern,
            'location_pattern' => $pattern,
            'filter_location' => $location,
            'selected_location' => $location,
        ]);
        return $statement->fetchAll();
    }
    public function create(string $name,string $location,string $phone): int
    { $s=$this->pdo->prepare('INSERT INTO restaurants(name,location,phone) VALUES(:name,:location,:phone)'); $s->execute(compact('name','location','phone')); return (int)$this->pdo->lastInsertId(); }
    public function update(int $id,string $name,string $location,string $phone): bool
    { $s=$this->pdo->prepare('UPDATE restaurants SET name=:name,location=:location,phone=:phone WHERE restaurant_id=:id'); $s->execute(compact('name','location','phone','id')); return $s->rowCount()>0; }
    public function delete(int $id): bool
    { $s=$this->pdo->prepare('DELETE FROM restaurants WHERE restaurant_id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
}

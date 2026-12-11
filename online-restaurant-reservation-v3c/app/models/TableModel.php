<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/db_connection.php';

/** Table persistence and availability operations. */
final class TableModel
{
    public function __construct(private PDO $pdo) {}
    public function allWithRestaurants(): array
    {
        return $this->pdo->query('SELECT t.table_id,t.restaurant_id,t.table_number,t.capacity,t.status,r.name AS restaurant_name FROM tables t JOIN restaurants r ON r.restaurant_id=t.restaurant_id ORDER BY r.name,t.table_number')->fetchAll();
    }
    public function available(?int $restaurantId=null): array
    {
        if ($restaurantId!==null) { $s=$this->pdo->prepare("SELECT table_id,restaurant_id,table_number,capacity,status FROM tables WHERE status='available' AND restaurant_id=:restaurant_id ORDER BY restaurant_id,table_number"); $s->execute(['restaurant_id'=>$restaurantId]); return $s->fetchAll(); }
        return $this->pdo->query("SELECT table_id,restaurant_id,table_number,capacity,status FROM tables WHERE status='available' ORDER BY restaurant_id,table_number")->fetchAll();
    }
    public function create(int $restaurantId,string $number,int $capacity): int
    { $s=$this->pdo->prepare("INSERT INTO tables(restaurant_id,table_number,capacity,status) VALUES(:restaurant_id,:number,:capacity,'available')"); $s->execute(['restaurant_id'=>$restaurantId,'number'=>$number,'capacity'=>$capacity]); return (int)$this->pdo->lastInsertId(); }
    public function update(int $id,int $restaurantId,string $number,int $capacity,string $status): bool
    { $s=$this->pdo->prepare('UPDATE tables SET restaurant_id=:restaurant_id,table_number=:number,capacity=:capacity,status=:status WHERE table_id=:id'); $s->execute(['restaurant_id'=>$restaurantId,'number'=>$number,'capacity'=>$capacity,'status'=>$status,'id'=>$id]); return $s->rowCount()>0; }
    public function delete(int $id): bool
    { $s=$this->pdo->prepare('DELETE FROM tables WHERE table_id=:id'); $s->execute(['id'=>$id]); return $s->rowCount()>0; }
    public function addSafely(int $restaurantId,string $number,int $capacity): void
    {
        $this->pdo->beginTransaction();
        try { $lock=$this->pdo->prepare('SELECT restaurant_id FROM restaurants WHERE restaurant_id=:id FOR UPDATE'); $lock->execute(['id'=>$restaurantId]); if (!$lock->fetchColumn()) throw new InvalidArgumentException('Select an existing restaurant.');
            $check=$this->pdo->prepare('SELECT table_id FROM tables WHERE restaurant_id=:restaurant_id AND table_number=:number LIMIT 1'); $check->execute(['restaurant_id'=>$restaurantId,'number'=>$number]); if ($check->fetch()) throw new InvalidArgumentException('That table number already exists in this restaurant.');
            $this->create($restaurantId,$number,$capacity); $this->pdo->commit();
        } catch(Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }
    public function updateSafely(int $id,string $number,int $capacity,string $status): void
    {
        $this->pdo->beginTransaction();
        try { $lookup=$this->pdo->prepare('SELECT restaurant_id FROM tables WHERE table_id=:id'); $lookup->execute(['id'=>$id]); $restaurantId=(int)$lookup->fetchColumn(); if (!$restaurantId) throw new RuntimeException('Table not found.');
            $lock=$this->pdo->prepare('SELECT restaurant_id FROM restaurants WHERE restaurant_id=:id FOR UPDATE'); $lock->execute(['id'=>$restaurantId]);
            $check=$this->pdo->prepare('SELECT table_id FROM tables WHERE restaurant_id=:restaurant_id AND table_number=:number AND table_id<>:id LIMIT 1'); $check->execute(['restaurant_id'=>$restaurantId,'number'=>$number,'id'=>$id]); if ($check->fetch()) throw new InvalidArgumentException('That table number already exists in this restaurant.');
            $this->update($id,$restaurantId,$number,$capacity,$status); $this->pdo->commit();
        } catch(Throwable $e) { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); throw $e; }
    }
}
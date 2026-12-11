<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/db_connection.php';

/** Reservation database operations. */
final class ReservationModel
{
    public function __construct(private PDO $pdo) {}
    public function forUser(int $userId): array { $s=$this->pdo->prepare('SELECT r.*,t.table_number,t.restaurant_id,restaurant.name AS restaurant_name FROM reservations r JOIN tables t ON t.table_id=r.table_id JOIN restaurants restaurant ON restaurant.restaurant_id=t.restaurant_id WHERE r.user_id=:user_id ORDER BY r.reservation_time DESC,r.reservation_id DESC'); $s->execute(['user_id'=>$userId]); return $s->fetchAll(); }
    public function all(): array { return $this->pdo->query('SELECT r.*,t.table_number,t.restaurant_id,restaurant.name AS restaurant_name,u.email AS customer_email FROM reservations r JOIN tables t ON t.table_id=r.table_id JOIN restaurants restaurant ON restaurant.restaurant_id=t.restaurant_id JOIN users u ON u.user_id=r.user_id ORDER BY r.reservation_time DESC,r.reservation_id DESC')->fetchAll(); }
    public function create(int $userId,int $tableId,string $name,string $phone,string $time,int $size): int { $s=$this->pdo->prepare("INSERT INTO reservations(user_id,table_id,customer_name,customer_phone,reservation_time,party_size,status) VALUES(:user_id,:table_id,:name,:phone,:time,:size,'pending')"); $s->execute(['user_id'=>$userId,'table_id'=>$tableId,'name'=>$name,'phone'=>$phone,'time'=>$time,'size'=>$size]); return (int)$this->pdo->lastInsertId(); }
    public function cancelPending(int $id,int $userId): bool { $s=$this->pdo->prepare("UPDATE reservations SET status='cancelled' WHERE reservation_id=:id AND user_id=:user_id AND status='pending'"); $s->execute(['id'=>$id,'user_id'=>$userId]); return $s->rowCount()>0; }
    public function delete(int $id,int $userId): bool { $s=$this->pdo->prepare('DELETE FROM reservations WHERE reservation_id=:id AND user_id=:user_id'); $s->execute(['id'=>$id,'user_id'=>$userId]); return $s->rowCount()>0; }

    public function updateOwned(int $id,int $userId,int $tableId,string $name,string $phone,string $time,int $size): bool
    { $s=$this->pdo->prepare('UPDATE reservations SET table_id=:table_id,customer_name=:name,customer_phone=:phone,reservation_time=:time,party_size=:size WHERE reservation_id=:id AND user_id=:user_id'); $s->execute(['table_id'=>$tableId,'name'=>$name,'phone'=>$phone,'time'=>$time,'size'=>$size,'id'=>$id,'user_id'=>$userId]); return $s->rowCount()>0; }

    public function setStatus(int $id,string $status): bool
    { $s=$this->pdo->prepare('UPDATE reservations SET status=:status WHERE reservation_id=:id'); $s->execute(['status'=>$status,'id'=>$id]); return $s->rowCount()>0; }

    /** Validate availability and persist a booking while holding a row lock on the table. */
    public function saveBooking(?int $reservationId,int $userId,int $restaurantId,int $tableId,string $name,string $phone,string $start,int $partySize,int $duration): void
    {
        $pdo=$this->pdo; $end=(new DateTimeImmutable($start))->modify('+'.$duration.' minutes')->format('Y-m-d H:i:s');
        $pdo->beginTransaction();
        try {
            $owned=null;
            if ($reservationId !== null) {
                $q=$pdo->prepare('SELECT r.table_id,t.restaurant_id FROM reservations r JOIN tables t ON t.table_id=r.table_id WHERE r.reservation_id=:id AND r.user_id=:user_id FOR UPDATE');
                $q->execute(['id'=>$reservationId,'user_id'=>$userId]); $owned=$q->fetch();
                if (!$owned || (int)$owned['restaurant_id']!==$restaurantId) throw new DomainException('Reservation not found.');
            }
            $q=$pdo->prepare('SELECT table_id,restaurant_id,capacity,status FROM tables WHERE table_id=:id FOR UPDATE');
            $q->execute(['id'=>$tableId]); $table=$q->fetch();
            $ownTable=$reservationId!==null && $owned && (int)$owned['table_id']===$tableId;
            if (!$table || (int)$table['restaurant_id']!==$restaurantId || ($table['status']!=='available' && !$ownTable)) throw new DomainException('That table is not available for reservation.');
            if ($partySize>(int)$table['capacity']) throw new DomainException('The party size exceeds this table’s capacity.');
            $sql="SELECT reservation_id FROM reservations WHERE table_id=:table_id AND status IN ('pending','confirmed') AND reservation_time<:new_end AND DATE_ADD(reservation_time, INTERVAL :duration MINUTE)>:new_start";
            if ($reservationId!==null) $sql.=' AND reservation_id<>:reservation_id';
            $q=$pdo->prepare($sql.' LIMIT 1'); $params=['table_id'=>$tableId,'new_end'=>$end,'duration'=>$duration,'new_start'=>$start];
            if ($reservationId!==null) $params['reservation_id']=$reservationId;
            $q->execute($params); if ($q->fetch()) throw new DomainException('That table is already reserved during that time. Choose another time.');
            if ($reservationId===null) $this->create($userId,$tableId,$name,$phone,$start,$partySize);
            else $this->updateOwned($reservationId,$userId,$tableId,$name,$phone,$start,$partySize);
            $pdo->commit();
        } catch (Throwable $error) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $error; }
    }
}

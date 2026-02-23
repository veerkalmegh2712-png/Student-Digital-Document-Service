<?php

require_once __DIR__ . "/../core/Model.php";

class Notification extends Model
{

    public function create($user_id, $message)
    {
        $stmt = $this->db->prepare("
            INSERT INTO notifications
            (user_id, message, created_at)
            VALUES
            (:user_id, :message, NOW())
        ");

        return $stmt->execute([
            ":user_id" => $user_id,
            ":message" => $message
        ]);
    }


    public function getByUser($user_id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC
        ");

        $stmt->execute([
            ":user_id" => $user_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
<?php

require_once __DIR__ . "/../core/Model.php";

class Application extends Model
{

    // CREATE APPLICATION
    public function create($student_id, $document_id, $purpose)
    {
        $stmt = $this->db->prepare("
            INSERT INTO applications
            (student_id, document_id, purpose, status, created_at)
            VALUES
            (:student_id, :document_id, :purpose, 'pending_clerk', NOW())
        ");

        return $stmt->execute([
            ":student_id" => $student_id,
            ":document_id" => $document_id,
            ":purpose" => $purpose
        ]);
    }


    // GET STUDENT APPLICATIONS
    public function getByStudent($student_id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM applications
            WHERE student_id = :student_id
            ORDER BY created_at DESC
        ");

        $stmt->execute([
            ":student_id" => $student_id
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // GET BY STATUS
    public function getByStatus($status)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM applications
            WHERE status = :status
            ORDER BY created_at DESC
        ");

        $stmt->execute([
            ":status" => $status
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getClerkPending()
    {
        return $this->getByStatus("pending_clerk");
    }

    public function getHodPending()
    {
        return $this->getByStatus("pending_hod");
    }

    public function getPrincipalPending()
    {
        return $this->getByStatus("pending_principal");
    }


    // APPROVALS

    public function clerkApprove($application_id, $clerk_id)
    {
        return $this->updateStatus($application_id, "pending_hod");
    }


    public function hodApprove($application_id, $hod_id)
    {
        return $this->updateStatus($application_id, "pending_principal");
    }


    public function principalApprove($application_id, $principal_id)
    {
        return $this->updateStatus($application_id, "completed");
    }


    public function updateStatus($application_id, $status)
    {
        $stmt = $this->db->prepare("
            UPDATE applications
            SET status = :status
            WHERE id = :id
        ");

        return $stmt->execute([
            ":status" => $status,
            ":id" => $application_id
        ]);
    }


    // CERTIFICATE FILE SAVE

    public function saveCertificateFile($application_id, $file)
    {
        $stmt = $this->db->prepare("
            UPDATE applications
            SET certificate_file = :file
            WHERE id = :id
        ");

        return $stmt->execute([
            ":file" => $file,
            ":id" => $application_id
        ]);
    }


    // FULL APPLICATION DATA FOR CERTIFICATE

    public function getFullApplication($application_id)
    {
        $stmt = $this->db->prepare("
            SELECT
                a.*,
                s.roll_no,
                s.branch,
                s.year,
                u.name as student_name
            FROM applications a
            JOIN students s ON a.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE a.id = :id
        ");

        $stmt->execute([
            ":id" => $application_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function getApplicationStatus($application_id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM applications
            WHERE id = :id
        ");

        $stmt->execute([
            ":id" => $application_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
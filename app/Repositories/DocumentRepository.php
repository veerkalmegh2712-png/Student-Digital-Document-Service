<?php

require_once __DIR__ . "/../models/Document.php";

class DocumentRepository
{
    private $model;

    public function __construct()
    {
        $this->model = new Document();
    }


    public function upload($student_id, $file_name, $file_path)
    {
        return $this->model->upload(
            $student_id,
            $file_name,
            $file_path
        );
    }


    public function getByStudent($student_id)
    {
        return $this->model->getByStudent($student_id);
    }

}
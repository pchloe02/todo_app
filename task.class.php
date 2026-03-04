<?php

require_once('table.class.php');

class Task extends Table {
    const TABLE_NAME = 'tasks';
    const PRIMARY_KEY = 'id';

    protected $id;
    protected $project_id;
    protected $type_id;
    protected $title;
    protected $description;
    protected $status;
    protected $priority;
    protected $created_at;
    protected $updated_at;

    public function __construct($id) {
        $this->id = $id;

    }

    public function getProject() {
        if (!empty($this->project_id)) {
            $project = new Project($this->project_id);
            $project->hydrate();
            return $project;
        }
    }

    // public function getType() {
    //     retourner type de tâche
    // }
}
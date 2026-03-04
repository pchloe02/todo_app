<?php

require_once('table.class.php');

class Project extends Table {
    const TABLE_NAME = 'projects';
    const PRIMARY_KEY = 'id';
    const FIELDS = ['name', 'description'];

    protected $id;
    protected $name;
    protected $description;
    protected $created_at;
    protected $updated_at;

    public function __construct($id = null) {
        if ($id !== null) {
            $this->id = $id;
        }

    }

    public function getTasks() {
        $sql = 'SELECT * FROM ' .Task::TABLE_NAME. ' WHERE project_id=' .$this->id;
        $data = my_fetch_array($sql);
        $tasks = [];

        foreach ($data as $row) {
            $task = new Task($row['id']);
            foreach ($row as $key => $value) {
                $task->$key = $value;
            }
            $tasks[] = $task;
        }

        return $tasks;
    }

    // public static function create($name, $description = '') {
    //     global $link;
        
    //     // Établir la connexion si elle n'existe pas
    //     if (empty($link)) {
    //         $link = @mysqli_connect('localhost', 'root', '', 'project_manager');
    //         if (!$link) {
    //             die("Failed to connect to MySQL: " . mysqli_connect_error());
    //         }
    //     }
        
    //     $name = mysqli_real_escape_string($link, $name);
    //     $description = mysqli_real_escape_string($link, $description);
        
    //     $sql = 'INSERT INTO ' . static::TABLE_NAME . ' (name, description) 
    //             VALUES ("' . $name . '", "' . $description . '")';
        
    //     my_query($sql);
        
    //     $project_id = my_insert_id();
        
    //     // Retourner l'instance créée
    //     $project = new static($project_id);
    //     $project->hydrate();
        
    //     return $project;
    // }
}
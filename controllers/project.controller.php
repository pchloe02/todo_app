<?php
// project.controller.php

require_once('project.class.php');

if ($action === 'new_project' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';

    if (!empty($name)) {

        $project = new Project();
        
        $project->name = $name;
        $project->description = $description;
        
        $project->save();
        
        header('Location: index.php?action=home');
        exit;
    }
}



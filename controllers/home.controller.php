<?php
//home.controller.php

require_once('project.class.php');
require_once('task.class.php');
if($action == 'home')
{
    $projects = Project::all();
}
elseif($action == 'project')
{
    $project = new Project($_GET['id']);
    $project->hydrate();
}
elseif($action == 'tasks')
{
    $tasks = Task::all();
}
elseif($action == 'task')
{
    $task = new Task($_GET['id']);
    $task->hydrate();
}
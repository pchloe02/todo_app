<?php
//template:  task.php
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Project Manager - <?php echo $task->title; ?></title>
    </head>
    <body>
        <h1><?php echo $task->title; ?></h1>
        <p><?php echo $task->description; ?></p>
        <p>Priority: <?php echo $task->priority; ?></p>
        <p>Status: <?php echo $task->status; ?></p>
        <p><a href="index.php?action=project&id=<?php echo $task->project_id; ?>">Linked to <?php echo $task->getProject()->name; ?></a></p>
    </body>
</html>
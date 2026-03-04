<?php
//template:  project.php
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Project Manager - <?php echo $project->name; ?></title>
    </head>
    <body>
        <h1><?php echo $project->name; ?></h1>
        <p><?php echo $project->description; ?></p>
        <h2>Tasks</h2>
        <?php if (empty($project->getTasks())): ?>
            <p>No tasks for this project yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($project->getTasks() as $task): ?>
                    <a href="index.php?action=task&id=<?php echo $task->id; ?>">
                                    <li style="border: 1px solid grey; margin-bottom: 10px; padding: 10px; border-radius: 12px;">
                        <h3><?php echo $task->title; ?></h3>
                        <p><?php echo $task->description; ?></p>
                        <p>Priority: <?php echo $task->priority; ?></p>
                        <p>Status: <?php echo $task->status; ?></p>
                    </li>
                    </a>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </body>
</html>
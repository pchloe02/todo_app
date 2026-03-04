<?php
//initialisation
session_start();
require_once('db_functions.php');

//routeur
if(isset($_GET['action']))
	$action = $_GET['action'];
else
	$action = 'home';

//controller

include('controllers/home.controller.php');
include('controllers/project.controller.php');


//vue
include('templates/'.$action.'.php');

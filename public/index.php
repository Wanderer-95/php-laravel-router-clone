<?php

use App\RMVC\App;

session_start();

require_once '../config/init.php';
require_once ROOT.'/vendor/autoload.php';
require_once ROOT.'/routes/web.php';

App::run();

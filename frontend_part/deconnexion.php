<?php
require 'config.php';

$_SESSION = [];
session_destroy();

rediriger('index.php');

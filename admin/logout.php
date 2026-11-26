<?php

/* Logout From Dashboard */
session_start();

session_destroy();
header("location:./");

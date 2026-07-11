<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'auth/login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['dashboard'] = 'admin/dashboard';

$route['resume_parse'] = 'resume_parse';
$route['manually'] = 'resume_parse/manually';
$route['resume_parse/process'] = 'resume_parse/process';

$route['resume/fetch_list'] = 'resume/fetch_list';
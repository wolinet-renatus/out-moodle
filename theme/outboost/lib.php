<?php
defined('MOODLE_INTERNAL') || die();

function theme_outboost_get_pre_scss($theme) {
    return '
$primary: #013BA6;
$secondary: #228DDD;
$info: #228DDD;
$warning: #F4ED2D;
$navbar-bg: #013BA6;
$body-bg: #f8fafc;
';
}

function theme_outboost_get_extra_scss($theme) {
    return '
.navbar.fixed-top {
    background: linear-gradient(90deg, #013BA6 0%, #0b4ec7 65%, #228DDD 100%) !important;
    border-bottom: 3px solid #F4ED2D !important;
}
.navbar.fixed-top .nav-link,
.navbar.fixed-top .navbar-brand {
    color: #ffffff !important;
}
#page-login-index .login-container {
    border-top: 4px solid #013BA6;
    box-shadow: 0 12px 32px rgba(1, 59, 166, 0.12);
}
.btn-primary {
    background-color: #013BA6;
    border-color: #013BA6;
}
.btn-primary:hover {
    background-color: #012d80;
    border-color: #012d80;
}
';
}

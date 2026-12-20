<?php

// escape anything before printing it on the page
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// get a POST field with spaces and html tags removed
function clean_input($key)
{
    return trim(strip_tags((string) ($_POST[$key] ?? '')));
}

const TITLES        = ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'];
const CONTACT_TYPES = ['Sales Lead', 'Support'];
const ROLES         = ['Admin', 'Member'];

// 8+ characters, at least one number, one letter and one capital letter
const PASSWORD_REGEX = '/^(?=.*\d)(?=.*[a-zA-Z])(?=.*[A-Z]).{8,}$/';

// letters, spaces, ' and - (so names like O'Neil or Toni-Ann work)
const NAME_REGEX = "/^[\p{L}][\p{L} '\-]{0,63}$/u";

const PHONE_REGEX = '/^[0-9+\-() ]{7,32}$/';

function valid_name($name)
{
    return preg_match(NAME_REGEX, $name) === 1;
}

function valid_phone($phone)
{
    if (!preg_match(PHONE_REGEX, $phone)) {
        return false;
    }
    $digits = strlen(preg_replace('/\D/', '', $phone));
    return $digits >= 7 && $digits <= 15;
}

function valid_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strlen($email) <= 255;
}

function json_response($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function require_post()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
    }
}

function now()
{
    return date('Y-m-d H:i:s');
}

// November 9, 2026
function format_date($datetime)
{
    return $datetime ? date('F j, Y', strtotime($datetime)) : '';
}

// November 10, 2026 at 4pm  (or 4:30pm)
function format_note_date($datetime)
{
    $ts = strtotime($datetime);
    $time = date('i', $ts) === '00' ? date('ga', $ts) : date('g:ia', $ts);
    return date('F j, Y', $ts) . ' at ' . $time;
}

// 2026-11-13 11:00
function format_datetime($datetime)
{
    return date('Y-m-d H:i', strtotime($datetime));
}

function full_name($first, $last)
{
    return trim($first . ' ' . $last);
}

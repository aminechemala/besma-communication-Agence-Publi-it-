<?php
function sanitize_text_input($value): string
{
    return trim(strip_tags((string) $value));
}

function sanitize_email_input($value): string
{
    return filter_var(sanitize_text_input($value), FILTER_SANITIZE_EMAIL);
}

function sanitize_url_input($value): string
{
    return filter_var(sanitize_text_input($value), FILTER_SANITIZE_URL);
}

function sanitize_int_input($value): int
{
    $filtered = filter_var($value, FILTER_VALIDATE_INT);
    return $filtered !== false ? (int) $filtered : 0;
}

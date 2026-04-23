<?php
// validators.php

/**
 * Вспомогательная функция для подсчёта длины строки в символах UTF-8.
 * Использует iconv, если доступно, иначе – регулярное выражение.
 */
function utf8_strlen($string) {
    if (function_exists('iconv_strlen')) {
        return iconv_strlen($string, 'UTF-8');
    }
    // Запасной вариант через регулярное выражение
    return preg_match_all('/./u', $string, $matches);
}

/**
 * Проверяет ФИО: только буквы, пробелы, дефис, не более 150 символов
 */
function validateFullName($value) {
    $value = trim($value);
    if ($value === '') return 'empty';
    if (utf8_strlen($value) > 150) return 'length';
    if (!preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u', $value)) return 'invalid';
    return null;
}

/**
 * Проверяет телефон: ровно 11 цифр, первая 7 или 8
 */
function validatePhone($value) {
    $value = trim($value);
    if ($value === '') return 'empty';
    $digits = preg_replace('/\D/', '', $value);
    if (!preg_match('/^[78]\d{10}$/', $digits)) return 'invalid';
    return null;
}

/**
 * Проверяет email регулярным выражением
 */
function validateEmail($value) {
    $value = trim($value);
    if ($value === '') return 'empty';
    if (!preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/u', $value)) return 'invalid';
    return null;
}

/**
 * Проверяет дату рождения: формат ГГГГ-ММ-ДД, дата не в будущем, не старше 120 лет
 */
function validateBirthDate($value) {
    if (empty($value)) return 'empty';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) return 'invalid_format';
    $parts = explode('-', $value);
    if (count($parts) != 3) return 'invalid';
    $year = (int)$parts[0];
    $month = (int)$parts[1];
    $day = (int)$parts[2];
    if (!checkdate($month, $day, $year)) return 'invalid_date';
    $date = new DateTime($value);
    $now = new DateTime();
    if ($date > $now) return 'future';
    $minDate = (new DateTime())->sub(new DateInterval('P120Y'));
    if ($date < $minDate) return 'too_old';
    return null;
}

/**
 * Проверяет пол
 */
function validateGender($value) {
    if (!in_array($value, ['male', 'female'])) return 'invalid';
    return null;
}

/**
 * Проверяет языки программирования
 */
function validateLanguages($values) {
    if (!is_array($values) || count($values) == 0) return 'empty';
    $allowed = ['Pascal','C','C++','JavaScript','PHP','Python','Java','Haskell','Clojure','Prolog','Scala','Go'];
    foreach ($values as $lang) {
        if (!in_array($lang, $allowed)) return 'invalid';
    }
    return null;
}

/**
 * Проверяет биографию
 */
function validateBio($value) {
    $value = trim($value);
    if ($value === '') return 'empty';
    if (utf8_strlen($value) > 5000) return 'length';
    return null;
}

/**
 * Проверяет чекбокс контракта
 */
function validateContract($value) {
    if ($value != '1') return 'not_checked';
    return null;
}

/**
 * Основная функция валидации всех полей.
 * Возвращает массив ошибок (ключ – имя поля, значение – код ошибки)
 */
function validateAllFields($data) {
    $errors = [];
    $fields = [
        'full_name' => 'validateFullName',
        'phone' => 'validatePhone',
        'email' => 'validateEmail',
        'birth_date' => 'validateBirthDate',
        'gender' => 'validateGender',
        'languages' => 'validateLanguages',
        'bio' => 'validateBio',
        'contract_agreed' => 'validateContract'
    ];
    foreach ($fields as $field => $validator) {
        $value = $data[$field] ?? '';
        $error = $validator($value);
        if ($error !== null) {
            $errors[$field] = $error;
        }
    }
    return $errors;
}
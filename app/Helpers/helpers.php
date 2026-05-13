<?php

// Calculate grade based on marks
function calculateGrade($marks)
{
    if ($marks >= 90) {
        return 'A+';
    } elseif ($marks >= 80) {
        return 'A';
    } elseif ($marks >= 70) {
        return 'B';
    } elseif ($marks >= 60) {
        return 'C';
    } elseif ($marks >= 50) {
        return 'D';
    } else {
        return 'Fail';
    }
}

// Return Pass or Fail based on marks
function passFail($marks)
{
    if ($marks >= 50) {
        return 'Pass';
    } else {
        return 'Fail';
    }
}

// Check scholarship eligibility
function scholarship($marks)
{
    if ($marks >= 85) {
        return 'Eligible';
    } else {
        return 'Not Eligible';
    }
}

// Check attendance status
function attendanceCheck($attendance)
{
    if ($attendance < 75) {
        return 'Low Attendance';
    } else {
        return 'Good';
    }
}

// Determine if a number is even or odd
function evenOdd($number)
{
    if ($number % 2 == 0) {
        return 'Even';
    } else {
        return 'Odd';
    }
}

// Calculate the square of a number
function calculateSquare($number)
{
    return $number * $number;
}

// Calculate BMI (Body Mass Index)
function bmiCalculator($weight, $height)
{
    return $weight / ($height * $height);
}

// Format currency in PKR
function currencyFormat($amount)
{
    return "PKR " . number_format($amount);
}

// Calculate percentage
function calculatePercentage($obtained, $total = 400)
{
    return round(($obtained / $total) * 100, 2);
}

// Greeting message
function greetingMessage($name)
{
    return "Hello, " . ucwords(strtolower($name)) . "!";
}
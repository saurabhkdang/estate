<?php
/**
 * Security Functions Test Script
 * Property Bazzar Platform
 * 
 * This script tests the security functions to ensure they work correctly.
 * Run from command line: php tests/security_test.php
 */

require_once __DIR__ . '/../includes/functions.php';

echo "=== Property Bazzar Security Functions Test ===\n\n";

// Test 1: Email Validation
echo "Test 1: Email Validation\n";
$validEmail = "test@example.com";
$invalidEmail = "invalid-email";
echo "  Valid email ($validEmail): " . (validateEmail($validEmail) ? "PASS" : "FAIL") . "\n";
echo "  Invalid email ($invalidEmail): " . (!validateEmail($invalidEmail) ? "PASS" : "FAIL") . "\n\n";

// Test 2: Phone Validation
echo "Test 2: Phone Validation\n";
$validPhone = "1234567890";
$invalidPhone = "123";
echo "  Valid phone ($validPhone): " . (validatePhone($validPhone) ? "PASS" : "FAIL") . "\n";
echo "  Invalid phone ($invalidPhone): " . (!validatePhone($invalidPhone) ? "PASS" : "FAIL") . "\n\n";

// Test 3: Price Validation
echo "Test 3: Price Validation\n";
$validPrice = 100.50;
$invalidPrice = -50;
echo "  Valid price ($validPrice): " . (validatePrice($validPrice) ? "PASS" : "FAIL") . "\n";
echo "  Invalid price ($invalidPrice): " . (!validatePrice($invalidPrice) ? "PASS" : "FAIL") . "\n\n";

// Test 4: Password Validation
echo "Test 4: Password Validation\n";
$validPassword = "Test1234";
$weakPassword = "test";
echo "  Valid password ($validPassword): " . (validatePassword($validPassword) ? "PASS" : "FAIL") . "\n";
echo "  Weak password ($weakPassword): " . (!validatePassword($weakPassword) ? "PASS" : "FAIL") . "\n\n";

// Test 5: Password Hashing and Verification
echo "Test 5: Password Hashing and Verification\n";
$password = "SecurePass123";
$hash = hashPassword($password);
echo "  Password hashed: " . (strlen($hash) > 0 ? "PASS" : "FAIL") . "\n";
echo "  Password verification (correct): " . (verifyPassword($password, $hash) ? "PASS" : "FAIL") . "\n";
echo "  Password verification (incorrect): " . (!verifyPassword("WrongPass", $hash) ? "PASS" : "FAIL") . "\n\n";

// Test 6: Text Length Validation
echo "Test 6: Text Length Validation\n";
$validText = "Hello World";
echo "  Valid text length (5-20): " . (validateTextLength($validText, 20, 5) ? "PASS" : "FAIL") . "\n";
echo "  Text too short (min 20): " . (!validateTextLength($validText, 100, 20) ? "PASS" : "FAIL") . "\n\n";

// Test 7: Integer Validation
echo "Test 7: Integer Validation\n";
$validInt = 50;
$invalidInt = "not a number";
echo "  Valid integer (1-100): " . (validateInteger($validInt, 1, 100) ? "PASS" : "FAIL") . "\n";
echo "  Invalid integer: " . (!validateInteger($invalidInt) ? "PASS" : "FAIL") . "\n\n";

// Test 8: URL Validation
echo "Test 8: URL Validation\n";
$validUrl = "https://example.com";
$invalidUrl = "not-a-url";
echo "  Valid URL ($validUrl): " . (validateUrl($validUrl) ? "PASS" : "FAIL") . "\n";
echo "  Invalid URL ($invalidUrl): " . (!validateUrl($invalidUrl) ? "PASS" : "FAIL") . "\n\n";

// Test 9: Sanitization Functions
echo "Test 9: Sanitization Functions\n";
$dirtyString = "<script>alert('xss')</script>";
$cleanString = sanitizeString($dirtyString);
echo "  String sanitization: " . ($cleanString !== $dirtyString ? "PASS" : "FAIL") . "\n";
echo "  Sanitized output: " . $cleanString . "\n\n";

// Test 10: Password Strength
echo "Test 10: Password Strength Scoring\n";
$weakPass = "weak";
$mediumPass = "Medium1";
$strongPass = "Strong1Pass!";
$weakScore = getPasswordStrength($weakPass);
$mediumScore = getPasswordStrength($mediumPass);
$strongScore = getPasswordStrength($strongPass);
echo "  Weak password strength: " . $weakScore['strength'] . " (score: " . $weakScore['score'] . ")\n";
echo "  Medium password strength: " . $mediumScore['strength'] . " (score: " . $mediumScore['score'] . ")\n";
echo "  Strong password strength: " . $strongScore['strength'] . " (score: " . $strongScore['score'] . ")\n\n";

// Test 11: Output Encoding
echo "Test 11: Output Encoding\n";
$xssAttempt = "<script>alert('xss')</script>";
$encoded = e($xssAttempt);
echo "  XSS attempt encoded: " . ($encoded !== $xssAttempt ? "PASS" : "FAIL") . "\n";
echo "  Encoded output: " . $encoded . "\n\n";

echo "=== All Tests Complete ===\n";
echo "\nNote: This is a basic test suite. For production, implement comprehensive unit tests.\n";

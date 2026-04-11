<?php

/**
 * Direct SMTP Connection Test
 * Run on remote server: php test_smtp_connection.php
 */

echo "========================================\n";
echo "SMTP Connection Diagnostic\n";
echo "========================================\n\n";

$host = 'mail.worldmakers.in';
$port = 587;
$username = 'noreply@worldmakers.in';
$password = 'P2EzIm@MWWK2W#Xx';

echo "Testing connection to {$host}:{$port}\n";
echo "Username: {$username}\n\n";

// Test 1: Check if port is open
echo "Test 1: Checking if port {$port} is open...\n";
$connection = @fsockopen($host, $port, $errno, $errstr, 10);
if (!$connection) {
    echo "✗ FAILED: Could not connect to {$host}:{$port}\n";
    echo "Error: {$errstr} ({$errno})\n";
    echo "\nPossible causes:\n";
    echo "- Firewall blocking outbound connection\n";
    echo "- SMTP server is down\n";
    echo "- Wrong port (try 465 or 587)\n";
    exit(1);
} else {
    echo "✓ Port {$port} is open\n";
    fclose($connection);
}

// Test 2: Try TLS connection
echo "\nTest 2: Testing TLS/SSL support...\n";
$context = stream_context_create([
    'ssl' => [
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true,
    ]
]);

$socket = @stream_socket_client(
    "tls://{$host}:{$port}",
    $errno,
    $errstr,
    10,
    STREAM_CLIENT_CONNECT,
    $context
);

if (!$socket) {
    echo "✗ TLS connection failed: {$errstr} ({$errno})\n";
    
    // Try without TLS on port 587
    echo "\nTrying plain connection on port 587...\n";
    $socket = @fsockopen($host, 587, $errno, $errstr, 10);
    if ($socket) {
        echo "✓ Plain connection successful\n";
        $response = fgets($socket);
        echo "Server response: {$response}\n";
        fclose($socket);
    }
} else {
    echo "✓ TLS connection successful\n";
    $response = fgets($socket);
    echo "Server greeting: {$response}\n";
    
    // Try EHLO
    fwrite($socket, "EHLO test.client\r\n");
    $response = '';
    while ($line = fgets($socket)) {
        $response .= $line;
        if (substr($line, 3, 1) == ' ') break;
    }
    echo "EHLO response:\n{$response}\n";
    
    fclose($socket);
}

// Test 3: Check DNS resolution
echo "\nTest 3: DNS Resolution...\n";
$ip = gethostbyname($host);
if ($ip === $host) {
    echo "✗ Could not resolve {$host}\n";
} else {
    echo "✓ {$host} resolves to {$ip}\n";
}

// Test 4: Check if PHP mail functions are available
echo "\nTest 4: PHP Mail Functions...\n";
if (function_exists('mail')) {
    echo "✓ mail() function is available\n";
} else {
    echo "✗ mail() function is NOT available\n";
}

if (extension_loaded('openssl')) {
    echo "✓ OpenSSL extension is loaded\n";
} else {
    echo "✗ OpenSSL extension is NOT loaded (required for TLS)\n";
}

if (extension_loaded('sockets')) {
    echo "✓ Sockets extension is loaded\n";
} else {
    echo "✗ Sockets extension is NOT loaded\n";
}

echo "\n========================================\n";
echo "Recommendations:\n";
echo "========================================\n";
echo "1. If port test fails: Check server firewall (ufw/aws-sg)\n";
echo "2. If TLS fails: Try MAIL_ENCRYPTION=null with port 587\n";
echo "3. If auth fails: Verify password at mail.worldmakers.in\n";
echo "4. Check if noreply@worldmakers.in is a valid mailbox\n";

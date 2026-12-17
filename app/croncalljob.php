<?php

// URL to be executed
$url = "https://etender.pixoustech.com/contractorReminders";

// Initialize cURL
$ch = curl_init($url);

// Set options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow redirects if any

// Execute the request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    echo 'cURL error: ' . curl_error($ch);
} else {
    // Process the response if needed
    echo "Response from the URL: " . $response;
}

// Close cURL session
curl_close($ch);

// Your existing code here...
?>
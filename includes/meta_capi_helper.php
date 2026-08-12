<?php
/**
 * Utility functions for Meta Conversions API (CAPI) integration
 */

if (!function_exists('send_meta_capi_event')) {
    /**
     * Sends a server-side event to Meta Conversions API.
     *
     * @param string $eventName The name of the standard event (e.g. PageView, Schedule, CompleteRegistration, Contact)
     * @param array $userData Optional array containing user fields (email, phone, full_name, first_name, last_name, etc.)
     * @param array $customData Optional array containing custom parameters (value, currency, content_name, etc.)
     * @param string|null $eventId Optional unique event ID for browser-server deduplication
     * @return bool True if successfully sent to Meta, false otherwise
     */
    function send_meta_capi_event($eventName, $userData = [], $customData = [], $eventId = null) {
        // Load configuration
        $pixelId = getenv('META_PIXEL_ID') ?: '1365954288003879';
        $accessToken = getenv('META_ACCESS_TOKEN');

        if (empty($accessToken)) {
            // Meta CAPI is not configured or disabled
            return false;
        }

        // 1. Prepare user data
        $formattedUserData = [];

        // Dynamic system parameters
        $formattedUserData['client_ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
        
        // Normalize IPv6 localhost loopbacks if testing locally
        if ($formattedUserData['client_ip_address'] === '::1') {
            $formattedUserData['client_ip_address'] = '127.0.0.1';
        }

        $formattedUserData['client_user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        // Read Meta browser cookies for enhanced event matching
        if (!empty($_COOKIE['_fbp'])) {
            $formattedUserData['fbp'] = $_COOKIE['_fbp'];
        }
        if (!empty($_COOKIE['_fbc'])) {
            $formattedUserData['fbc'] = $_COOKIE['_fbc'];
        } elseif (!empty($_GET['fbclid'])) {
            $formattedUserData['fbc'] = 'fb.1.' . time() . '.' . trim($_GET['fbclid']);
        }

        // PII Hashing (Meta requires SHA-256 for email, phone, name, gender, location, etc.)
        $piiFields = [
            'em' => 'email',
            'ph' => 'phone',
            'fn' => 'first_name',
            'ln' => 'last_name',
        ];

        foreach ($piiFields as $metaKey => $userKey) {
            if (!empty($userData[$userKey])) {
                $val = trim(strtolower($userData[$userKey]));
                if ($userKey === 'phone') {
                    // Remove non-numeric characters for phone normalization
                    $val = preg_replace('/\D/', '', $val);
                }
                $formattedUserData[$metaKey] = [hash('sha256', $val)];
            }
        }

        // Derive first/last name from full_name if fn/ln are not provided
        if (empty($formattedUserData['fn']) && !empty($userData['full_name'])) {
            $parts = explode(' ', trim($userData['full_name']), 2);
            $fn = trim(strtolower($parts[0]));
            $formattedUserData['fn'] = [hash('sha256', $fn)];
            
            if (isset($parts[1])) {
                $ln = trim(strtolower($parts[1]));
                if ($ln !== '') {
                    $formattedUserData['ln'] = [hash('sha256', $ln)];
                }
            }
        }

        // 2. Build Event Data payload
        // Determine request URI for event source URL
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $sourceUrl = $protocol . '://' . $host . $uri;

        $event = [
            'event_name'    => $eventName,
            'event_time'    => time(),
            'action_source' => 'website',
            'event_source_url' => $sourceUrl,
            'user_data'     => array_filter($formattedUserData),
        ];

        if ($eventId !== null) {
            $event['event_id'] = $eventId;
        }

        if (!empty($customData)) {
            $event['custom_data'] = array_filter($customData);
        }

        $payload = [
            'data' => [$event]
        ];

        // 3. Dispatch to Meta via Graph API
        $url = "https://graph.facebook.com/v19.0/{$pixelId}/events";

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $accessToken
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $errNo = curl_errno($ch);
            $errMsg = curl_error($ch);
            curl_close($ch);

            if ($errNo !== 0) {
                error_log("Meta CAPI cURL Error: " . $errMsg);
                return false;
            }

            if ($httpCode !== 200) {
                error_log("Meta CAPI Server Response Error (HTTP Code $httpCode): " . $response);
                return false;
            }

            return true;
        } catch (Exception $e) {
            error_log("Meta CAPI Exception: " . $e->getMessage());
            return false;
        }
    }
}

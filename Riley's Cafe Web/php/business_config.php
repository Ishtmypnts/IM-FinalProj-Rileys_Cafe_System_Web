<?php
// php/business_config.php
// Fetch business settings from the database or use defaults

// Default values (Fallbacks)
$default_settings = [
    'business_name' => "Riley's Cafe",
    'business_tagline' => "Handcrafted coffee • Homemade pastries • Warm atmosphere",
    'business_logo' => "image/logo2.png",
    'business_address' => "Purok-5, Parang\nJose Panganiban, Camarines Norte",
    'business_hours' => "Monday – Friday: 7:00 AM – 9:00 PM\nSaturday – Sunday: 8:00 AM – 10:00 PM",
    'contact_number' => "0926 029 4642",
    'email' => "rileycafe@gmail.com",
    'facebook_link' => "https://www.facebook.com/profile.php?id=100089683431533",
    'instagram_link' => "#",
    'tiktok_link' => "#"
];

// Initialize $business with defaults
$business = $default_settings;

if (isset($conn)) {
    try {
        $result = $conn->query("SELECT * FROM business_settings WHERE business_id = 1 LIMIT 1");
        if ($result && $result->num_rows > 0) {
            $db_settings = $result->fetch_assoc();
            
            // Merge DB settings with defaults (to handle potential NULLs in DB)
            foreach ($db_settings as $key => $value) {
                if (!empty($value) && array_key_exists($key, $business)) {
                    $business[$key] = $value;
                }
            }
        }
    } catch (Exception $e) {
        error_log("Error fetching business settings: " . $e->getMessage());
    }
}

// Helper function for safe output
function get_business($key) {
    global $business;
    if (!isset($business[$key])) return '';
    
    $value = $business[$key];
    
    // Special handling for logo if it's stored as base64 in the database
    if ($key === 'business_logo' && !empty($value)) {
        // If it's a base64 string without prefix, add it.
        if (strpos($value, 'data:image') !== 0) {
            // Check for common image format headers in base64
            if (strpos($value, 'iVBORw0K') === 0) {
                // PNG
                return 'data:image/png;base64,' . $value;
            } elseif (strpos($value, '/9j/') === 0) {
                // JPEG
                return 'data:image/jpeg;base64,' . $value;
            } elseif (strpos($value, 'PHN2Z') === 0) {
                // SVG
                return 'data:image/svg+xml;base64,' . $value;
            }
        }
    }
    
    return htmlspecialchars($value);
}

// Helper function for text with newlines (address, hours)
function get_business_nl($key) {
    global $business;
    return isset($business[$key]) ? nl2br(htmlspecialchars($business[$key])) : '';
}
?>

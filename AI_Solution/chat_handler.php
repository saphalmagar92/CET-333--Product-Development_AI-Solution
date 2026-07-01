<?php
// 1. YOUR API KEY (Paste your AQ... or AIza... key here)
$api_key = "AIzaSyBn-24H4sh01h6EECZvUwRoPSK7-Awe7Jw"; 

// 2. THE URL
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $api_key;

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = $input['message'] ?? '';
$text = strtolower($userMessage);

// --- SMART LOCAL BACKUP LOGIC ---
// If the API fails, the bot uses these professional replies
$local_replies = [
    "sunderland" => "AI-Solution is proudly based in Sunderland, UK. We innovate locally to deliver global impact for the digital employee experience.",
    "dex" => "Digital Employee Experience (DEX) is our specialty. We leverage AI to proactively solve software issues before they impact your staff.",
    "prototype" => "We provide affordable AI-powered prototyping to speed up engineering and design innovation. It is one of our unique selling points!",
    "hello" => "Hello! I am the AI-Solution Virtual Assistant. How can I help you innovate today?",
    "hi" => "Hi there! Are you interested in our Sunderland-based software solutions?",
    "price" => "Our prototyping solutions are very affordable. Please use our 'Contact Us' form for a specific project quote.",
    "who are you" => "I am the AI-Solution Assistant. I help industries with software solutions to address DEX issues and speed up innovation."
];

// --- TRY GOOGLE API ---
$data = ["contents" => [["parts" => [["text" => "You are an AI for AI-Solution in Sunderland. Answer concisely: " . $userMessage]]]]];
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Don't wait more than 5 seconds

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response, true);

// Check if Google successfully replied
if ($httpCode == 200 && isset($result['candidates'][0]['content']['parts'][0]['text'])) {
    $aiReply = $result['candidates'][0]['content']['parts'][0]['text'];
    echo json_encode(['reply' => $aiReply]);
} else {
    // --- API FAILED: USE SMART LOCAL BACKUP ---
    $finalReply = "That's an interesting point! AI-Solution specializes in proactive DEX software and affordable prototyping. How can I support your project further?";

    foreach ($local_replies as $key => $val) {
        if (strpos($text, $key) !== false) {
            $finalReply = $val;
            break;
        }
    }
    echo json_encode(['reply' => $finalReply]);
}
?>
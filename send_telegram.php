<?php
// ✅ Telegram Bot Setup
$botToken = "8275240745:AAEuNjaSUuJbgUWlHgoBJ5kJ0dhPKpfrIKk"; // Your bot token from BotFather
$chatID   = "1024693924"; // Your chat ID from @userinfobot

function sendToTelegram($message) {
    global $botToken, $chatID;

    // Correct Telegram API URL 👇
    $url = "https://api.telegram.org/bot$botToken/sendMessage";

    $data = [
        'chat_id' => $chatID,
        'text' => $message,
        'parse_mode' => 'HTML'
    ];

    $options = [
        'http' => [
            'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($data)
        ]
    ];

    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === FALSE) {
        echo "❌ Failed to send message.";
    } else {
        echo "✅ Telegram message sent successfully!";
    }
}

// 🧠 For quick testing — you can remove this after verifying
sendToTelegram("🚗 DIPMAS test: Telegram connection successful!");
?>

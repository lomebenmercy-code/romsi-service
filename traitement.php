<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '{"success":false,"message":"Méthode non autorisée"}';
    exit;
}

$nom = trim($_POST['nom'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($nom === '' || $contact === '' || $message === '') {
    echo '{"success":false,"message":"Tous les champs sont obligatoires"}';
    exit;
}

// Sauvegarde locale
$ligne = date('d/m/Y H:i') . " | $nom | $contact | $message\n";
file_put_contents('messages.txt', $ligne, FILE_APPEND | LOCK_EX);

// Envoi Telegram avec cURL (compatible InfinityFree)
$token = "8760735188:AAGfWMHbgHNUoCWE2ZkwyIPltiKehKZVkTs";
$chatId = "8424195061";
$texte = "📩 Nouveau message RS\n👤 $nom\n📞 $contact\n💬 $message";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot$token/sendMessage");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'chat_id' => $chatId,
    'text' => $texte
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_exec($ch);
curl_close($ch);

echo '{"success":true,"message":"Message envoyé avec succès !"}';
?>

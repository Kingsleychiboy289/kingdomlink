<?php
session_start();
require_once __DIR__ . '/core/database.php';

$loggedInUser = $_SESSION['user'] ?? null;
if (!$loggedInUser) {
    die("❌ You must be logged in.");
}
echo "<pre>";
print_r($_SESSION['user']);
echo "</pre>";

// Automatically assign mentor_id for mentees if not passed in URL
$recipientId = isset($_GET['recipient_id']) ? (int)$_GET['recipient_id'] : 0;

// 🛠️ Try to auto-assign mentor ID if user is a mentee and recipient is not provided
if ($recipientId === 0 && isset($loggedInUser['mentor_id']) && $loggedInUser['mentor_id'] > 0) {
    $recipientId = $loggedInUser['mentor_id'];
}

// Final validation
if (!$recipientId || $recipientId === $loggedInUser['id']) {
    echo "❌ Invalid recipient ID in URL.<br><br>";
    echo "Logged in User ID: " . $loggedInUser['id'] . "<br>";
    echo "Recipient ID: " . $recipientId;
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Mentor Chat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    const loggedInUserId = <?= json_encode($loggedInUser['id']) ?>;
    const recipientId = <?= json_encode($recipientId) ?>;
  </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-white">
  <div class="flex h-screen">
    <div class="w-1/4 bg-white dark:bg-gray-800 p-4 border-r border-gray-300 dark:border-gray-700">
      <h2 class="text-xl font-bold mb-4">Mentor Chat</h2>
      <p class="text-sm">Chatting with mentor ID: <strong><?= htmlspecialchars($recipientId) ?></strong></p>
      <a href="/kingdomlink/mentee/chat.php?recipient_id=<?= $mentorId ?>" class="btn bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Message Mentor</a>
    </div>

    <div class="w-3/4 flex flex-col">
      <div id="messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-white dark:bg-gray-800"></div>
      <div class="p-4 border-t border-gray-300 dark:border-gray-700">
        <form id="messageForm" class="flex gap-2">
          <input type="text" id="messageInput" class="flex-1 px-4 py-2 border rounded" placeholder="Type your message..." />
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Send</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    async function fetchMessages() {
      try {
        const res = await fetch(`/kingdomlink/api/chat/get_messages.php?recipient_id=${recipientId}`);
        const data = await res.json();

        if (!data.success) {
          document.getElementById('messages').innerHTML = `<p class="text-red-500">${data.message}</p>`;
          return;
        }

        const messagesContainer = document.getElementById('messages');
        messagesContainer.innerHTML = '';
        data.messages.forEach(msg => {
          const isMine = msg.sender_id == loggedInUserId;
          const align = isMine ? 'justify-end' : 'justify-start';
          const bubbleColor = isMine ? 'bg-blue-600 text-white' : 'bg-gray-200 text-black';

          const msgEl = document.createElement('div');
          msgEl.className = `flex ${align}`;
          msgEl.innerHTML = `<div class="px-4 py-2 rounded mb-1 max-w-xs ${bubbleColor}">${msg.message}</div>`;
          messagesContainer.appendChild(msgEl);
        });

        messagesContainer.scrollTop = messagesContainer.scrollHeight;
      } catch (error) {
        document.getElementById('messages').innerHTML = `<p class="text-red-500">Error loading messages.</p>`;
      }
    }

    document.getElementById('messageForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const message = document.getElementById('messageInput').value.trim();
      if (!message) return;

      try {
        const res = await fetch('/kingdomlink/api/chat/post_messages.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ recipient_id: recipientId, message })
        });

        const data = await res.json();
        if (data.success) {
          document.getElementById('messageInput').value = '';
          fetchMessages();
        } else {
          alert("❌ " + data.message);
        }
      } catch (err) {
        alert("Network error while sending message.");
      }
    });

    setInterval(fetchMessages, 3000);
    fetchMessages();
  </script>
</body>
</html>

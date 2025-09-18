async function fetchMessages() {
  const res = await fetch(`../api/chat/get_messages.php?group_id=${groupId}`);
  const data = await res.json();
  const box = document.getElementById('chatBox');
  box.innerHTML = '';
  data.forEach(msg => {
    const div = document.createElement('div');
    div.className = msg.user_id == userId ? 'text-right' : 'text-left';
    div.innerHTML = `
      <div class="inline-block bg-${msg.user_id == userId ? 'purple' : 'gray'}-200 text-${msg.user_id == userId ? 'white' : 'gray-900'} px-4 py-2 rounded-lg max-w-xs">
        <span class="block font-semibold">${msg.name}</span>
        <span>${msg.message}</span>
        <div class="text-xs mt-1 text-gray-600">${msg.time}</div>
      </div>
    `;
    box.appendChild(div);
  });
  box.scrollTop = box.scrollHeight;
}

document.getElementById('messageForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const input = document.getElementById('messageInput');
  const msg = input.value.trim();
  if (!msg) return;

  await fetch('../api/chat/send_message.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ group_id: groupId, message: msg })
  });
  input.value = '';
  fetchMessages();
});

setInterval(fetchMessages, 2000);
fetchMessages();

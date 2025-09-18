document.addEventListener('DOMContentLoaded', () => {
  // Load mentees and tasks on page load
  loadMenteesForTaskSelect();
  loadMenteeTaskList();

  // Attach button click handlers
  const addMenteeForm = document.getElementById('addMenteeForm');
  const createGroupForm = document.getElementById('createGroupForm');
  const postVerseForm = document.getElementById('postVerseForm');
  const assignTaskForm = document.getElementById('assignTaskForm');

  if (addMenteeForm) addMenteeForm.addEventListener('submit', addMentee);
  if (createGroupForm) createGroupForm.addEventListener('submit', createGroup);
  if (postVerseForm) postVerseForm.addEventListener('submit', postVerse);
  if (assignTaskForm) assignTaskForm.addEventListener('submit', assignTask);
});

async function addMentee(e) {
  e.preventDefault();
  const name = document.getElementById('menteeName').value.trim();
  const email = document.getElementById('menteeEmail').value.trim();

  if (!name || !email) return alert('Please fill in all mentee fields.');

  const res = await fetch('/kingdomlink/api/mentees/add_mentee.php', {
    method: 'POST',
    body: JSON.stringify({ name, email }),
    headers: { 'Content-Type': 'application/json' }
  });

  const result = await res.json();
  if (result.success) {
    alert('Mentee added!');
    document.getElementById('addMenteeForm').reset();
    loadMenteesForTaskSelect(); // Refresh select list
  } else {
    alert(result.message || 'Failed to add mentee.');
  }
}

async function createGroup(e) {
  e.preventDefault();
  const name = document.getElementById('groupName').value.trim();

  if (!name) return alert('Enter a group name.');

  const res = await fetch('/kingdomlink/api/groups/create_group.php', {
    method: 'POST',
    body: JSON.stringify({ name }),
    headers: { 'Content-Type': 'application/json' }
  });

  const result = await res.json();
  if (result.success) {
    alert('Group created!');
    document.getElementById('createGroupForm').reset();
  } else {
    alert(result.message || 'Failed to create group.');
  }
}

async function postVerse(e) {
  e.preventDefault();
  const title = document.getElementById('verseTitle').value.trim();
  const content = document.getElementById('verseContent').value.trim();

  if (!title || !content) return alert('Fill in verse title and content.');

  const res = await fetch('/kingdomlink/api/verses/post_verse.php', {
    method: 'POST',
    body: JSON.stringify({ title, content }),
    headers: { 'Content-Type': 'application/json' }
  });

  const result = await res.json();
  if (result.success) {
    alert('Verse posted!');
    document.getElementById('postVerseForm').reset();
  } else {
    alert(result.message || 'Failed to post verse.');
  }
}

async function assignTask(e) {
  e.preventDefault();
  const menteeId = document.getElementById('menteeSelect').value;
  const title = document.getElementById('taskTitle').value.trim();
  const description = document.getElementById('taskDesc').value.trim();

  if (!menteeId || !title || !description) {
    return alert('Please fill all task fields.');
  }

  const res = await fetch('/kingdomlink/api/tasks/assign_task.php', {
    method: 'POST',
    body: JSON.stringify({ mentee_id: menteeId, title, description }),
    headers: { 'Content-Type': 'application/json' }
  });

  const result = await res.json();
  if (result.success) {
    alert('Task assigned!');
    document.getElementById('assignTaskForm').reset();
    loadMenteeTaskList(); // Refresh task list
  } else {
    alert(result.message || 'Failed to assign task.');
  }
}

async function loadMenteesForTaskSelect() {
  const res = await fetch('/kingdomlink/api/mentees/get_mentees.php');
  const mentees = await res.json();
  const select = document.getElementById('menteeSelect');

  select.innerHTML = '<option value="">Select Mentee</option>'; // Clear previous

  mentees.forEach(m => {
    const opt = document.createElement('option');
    opt.value = m.id;
    opt.textContent = m.name;
    select.appendChild(opt);
  });
}

async function loadMenteeTaskList() {
  const res = await fetch('/kingdomlink/api/tasks/get_tasks.php');
  const tasks = await res.json();
  const container = document.getElementById('menteeTaskList');
  container.innerHTML = '';

  if (!tasks.length) {
    container.innerHTML = '<div class="text-gray-500">No tasks assigned yet.</div>';
    return;
  }

  tasks.forEach(task => {
    const div = document.createElement('div');
    div.className = "p-3 bg-white rounded shadow mb-2";
    div.innerHTML = `
      <div><strong>${task.mentee_name}</strong></div>
      <div class="text-sm">${task.title} — ${task.description}</div>`;
    container.appendChild(div);
  });
}
async function loadMenteesForGroupSelect() {
  const res = await fetch('/kingdomlink/api/mentees/get_mentees.php');
  const mentees = await res.json();
  const select = document.getElementById('groupMenteeSelect');

  select.innerHTML = '<option value="">Select Mentee</option>'; // Clear previous

  mentees.forEach(m => {
    const opt = document.createElement('option');
    opt.value = m.id;
    opt.textContent = m.name;
    select.appendChild(opt);
  });
}
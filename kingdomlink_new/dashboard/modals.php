<!-- Add Mentee Modal -->
<div id="menteeModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-40 flex items-center justify-center">
  <form onsubmit="addMentee(event)" class="bg-white dark:bg-gray-800 p-6 rounded shadow-lg w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">Add Mentee</h2>
    <input type="text" id="menteeName" placeholder="Full name" class="w-full p-2 mb-3 border rounded" required>
    <input type="email" id="menteeEmail" placeholder="Email address" class="w-full p-2 mb-3 border rounded" required>
    <div class="text-right">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add</button>
    </div>
  </form>
</div>


<!-- Post Verse Modal -->
<div id="verseModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-40 flex items-center justify-center">
  <form onsubmit="postVerse(event)" class="bg-white dark:bg-gray-800 p-6 rounded shadow-lg w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">Post Verse</h2>
    <input type="text" id="verseBook" placeholder="Book (e.g., John)" class="w-full p-2 mb-3 border rounded" required>
    <input type="text" id="verseChapter" placeholder="Chapter:Verse (e.g., 3:16)" class="w-full p-2 mb-3 border rounded" required>
    <textarea id="verseText" placeholder="Verse content" class="w-full p-2 mb-3 border rounded" rows="4" required></textarea>
    <div class="text-right">
      <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Post</button>
    </div>
  </form>
</div>


<!-- Group Modal -->
<div id="groupModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
  <div class="bg-white rounded-lg p-6 w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Create Group</h2>
    <form id="groupForm">
      <input type="text" name="name" placeholder="Group Name" required class="w-full p-3 border rounded mb-4">
      <textarea name="description" placeholder="Group Description" required class="w-full p-3 border rounded mb-4"></textarea>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create</button>
      <button type="button" onclick="toggleGroupModal()" class="ml-2 px-4 py-2 rounded border">Cancel</button>
    </form>
    <div id="groupMsg" class="mt-2 text-sm"></div>
  </div>
</div>

<!-- Assign Task Modal -->
<div id="assignModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-40 flex items-center justify-center">
  <form onsubmit="assignTask(event)" class="bg-white dark:bg-gray-800 p-6 rounded shadow-lg w-full max-w-md">
    <h2 class="text-xl font-semibold mb-4 text-gray-900 dark:text-white">Assign Task</h2>
    <select id="menteeSelect" class="w-full p-2 mb-3 border rounded" required></select>
    <input type="text" id="taskTitle" placeholder="Task Title" class="w-full p-2 mb-3 border rounded" required>
    <textarea id="taskDesc" placeholder="Task Description" class="w-full p-2 mb-3 border rounded" rows="4" required></textarea>
    <div class="text-right">
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Assign</button>
    </div>
  </form>
</div>

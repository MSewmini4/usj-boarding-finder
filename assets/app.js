// Shared helpers used by every page
async function api(url, method = 'GET', data) {
  const res = await fetch('api/' + url, {
    method,
    headers: {'Content-Type': 'application/json', 'X-CSRF-Token': document.querySelector('meta[name=csrf]').content},
    body: data ? JSON.stringify(data) : undefined
  });
  const json = await res.json().catch(() => ({error: 'Unexpected server response.'}));
  if (!res.ok) { say(json.error, 'danger'); throw new Error(json.error); }
  return json;
}
function say(text, type = 'success') {
  const box = document.getElementById('msg');
  box.className = 'alert alert-' + type;
  box.textContent = text;
  setTimeout(() => box.className = '', 4000);
}
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
const formData = f => Object.fromEntries(new FormData(f));
async function logout() { await api('auth.php?action=logout', 'POST', {}); location = 'index.php'; }

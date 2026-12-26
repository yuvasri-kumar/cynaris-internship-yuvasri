<!doctype html><html><head><meta charset="utf-8"><title>Task API demo</title></head><body><h1>Task API demo</h1>
<p>Paste a Sanctum bearer token in the input, then load tasks.</p>
<input id="token" placeholder="API token"><button onclick="loadTasks()">Load tasks</button><pre id="output"></pre>
<script>
async function loadTasks(){const token=document.getElementById('token').value;const r=await fetch('/api/tasks',{headers:{'Accept':'application/json','Authorization':'Bearer '+token}});document.getElementById('output').textContent=JSON.stringify(await r.json(),null,2);}
</script></body></html>
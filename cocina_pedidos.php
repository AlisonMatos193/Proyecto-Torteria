<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>4 Fantásticos - Monitor Cocina</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
  /* ── AQUÍ ESTÁ EL DISEÑO DE LAS COLUMNAS QUE FALTABA ── */
  .board { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; align-items: start; }
  .col { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 16px; min-height: 500px; display: flex; flex-direction: column; }
  .col-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-weight: 800; font-size: 14px; letter-spacing: 0.5px; }
  .col-count { background: var(--surface2); padding: 4px 10px; border-radius: 12px; font-size: 12px; }
  .tk { background: var(--bg); border: 1px solid var(--border); border-radius: 12px; padding: 16px; margin-bottom: 16px; transition: transform 0.2s, box-shadow 0.2s; position: relative; overflow: hidden; }
  .tk:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
  .dot { width: 10px; height: 10px; border-radius: 50%; }
  .col-body { flex: 1; }
</style>
</head>
<body>

<div id="notif"></div>

<div id="app">
  <div id="sidebar">
    <div class="sb-logo"><h1>4 Fantásticos</h1><span>Sistema de Gestión</span></div>
    <div class="sb-user"><div class="av" style="background:var(--green)">C</div><div><div class="un">Cocina Activa</div><div class="ur" style="color:var(--green)">COCINA</div></div></div>
    <nav id="nav">
      <div class="nav-sec">
        <div class="nav-lbl">Estación</div>
        <div class="ni active"><span class="ic">👨‍🍳</span> Tablero de Órdenes</div>
        <div class="ni" onclick="openHistorial()"><span class="ic">📚</span> Historial de Hoy</div>
      </div>
    </nav>
    <div class="sb-foot"><button class="logout" onclick="window.location.href='index.php'">⬅ Volver al inicio</button></div>
  </div>

  <div id="main">
    <div class="topbar">
      <div class="pg-title">Monitor de Cocina</div>
      <div style="color:var(--muted); font-size:12px;">Toca una tarjeta para avanzar su estado</div>
    </div>
    <div class="content" style="padding:20px;">
      <!-- LAS 3 COLUMNAS DE LA COCINA -->
      <div class="board">
        <div class="col"><div class="col-head"><div style="display:flex;align-items:center;gap:8px;"><div class="dot bg-re"></div><span style="color:var(--red)">POR PREPARAR</span></div><div class="col-count" id="c-rec">0</div></div><div class="col-body" id="col-recibido"></div></div>
        <div class="col"><div class="col-head"><div style="display:flex;align-items:center;gap:8px;"><div class="dot bg-or"></div><span style="color:#f59e0b">PREPARANDO</span></div><div class="col-count" id="c-prep">0</div></div><div class="col-body" id="col-preparando"></div></div>
        <div class="col"><div class="col-head"><div style="display:flex;align-items:center;gap:8px;"><div class="dot bg-gr"></div><span style="color:var(--green)">LISTO</span></div><div class="col-count" id="c-list">0</div></div><div class="col-body" id="col-listo"></div></div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Historial -->
<div class="mo" id="mo-historial">
  <div class="md" style="max-width: 600px; width: 100%;">
    <div class="md-title">📚 Historial de Comidas que ya salieron</div>
    <div id="historial-lista" style="max-height: 400px; overflow-y: auto;"></div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-historial')">Cerrar</button></div>
  </div>
</div>

<script>
let pedidos = [];

// RADAR: LEE LA BASE DE DATOS CADA 3 SEGUNDOS
function fetchPedidos() {
  fetch('obtener_pedidos.php')
  .then(r => r.json())
  .then(data => {
    if(!data.error) {
      pedidos = data;
      renderBoard(); 
    }
  })
  .catch(e => console.error("Error leyendo DB en cocina:", e));
}

document.addEventListener('DOMContentLoaded', () => { 
  fetchPedidos(); 
  setInterval(fetchPedidos, 3000); 
});

function showNotif(msg,type='info'){const n=document.createElement('div'); n.className=`notif-item ${type}`; n.textContent=msg; document.getElementById('notif').appendChild(n); setTimeout(()=>n.remove(),3500);}

function renderBoard() {
  const recibidos = pedidos.filter(p => p.estado === 'recibido');
  const preparando = pedidos.filter(p => p.estado === 'preparando');
  const listos = pedidos.filter(p => p.estado === 'listo');
  
  document.getElementById('c-rec').textContent = recibidos.length;
  document.getElementById('c-prep').textContent = preparando.length;
  document.getElementById('c-list').textContent = listos.length;
  
  renderCol('col-recibido', recibidos, 'TOCA PARA PREPARAR ➔');
  renderCol('col-preparando', preparando, 'TOCA SI ESTÁ LISTO ➔');
  renderCol('col-listo', listos, '✓ TERMINADO', true);
}

function renderCol(colId, list, actionText, isDone=false) {
  const el = document.getElementById(colId);
  if(!list.length) { el.innerHTML = '<div style="color:var(--muted); font-size:12px; text-align:center; margin-top:20px;">Sin órdenes en esta estación</div>'; return; }
  
  el.innerHTML = list.map(p => {
    const isDom = p.tipo === 'domicilio';
    const isLlevar = p.tipo === 'llevar';
    const bColor = p.estado === 'recibido' ? 'var(--red)' : p.estado === 'preparando' ? '#f59e0b' : 'var(--green)';
    
    return `
    <div class="tk" style="border-left: 4px solid ${bColor}; cursor: ${isDone ? 'default' : 'pointer'}" ${!isDone ? `onclick="avanzarEstado('${p.id}', '${p.estado}')"` : ''}>
      <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
        <span style="font-weight:800; font-size:15px;">${p.id}</span>
        <span class="badge ${isDom ? 'bg-pu' : isLlevar ? 'bg-bl' : ''}" style="${!isDom && !isLlevar ? 'background:var(--surface2); color:var(--text)' : ''}">${p.tipo.toUpperCase()}</span>
      </div>
      <div style="font-size:12px; color:var(--muted); margin-bottom:12px; padding-bottom:12px; border-bottom:1px dashed var(--border);">Cliente: ${p.cliente}</div>
      <div style="margin-bottom:12px;">
        ${p.items.map(it => `
          <div style="margin-bottom:8px;">
            <div style="font-weight:700; font-size:13px; color:var(--text);"><span style="color:var(--accent); margin-right:4px;">${it.qty}×</span> ${it.nom}</div>
            ${it.sin && it.sin.length ? `<div style="display:inline-block; background:rgba(239,68,68,0.2); color:var(--red); padding:2px 6px; border-radius:4px; font-size:10px; font-weight:700; margin-top:4px;">sin: ${it.sin.join(', ')}</div>` : ''}
            ${it.extra && it.extra.length ? `<div style="display:inline-block; background:rgba(59,130,246,0.2); color:#3b82f6; padding:2px 6px; border-radius:4px; font-size:10px; font-weight:700; margin-top:4px;">${it.extra.join(', ')}</div>` : ''}
            ${it.nota ? `<div style="font-size:11px; color:var(--muted); margin-top:4px; font-style:italic;">— ${it.nota}</div>` : ''}
          </div>
        `).join('')}
      </div>
      ${p.notas ? `<div style="background:rgba(168,85,247,0.1); color:var(--accent); padding:8px; border-radius:6px; font-size:11px; font-weight:700; margin-bottom:12px;">💬 ${p.notas}</div>` : ''}
      <div style="display:flex; justify-content:space-between; align-items:center; font-size:11px; font-weight:700; color:var(--muted);">
        <span style="display:flex; align-items:center; gap:4px;">⏱️ ${p.hora}</span>
        <span style="color:${isDone ? 'var(--green)' : 'var(--accent)'}">${actionText}</span>
      </div>
    </div>
    `;
  }).join('');
}

// ENVÍA EL CAMBIO DE ESTADO A LA BD
function avanzarEstado(id, currentState) {
  let newState = '';
  if (currentState === 'recibido') newState = 'preparando';
  else if (currentState === 'preparando') newState = 'listo';
  else return;

  fetch('actualizar_estado.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({id: id, estado: newState})
  })
  .then(() => {
    showNotif(`Orden movida a ${newState.toUpperCase()}`, 'success');
    fetchPedidos(); // Refresca los datos al instante
  });
}

function openMo(id){ document.getElementById(id).classList.add('open'); }
function closeMo(id){ document.getElementById(id).classList.remove('open'); }

function openHistorial() {
  const lista = document.getElementById('historial-lista');
  const terminados = pedidos.filter(p => p.estado === 'entregado' || p.estado === 'cancelado');
  
  if(!terminados.length) {
    lista.innerHTML = '<p style="color:var(--muted); text-align:center;">No hay historial de comidas entregadas aún.</p>';
  } else {
    lista.innerHTML = terminados.reverse().map(p => `
      <div style="background:var(--surface2); padding:12px; border-radius:8px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center;">
        <div>
          <b style="font-size:14px;">${p.id} - ${p.cliente}</b>
          <div style="font-size:11px; color:var(--muted); margin-top:4px;">${p.items.length} productos | ${p.hora}</div>
        </div>
        <span class="badge ${p.estado === 'cancelado' ? 'bg-re' : 'bg-gr'}">${p.estado.toUpperCase()}</span>
      </div>
    `).join('');
  }
  openMo('mo-historial');
}
</script>
</body>
</html>
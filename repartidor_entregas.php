<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>4 Fantásticos - Repartidor</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
  .rep-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 20px; margin-bottom: 16px; display: flex; flex-direction: column; gap: 12px; transition: transform 0.2s; }
  .rep-card:hover { transform: translateY(-2px); border-color: var(--accent); }
  .rep-head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border); padding-bottom: 12px; }
  .r-id { font-size: 18px; font-weight: 800; color: var(--text); }
  .r-time { font-size: 12px; color: var(--muted); display: flex; align-items: center; gap: 4px; }
  .r-dir { background: var(--surface2); padding: 12px; border-radius: 8px; font-size: 14px; line-height: 1.5; color: var(--text); }
  .r-pago { font-size: 14px; font-weight: 800; padding: 10px; border-radius: 8px; text-align: center; }
  .pago-efectivo { background: rgba(16, 185, 129, 0.1); color: var(--green); border: 1px dashed var(--green); }
  .pago-pagado { background: rgba(59, 130, 246, 0.1); color: #3b82f6; border: 1px dashed #3b82f6; }
</style>
</head>
<body>

<div id="notif"></div>

<div id="app">
  <div id="sidebar">
    <div class="sb-logo"><h1>4 Fantásticos</h1><span>Sistema de Gestión</span></div>
    <div class="sb-user"><div class="av" style="background:#3b82f6">R</div><div><div class="un">Repartidor Activo</div><div class="ur" style="color:#3b82f6">REPARTIDOR</div></div></div>
    <nav id="nav">
      <div class="nav-sec">
        <div class="nav-lbl">Logística y Rutas</div>
        <div class="ni active" id="ni-pendientes" onclick="setVista('pendientes')"><span class="ic">🛵</span> Entregas Pendientes</div>
        <div class="ni" id="ni-historial" onclick="setVista('historial')"><span class="ic">🗺️</span> Historial de Viajes</div>
      </div>
    </nav>
    <div class="sb-foot"><button class="logout" onclick="window.location.href='index.php'">⬅ Volver al inicio</button></div>
  </div>

  <div id="main">
    <div class="topbar"><div class="pg-title" id="pg-title">Entregas Pendientes (Listas en Cocina)</div></div>
    <div class="content" id="content" style="padding: 20px; max-width: 800px; margin: 0 auto;">
      <div id="lista-rutas"></div>
    </div>
  </div>
</div>

<script>
let pedidos = [];
let vistaActual = 'pendientes';

// 🚀 RADAR: LEE LA BASE DE DATOS CADA 3 SEGUNDOS
function fetchPedidos() {
  fetch('obtener_pedidos.php')
  .then(r => r.json())
  .then(data => {
    if(!data.error) {
      pedidos = data;
      renderVista(); 
    }
  })
  .catch(e => console.error("Error leyendo DB en repartidor:", e));
}

document.addEventListener('DOMContentLoaded', () => { 
  fetchPedidos(); 
  setInterval(fetchPedidos, 3000); 
});

function showNotif(msg,type='info'){const n=document.createElement('div'); n.className=`notif-item ${type}`; n.textContent=msg; document.getElementById('notif').appendChild(n); setTimeout(()=>n.remove(),3500);}

function setVista(vista) {
  vistaActual = vista;
  document.querySelectorAll('.ni').forEach(n => n.classList.remove('active'));
  document.getElementById('ni-' + vista).classList.add('active');
  document.getElementById('pg-title').textContent = vista === 'pendientes' ? 'Entregas Pendientes (Listas en Cocina)' : 'Historial de Viajes (Hoy)';
  renderVista();
}

function renderVista() {
  const el = document.getElementById('lista-rutas');
  
  if (vistaActual === 'pendientes') {
    // FILTRO: Solo a domicilio Y que estén listos en cocina
    const pendientes = pedidos.filter(p => p.tipo === 'domicilio' && p.estado === 'listo');
    
    if(!pendientes.length) {
      el.innerHTML = '<div class="empty" style="margin-top:50px;"><span>🛵</span><p>No hay pedidos listos para salir a ruta</p></div>';
      return;
    }
    
    el.innerHTML = pendientes.map(p => {
      const debeCobrar = p.pago === 'Efectivo';
      return `
      <div class="rep-card">
        <div class="rep-head">
          <div>
            <div class="r-id">${p.id} · ${p.cliente}</div>
            <div class="r-time">⏱️ Salió de cocina a las ${p.hora}</div>
          </div>
          <div style="text-align:right;">
            <div style="font-size:12px; color:var(--muted); margin-bottom:4px;">Total del pedido</div>
            <div style="font-size:20px; font-weight:900; color:var(--accent);">$${p.total}</div>
          </div>
        </div>
        
        <div class="r-dir">
          <div style="font-weight:700; margin-bottom:6px; color:var(--accent);">📍 Dirección de Entrega:</div>
          ${p.dirInfo || 'Sin dirección registrada. Preguntar a caja.'}
        </div>
        
        <div class="r-pago ${debeCobrar ? 'pago-efectivo' : 'pago-pagado'}">
          ${debeCobrar ? `💵 PAGO EN EFECTIVO: DEBES COBRAR $${p.total}` : `💳 PAGO POR ${p.pago.toUpperCase()}: YA ESTÁ PAGADO`}
        </div>
        
        <button class="btn btn-primary" style="width:100%; justify-content:center; padding:16px; font-size:16px; margin-top:8px;" onclick="marcarEntregado('${p.id}')">
          ✓ Marcar como ENTREGADO
        </button>
      </div>`;
    }).join('');
    
  } else {
    // VISTA HISTORIAL
    const historial = pedidos.filter(p => p.tipo === 'domicilio' && p.estado === 'entregado').reverse();
    
    if(!historial.length) {
      el.innerHTML = '<div class="empty" style="margin-top:50px;"><span>🗺️</span><p>Aún no has entregado ningún pedido hoy</p></div>';
      return;
    }
    
    el.innerHTML = historial.map(p => `
      <div style="background:var(--surface2); padding:16px; border-radius:12px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center;">
        <div>
          <b style="font-size:15px; color:var(--text);">${p.id} · ${p.cliente}</b>
          <div style="font-size:12px; color:var(--muted); margin-top:4px;">${p.dirInfo}</div>
        </div>
        <div style="text-align:right;">
          <span class="badge bg-gr">ENTREGADO</span>
          <div style="font-size:12px; font-weight:700; color:var(--accent); margin-top:6px;">$${p.total} (${p.pago})</div>
        </div>
      </div>
    `).join('');
  }
}

// 🚀 ENVÍA EL CAMBIO DE ESTADO A LA BD
function marcarEntregado(id) {
  if(confirm('¿Estás seguro de que ya entregaste este pedido al cliente?')) {
    fetch('actualizar_estado.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({id: id, estado: 'entregado'})
    })
    .then(() => {
      showNotif('¡Viaje completado exitosamente!', 'success');
      fetchPedidos(); // Refresca la pantalla y quita el pedido de pendientes
    })
    .catch(e => showNotif('Error de red al actualizar', 'error'));
  }
}
</script>
</body>
</html>
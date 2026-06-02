<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>4 Fantásticos - Panel Mesero</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div id="notif"></div>

<div id="app">
  <div id="sidebar">
    <div class="sb-logo"><h1>4 Fantásticos</h1><span>Sistema de Gestión</span></div>
    <div class="sb-user"><div class="av">M</div><div><div class="un">Mesero Activo</div><div class="ur">MESERO</div></div></div>
    <nav id="nav">
      <div class="nav-sec">
        <div class="nav-lbl">Mi turno</div>
        <div class="ni active" id="ni-mis-pedidos" onclick="navigateTo('mis-pedidos')"><span class="ic">📋</span> Mis Pedidos</div>
        <div class="ni" id="ni-nuevo-pedido" onclick="openMoPedido()"><span class="ic">➕</span> Nuevo Pedido</div>
      </div>
    </nav>
    <div class="sb-foot"><button class="logout" onclick="window.location.href='index.php'">⬅ Volver al inicio</button></div>
  </div>

  <div id="main">
    <div class="topbar"><div class="pg-title" id="pg-title">Mis Pedidos</div></div>
    <div class="content" id="content">
      <div id="mis-ped-lista"></div>
    </div>
  </div>
</div>

<!-- ════ MODAL NUEVO PEDIDO ════ -->
<div class="mo" id="mo-pedido">
  <div class="md">
    <div class="md-title">Nuevo Pedido</div>
    <div class="grid2">
      <div class="fg"><label>Cliente / Mesa</label><input id="ped-cliente" placeholder="Nombre o mesa"></div>
      <div class="fg"><label>Tipo de pedido</label><select id="ped-tipo" onchange="checkTipoPed()"><option value="local">Local</option><option value="llevar">Para llevar</option><option value="domicilio">A domicilio</option></select></div>
    </div>
    <div class="fg">
      <label>Método de Pago (Registro)</label>
      <select id="ped-pago"><option value="Efectivo">Efectivo</option><option value="Transferencia">Transferencia</option><option value="Tarjeta">Tarjeta</option></select>
    </div>
    <div id="ped-dir-box" style="display:none; background: var(--surface2); padding: 16px; border-radius: 12px; margin-bottom: 16px;"><div class="fg"><label>Teléfono</label><input id="ped-tel" placeholder="Teléfono"></div><div class="fg"><label>Calle y Número</label><input id="ped-calle" placeholder="Dirección"></div><div class="fg" style="margin-bottom:0;"><label>Referencias</label><input id="ped-ref" placeholder="Color de casa, portón..."></div></div>
    <hr class="sep"><div style="font-size:12px; font-weight:700; color:var(--muted); text-transform:uppercase; margin-bottom:12px;">Menú</div>
    <div id="ped-prod-grid" style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; max-height:220px; overflow-y:auto; margin-bottom:16px;"></div>
    <hr class="sep"><div id="ped-items-added" style="margin-bottom:16px;"></div>
    <div class="fg"><label>Notas generales para cocina</label><textarea id="ped-notas"></textarea></div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-pedido')">Cancelar</button><button class="btn btn-primary" onclick="guardarPedido()">Guardar y Enviar</button></div>
  </div>
</div>

<!-- ════ MODAL MODIFICAR PEDIDO (AHORA SÍ, EL REAL) ════ -->
<div class="mo" id="mo-edit-pedido">
  <div class="md">
    <div class="md-title">✏️ Modificar Pedido</div>
    <div class="grid2">
      <div class="fg"><label>Cliente / Mesa</label><input id="ep-cliente" placeholder="Nombre o número de mesa"></div>
      <div class="fg"><label>Tipo de pedido</label><select id="ep-tipo" onchange="checkTipoEdit()"><option value="local">Local</option><option value="llevar">Para llevar</option><option value="domicilio">A domicilio</option></select></div>
    </div>
    
    <div class="fg">
      <label>Método de Pago (Registro)</label>
      <select id="ep-pago">
        <option value="Efectivo">Efectivo</option>
        <option value="Transferencia">Transferencia</option>
        <option value="Tarjeta">Tarjeta</option>
      </select>
    </div>
    
    <div id="ep-dir-box" style="display:none; background: var(--surface2); padding: 16px; border-radius: 12px; margin-bottom: 16px; border: 1px solid var(--border);"><div class="fg"><label>Dirección y Datos Domicilio</label><input id="ep-dir-info" placeholder="Información de entrega completa"></div></div>
    <hr class="sep"><div style="font-size:12px; font-weight:700; color:var(--muted); text-transform:uppercase; margin-bottom:12px;">Menú (Toca para agregar más)</div>
    <div id="ep-prod-grid" style="display:grid; grid-template-columns:repeat(3,1fr); gap:10px; max-height:220px; overflow-y:auto; margin-bottom:16px; padding-right:8px;"></div>
    <hr class="sep"><div id="ep-items-added" style="margin-bottom:16px;"></div>
    <div class="fg"><label>Notas generales para cocina</label><textarea id="ep-notas"></textarea></div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-edit-pedido')">Cancelar</button><button class="btn btn-primary" onclick="saveEditPedido()">Guardar Cambios</button></div>
  </div>
</div>

<!-- ════ MODAL PERSONALIZAR ════ -->
<div class="mo" id="mo-cust">
  <div class="md" style="width: 480px;">
    <div class="md-title" id="mo-cust-title">Personalizar</div>
    <div class="cant-row"><button class="cant-btn" onclick="changeCant(-1)">−</button><span class="cant-val" id="cust-cant">1</span><button class="cant-btn" onclick="changeCant(1)">+</button></div>
    <div class="cust-box" id="box-sin"><div class="cust-title-lbl">Sin (Quitar ingrediente)</div><div class="cust-tags" id="cust-sin"></div></div>
    <div class="cust-box" id="box-extra"><div class="cust-title-lbl" id="lbl-extra">Extras / Preparación</div><div class="cust-tags" id="cust-extra"></div></div>
    <div class="fg"><label>Nota especial</label><input id="cust-nota"></div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-cust')">Cancelar</button><button class="btn btn-primary" onclick="confirmCust()">Añadir a la cuenta</button></div>
  </div>
</div>

<!-- ════ MODAL CANCELAR ════ -->
<div class="mo" id="mo-cancel">
  <div class="md" style="max-width:380px;">
    <div class="md-title" style="color:var(--red);">🚫 Cancelar Orden</div>
    <div class="fg"><label>¿Motivo?</label><select id="cancel-motivo"><option>Cliente desistió</option><option>Falta de insumos</option><option>Error de captura</option></select></div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-cancel')">Volver</button><button class="btn btn-danger" onclick="confirmCancel()">Confirmar</button></div>
  </div>
</div>

<script>
let pedidos = [];
let pedItemsTemp = [], editItemsTemp = [], custProductId = null, custCant = 1, cancelTarget = null, pedidoEditId = null, custMode = 'new', filtroMes = 'todos';

const INGREDIENTES = ['Queso', 'Jamón', 'Mayonesa', 'Aguacate', 'Jalapeño', 'Cebolla', 'Tomate', 'Frijoles', 'Mostaza'];
const EXTRAS = ['Doble queso', 'Extra aguacate', 'Más salsa'];
const TEMPERATURAS = ['Caliente', 'Frío', 'Tibio', 'Con vaso de hielo'];

let productos = [
  {id:1, nom:'Torta Cubana', cat:'Tortas', precio:90, ic:'🥪'}, {id:2, nom:'Torta Milanesa', cat:'Tortas', precio:75, ic:'🥩'}, {id:3, nom:'Torta de Pierna', cat:'Tortas', precio:70, ic:'🐷'},
  {id:7, nom:'Agua Jamaica', cat:'Bebidas', precio:25, ic:'🍹'}, {id:8, nom:'Refresco', cat:'Bebidas', precio:20, ic:'🥤'}, {id:9, nom:'Café', cat:'Bebidas', precio:18, ic:'☕'}
];

function fetchPedidos() {
  fetch('obtener_pedidos.php').then(r => r.json()).then(data => {
    if(!data.error) { pedidos = data; renderPedidosList(); }
  }).catch(e => console.error("Error leyendo DB:", e));
}

document.addEventListener('DOMContentLoaded', () => { fetchPedidos(); setInterval(fetchPedidos, 3000); renderMisPedidos(); });

function showNotif(msg,type='info'){const n=document.createElement('div'); n.className=`notif-item ${type}`; n.textContent=msg; document.getElementById('notif').appendChild(n); setTimeout(()=>n.remove(),3500);}
function openMo(id){ document.getElementById(id).classList.add('open'); }
function closeMo(id){ document.getElementById(id).classList.remove('open'); }

function navigateTo(key){
  document.querySelectorAll('.ni').forEach(n=>n.classList.remove('active'));
  const el=document.getElementById('ni-'+key);if(el)el.classList.add('active');
  if(key === 'mis-pedidos') { document.getElementById('pg-title').textContent = 'Mis Pedidos'; renderMisPedidos(); }
}

function setFiltroMes(tipo) { filtroMes = tipo; renderPedidosList(); }

function renderMisPedidos(){
  const c = document.getElementById('content');
  const estados = ['todos', 'recibido', 'preparando', 'listo', 'entregado', 'cancelado'];
  c.innerHTML = `<div class="ped-filters"><button class="btn btn-primary" onclick="openMoPedido()">➕ Nuevo Pedido</button><div style="width: 1px; height: 24px; background: var(--border); margin: 0 8px;"></div>${estados.map(e => `<button class="filter-btn ${filtroMes===e ? 'act' : ''}" onclick="setFiltroMes('${e}')">${e.charAt(0).toUpperCase() + e.slice(1)}</button>`).join('')}</div><div id="mis-ped-lista"></div>`;
  renderPedidosList();
}

function renderPedidosList(){
  const el = document.getElementById('mis-ped-lista');
  if(!el) return;
  let list = filtroMes === 'todos' ? pedidos : pedidos.filter(p => p.estado === filtroMes);
  list = [...list].reverse();
  
  document.querySelectorAll('.filter-btn').forEach(b => { b.classList.remove('act'); if(b.textContent.toLowerCase() === filtroMes) b.classList.add('act'); });
  
  if(!list.length){el.innerHTML='<div class="empty"><span>📭</span><p>No hay registros aquí</p></div>';return;}
  
  el.innerHTML=list.map(p=>`
  <div class="ped-card">
    <div class="ped-top">
      <div>
        <div class="ped-id">${p.id} · ${p.cliente}</div>
        <div class="ped-client">${p.tipo.toUpperCase()} · ${p.hora} ${p.tipo === 'domicilio' ? `<br>📍 ${p.dirInfo}` : ''}</div>
        <div style="font-size:11px; color:var(--accent); margin-top:4px; font-weight:700; text-transform:uppercase;">💳 Pago: ${p.pago || 'Efectivo'}</div>
      </div>
      <span class="badge ${estBadge(p.estado)}">${p.estado.toUpperCase()}</span>
    </div>
    <div class="ped-items-list">${p.items.map(it=>`<div class="ped-item-row"><span style="font-weight:800; color:var(--accent); min-width:24px;">${it.qty}×</span><span>${it.nom}</span>${it.sin && it.sin.length ? `<span class="badge bg-re" style="font-size:9px; margin-left:6px;">sin: ${it.sin.join(', ')}</span>`:''}${it.extra && it.extra.length ? `<span class="badge bg-bl" style="font-size:9px; margin-left:6px;">${it.extra.join(', ')}</span>`:''} ${it.nota ? `<span style="font-size:10px; color:var(--muted); margin-left:6px;">(${it.nota})</span>` : ''}</div>`).join('')}</div>
    ${p.notas ? `<div class="ped-note">📝 ${p.notas}</div>` : ''}
    <div class="ped-foot">
      <span class="ped-total">$${p.total}</span>
      <div style="display:flex; gap:8px;">
        ${['recibido','preparando'].includes(p.estado) ? `<button class="btn btn-secondary btn-sm" onclick="openEditPedido('${p.id}')">✏️ Modificar</button><button class="btn btn-secondary btn-sm" onclick="openCancel('${p.id}')">🚫 Cancelar</button><button class="btn btn-danger btn-sm" onclick="borrarPedido('${p.id}')">🗑️ Eliminar</button>` : ''}
        ${p.estado==='listo' && p.tipo!=='domicilio' ? `<button class="btn btn-green btn-sm" onclick="entregarPedido('${p.id}')">✓ Entregar</button>` : ''}
      </div>
    </div>
  </div>`).join('');
}
function estBadge(e){return{recibido:'bg-or',preparando:'bg-bl',listo:'bg-gr',entregado:'bg-pu', cancelado:'bg-re'}[e]||'bg-gr';}

function openMoPedido(){ custMode = 'new'; pedItemsTemp=[]; document.getElementById('ped-cliente').value=''; document.getElementById('ped-notas').value=''; document.getElementById('ped-tipo').value='local'; document.getElementById('ped-pago').value='Efectivo'; checkTipoPed(); document.getElementById('ped-tel').value=''; document.getElementById('ped-calle').value=''; document.getElementById('ped-ref').value=''; document.getElementById('ped-prod-grid').innerHTML=productos.map(p=>`<div class="prod-tile" onclick="openCust(${p.id})"><span class="p-ic">${p.ic}</span><div class="p-nm">${p.nom}</div><div class="p-pr">$${p.precio}</div></div>`).join(''); renderPedItemsAdded(); openMo('mo-pedido'); }
function checkTipoPed(){ document.getElementById('ped-dir-box').style.display = (document.getElementById('ped-tipo').value === 'domicilio') ? 'block' : 'none'; }

// 🚀 FUNCIONES DE MODIFICAR
function openEditPedido(id) {
  custMode = 'edit';
  pedidoEditId = id;
  const p = pedidos.find(x => x.id === id);
  if(!p) return;
  
  editItemsTemp = JSON.parse(JSON.stringify(p.items));
  document.getElementById('ep-cliente').value = p.cliente;
  document.getElementById('ep-tipo').value = p.tipo;
  document.getElementById('ep-notas').value = p.notas;
  document.getElementById('ep-dir-info').value = p.dirInfo || '';
  document.getElementById('ep-pago').value = p.pago || 'Efectivo';
  
  checkTipoEdit();
  document.getElementById('ep-prod-grid').innerHTML = productos.map(prod => `<div class="prod-tile" onclick="openCust(${prod.id})"><span class="p-ic">${prod.ic}</span><div class="p-nm">${prod.nom}</div><div class="p-pr">$${prod.precio}</div></div>`).join('');
  
  renderEditItemsAdded();
  openMo('mo-edit-pedido');
}
function checkTipoEdit() { document.getElementById('ep-dir-box').style.display = (document.getElementById('ep-tipo').value === 'domicilio') ? 'block' : 'none'; }

function renderEditItemsAdded() {
  const el = document.getElementById('ep-items-added');
  if(!editItemsTemp.length){el.innerHTML='<div class="empty" style="padding:20px;">Cuenta vacía</div>';return;}
  el.innerHTML = editItemsTemp.map((it,idx)=>`<div style="display:flex; align-items:center; border-bottom:1px solid var(--border); padding:10px 0; font-size:14px;"><span style="font-weight:800; color:var(--accent); min-width:24px;">${it.qty}×</span> <div style="flex:1;"><div style="font-weight:700;">${it.nom}</div><div style="font-size:11px; color:var(--muted);">${it.sin && it.sin.length ? `Sin: ${it.sin.join(', ')} ` : ''} ${it.extra && it.extra.length ? `| ${it.extra.join(', ')} ` : ''} ${it.nota ? `| Nota: ${it.nota}` : ''}</div></div><b style="color:var(--text); margin-right:16px;">$${it.precio * it.qty}</b><button class="btn-xs btn-danger btn" style="padding:6px 10px;" onclick="editItemsTemp.splice(${idx},1);renderEditItemsAdded()">✕</button></div>`).join('');
}

function saveEditPedido() {
  if(!editItemsTemp.length){showNotif('No puedes dejar la orden vacía','error');return;}
  const tipo = document.getElementById('ep-tipo').value;
  const datosEdit = {
    id: pedidoEditId,
    cliente: document.getElementById('ep-cliente').value || 'Sin nombre',
    tipo: tipo,
    pago: document.getElementById('ep-pago').value,
    dirInfo: tipo === 'domicilio' ? document.getElementById('ep-dir-info').value : '',
    notas: document.getElementById('ep-notas').value,
    total: editItemsTemp.reduce((a,it)=>a+it.precio*it.qty,0),
    items: editItemsTemp
  };

  fetch('modificar_pedido.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(datosEdit) })
  .then(r => r.json())
  .then(data => {
    if(data.status === 'success') { showNotif('Pedido modificado correctamente', 'success'); closeMo('mo-edit-pedido'); fetchPedidos(); } 
    else { showNotif('Error: ' + data.mensaje, 'error'); }
  }).catch(e => showNotif('Error al actualizar', 'error'));
}

function openCust(prodId){ custProductId=prodId; custCant=1; document.getElementById('cust-cant').textContent=1; document.getElementById('cust-nota').value=''; const p=productos.find(x=>x.id===prodId); document.getElementById('mo-cust-title').textContent=`${p.ic} ${p.nom}`; if(p.cat==='Bebidas'){ document.getElementById('box-sin').style.display='none'; document.getElementById('cust-sin').innerHTML=''; document.getElementById('lbl-extra').textContent='Preparación'; document.getElementById('cust-extra').innerHTML=TEMPERATURAS.map(t=>`<div class="ctag" onclick="this.classList.toggle('con')">${t}</div>`).join(''); } else { document.getElementById('box-sin').style.display='block'; document.getElementById('lbl-extra').textContent='Extras'; document.getElementById('cust-sin').innerHTML=INGREDIENTES.map(i=>`<div class="ctag sin-tag" onclick="this.classList.toggle('sin')">${i}</div>`).join(''); document.getElementById('cust-extra').innerHTML=EXTRAS.map(e=>`<div class="ctag con-tag" onclick="this.classList.toggle('con')">${e}</div>`).join(''); } openMo('mo-cust'); }
function changeCant(d){custCant=Math.max(1,custCant+d); document.getElementById('cust-cant').textContent=custCant;}
function confirmCust(){ 
  const p=productos.find(x=>x.id===custProductId); 
  const sin=[...document.querySelectorAll('#cust-sin .ctag.sin')].map(t=>t.textContent); 
  const extra=[...document.querySelectorAll('#cust-extra .ctag.con')].map(t=>t.textContent); 
  
  if (custMode === 'new') {
    pedItemsTemp.push({id:p.id, nom:p.nom, precio:p.precio, qty:custCant, sin, extra, nota:document.getElementById('cust-nota').value.trim()}); 
    renderPedItemsAdded(); 
  } else {
    editItemsTemp.push({id:p.id, nom:p.nom, precio:p.precio, qty:custCant, sin, extra, nota:document.getElementById('cust-nota').value.trim()}); 
    renderEditItemsAdded(); 
  }
  closeMo('mo-cust'); 
}
function renderPedItemsAdded(){ const el=document.getElementById('ped-items-added'); if(!pedItemsTemp.length){el.innerHTML='<div class="empty" style="padding:10px;">Cuenta vacía</div>';return;} el.innerHTML=pedItemsTemp.map((it,idx)=>`<div style="display:flex; align-items:center; border-bottom:1px solid var(--border); padding:8px 0; font-size:14px;"><span style="font-weight:800; color:var(--accent); min-width:24px;">${it.qty}×</span><div style="flex:1;"><b>${it.nom}</b></div><b style="margin-right:16px;">$${it.precio*it.qty}</b><button class="btn-xs btn-danger btn" onclick="pedItemsTemp.splice(${idx},1);renderPedItemsAdded()">✕</button></div>`).join(''); }

// 🚀 ENVÍA PEDIDOS A LA BD
function guardarPedido(){
  if(!pedItemsTemp.length){ showNotif('Orden vacía','error'); return; }
  const datosPedido = { cliente: document.getElementById('ped-cliente').value || 'Sin nombre', tipo: document.getElementById('ped-tipo').value, pago: document.getElementById('ped-pago').value, dirInfo: document.getElementById('ped-tipo').value === 'domicilio' ? `${document.getElementById('ped-calle').value} (Tel: ${document.getElementById('ped-tel').value}). Ref: ${document.getElementById('ped-ref').value}` : '', notas: document.getElementById('ped-notas').value, total: pedItemsTemp.reduce((a,it)=>a+it.precio*it.qty,0), items: pedItemsTemp };

  fetch('guardar_pedido.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(datosPedido) })
  .then(async r => {
    const text = await r.text();
    try {
      const data = JSON.parse(text);
      if(data.status === 'success') { showNotif(`¡Guardado en BD!`, 'success'); closeMo('mo-pedido'); pedItemsTemp = []; fetchPedidos(); } else { showNotif('Error: ' + data.mensaje, 'error'); }
    } catch (e) { alert("⚠️ PHP ERROR:\\n" + text); }
  }).catch(e => { showNotif('Error de red', 'error'); });
}

function openCancel(id) { cancelTarget = id; openMo('mo-cancel'); }
function confirmCancel() {
  fetch('actualizar_estado.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: cancelTarget, estado: 'cancelado', motivo: document.getElementById('cancel-motivo').value}) }).then(() => { showNotif('Cancelado en BD', 'info'); closeMo('mo-cancel'); cancelTarget = null; fetchPedidos(); });
}
function borrarPedido(id) {
    let pin = prompt("Ingresa el código de autorización para borrar:");
    if (pin === "1234") { 
        fetch('eliminar_pedido.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id}) })
        .then(() => { showNotif('Eliminado permanentemente.', 'success'); fetchPedidos(); });
    } else if (pin !== null) { alert("❌ Código incorrecto."); }
}
function entregarPedido(id){ fetch('actualizar_estado.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, estado: 'entregado'}) }).then(() => { showNotif('¡Entregado!', 'success'); fetchPedidos(); }); }
</script>
</body>
</html>
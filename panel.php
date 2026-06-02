<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>4 Fantásticos - Administrador</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
  /* ── ESTILOS GENERALES DEL PANEL ── */
  .g4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
  .g3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 22px; }
  .g2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
  .sc { background: var(--surface); border: 1px solid var(--border); border-radius: 13px; padding: 18px; position: relative; overflow: hidden; }
  .sc-ic { font-size: 20px; margin-bottom: 10px; }
  .sc-lbl { font-size: 11px; color: var(--muted); margin-bottom: 6px; font-weight: 700; text-transform: uppercase; }
  .sc-val { font-size: 26px; font-weight: 800; margin-bottom: 3px; color: var(--text); }
  .sc-sub { font-size: 11px; color: var(--muted); }
  
  .card { background: var(--surface); border: 1px solid var(--border); border-radius: 13px; overflow: hidden; }
  .ch { padding: 16px 18px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
  .ct { font-size: 14px; font-weight: 700; color: var(--text); }
  .cb { padding: 18px; }
  
  table { width: 100%; border-collapse: collapse; table-layout: fixed; }
  th { font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--border); background: var(--surface2); }
  td { padding: 12px 16px; font-size: 13px; border-bottom: 1px solid var(--border); vertical-align: middle; color: var(--text); word-wrap: break-word; }
  tr:hover td { background: rgba(168, 85, 247, 0.05); }
  
  .caja-layout { display: grid; grid-template-columns: 1fr 370px; gap: 20px; }
  .cat-tabs { display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; }
  .cat-tab { padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; border: 1px solid var(--border); background: var(--surface2); color: var(--muted); transition: all 0.2s; }
  .cat-tab:hover, .cat-tab.act { background: var(--accent); color: #fff; border-color: var(--accent); }
  .prod-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; align-content: start; }
  .tkt-panel { background: var(--surface); border: 1px solid var(--border); border-radius: 13px; display: flex; flex-direction: column; height: fit-content; position: sticky; top: 90px; margin-bottom: 20px; }
  .tkt-list { padding: 14px; min-height: 80px; max-height: 200px; overflow-y: auto; }
  .tl { display: flex; align-items: center; gap: 8px; padding: 8px 0; border-bottom: 1px solid var(--border); }
  .tl-nm { flex: 1; font-size: 13px; font-weight: 600; color: var(--text); }
  .tl-qty { font-size: 11px; background: var(--surface2); padding: 2px 8px; border-radius: 6px; font-weight: 700; color: var(--text); }
  .tl-pr { font-size: 13px; font-weight: 800; color: var(--accent); }
  .tl-rm { cursor: pointer; color: var(--red); font-size: 18px; font-weight: bold; }
  .tkt-sum { padding: 16px; border-top: 1px solid var(--border); background: var(--surface2); border-radius: 0 0 13px 13px; }
  .sum-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 8px; color: var(--muted); }
  .sum-tot { display: flex; justify-content: space-between; font-size: 18px; font-weight: 800; color: var(--accent); margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
  
  .inv-row { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--border); }
  .inv-nm { flex: 1; }
  .pbar { height: 6px; border-radius: 3px; background: var(--surface2); margin-top: 6px; width: 100%; overflow: hidden; }
  .pfill { height: 100%; border-radius: 3px; transition: width 0.3s; }
  .inv-stk { text-align: right; }

  /* DISEÑO DE CORTE DE CAJA */
  .corte-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
  .corte-box { background: var(--surface); padding: 24px; border-radius: 12px; border: 1px solid var(--border); position: relative; overflow: hidden; }
  .corte-box::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
  .corte-box.green::before { background: var(--green); }
  .corte-box.blue::before { background: #3b82f6; }
  .corte-box.purple::before { background: var(--accent); }
  .cbox-title { font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
  .cbox-val { font-size: 32px; font-weight: 800; color: var(--text); }
  
  .input-disabled { background-color: var(--surface) !important; color: var(--muted) !important; cursor: not-allowed; }

  /* ── MAGIA DE IMPRESIÓN (REPORTE LIMPIO) ── */
  @media print {
    @page { margin: 1.5cm; }
    body, #app { background: #ffffff !important; color: #000000 !important; -webkit-print-color-adjust: exact; }
    #sidebar, .topbar, button, .btn, #notif { display: none !important; }
    #main { margin-left: 0 !important; width: 100% !important; padding: 0 !important; }
    .content { padding: 0 !important; }
    
    /* Reacomodamos los bloques para que no se aplasten en papel */
    .g3, .corte-grid { display: block !important; }
    
    .corte-box, .card { 
      border: 1px solid #cccccc !important; 
      background: #ffffff !important; 
      margin-bottom: 20px !important; 
      break-inside: avoid;
      box-shadow: none !important;
    }
    
    .corte-hero { background: #f3f4f6 !important; border: 1px solid #000 !important; color: #000 !important; }
    .cbox-title, .cbox-val, .ct, .corte-hero-lbl, .corte-hero-val, div, span, td, th { color: #000000 !important; }
    
    /* Limpiamos la tabla para impresión */
    table th { background: #f9fafb !important; border-bottom: 2px solid #000 !important; }
    table td { border-bottom: 1px solid #eeeeee !important; }
    
    /* El título del reporte */
    #content::before {
      content: "REPORTE DE CORTE DE CAJA - 4 FANTÁSTICOS";
      display: block;
      font-size: 20px;
      font-weight: bold;
      text-align: center;
      margin-bottom: 20px;
      color: #000;
    }
  }
</style>
</head>
<body>

<div id="notif"></div>

<div id="app">
  <div id="sidebar">
    <div class="sb-logo">
      <h1>4 Fantásticos</h1>
      <span>Sistema de Gestión</span>
    </div>
    <div class="sb-user">
      <div class="av" style="background: linear-gradient(135deg, var(--accent), var(--accent2));">A</div>
      <div><div class="un">Administradora</div><div class="ur" style="color: var(--accent);">ADMINISTRACIÓN</div></div>
    </div>
    <nav id="nav">
      <div class="nav-sec">
        <div class="nav-lbl">Gestión</div>
        <div class="ni active" id="ni-dashboard" onclick="navigateTo('dashboard')"><span class="ic">📊</span> Dashboard</div>
        <div class="ni" id="ni-caja" onclick="navigateTo('caja')"><span class="ic">💳</span> Caja / POS</div>
        <div class="ni" id="ni-inventario" onclick="navigateTo('inventario')"><span class="ic">📦</span> Inventario</div>
        <div class="ni" id="ni-ventas" onclick="navigateTo('ventas')"><span class="ic">📈</span> Ventas</div>
        <div class="ni" id="ni-corte" onclick="navigateTo('corte')"><span class="ic">🧾</span> Corte del Día</div>
      </div>
      <div class="nav-sec">
        <div class="nav-lbl">Configuración</div>
        <div class="ni" id="ni-usuarios" onclick="navigateTo('usuarios')"><span class="ic">👥</span> Usuarios</div>
        <div class="ni" id="ni-menu" onclick="navigateTo('menu')"><span class="ic">🥪</span> Menú / Precios</div>
      </div>
    </nav>
    <div class="sb-foot"><button class="logout" onclick="window.location.href='index.php'">⬅ Volver al inicio</button></div>
  </div>

  <div id="main">
    <div class="topbar"><div class="pg-title" id="pg-title">Dashboard General</div></div>
    <div class="content" id="content"></div>
  </div>
</div>

<!-- ════ MODALES ════ -->
<div class="mo" id="mo-insumo">
  <div class="md">
    <div class="md-title" id="mo-ins-title">📦 Insumo</div>
    <div class="fg"><label>Nombre del insumo</label><input id="ins-nom" placeholder="Ej: Milanesa de res"></div>
    <div class="fg"><label>Categoría</label>
      <select id="ins-cat"><option>Carnes</option><option>Panes</option><option>Verduras</option><option>Salsas</option><option>Bebidas</option><option>Otros</option></select>
    </div>
    <div class="grid2">
      <div class="fg"><label>Stock actual</label><input type="number" id="ins-stock" placeholder="0"></div>
      <div class="fg"><label>Stock mínimo</label><input type="number" id="ins-min" placeholder="0"></div>
    </div>
    <div class="fg"><label>Unidad de medida</label><input id="ins-unidad" placeholder="kg, pz, lt, etc."></div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-insumo')">Cancelar</button><button class="btn btn-primary" onclick="saveInsumo()">Guardar</button></div>
  </div>
</div>

<div class="mo" id="mo-prod">
  <div class="md">
    <div class="md-title" id="mo-prod-title">🥪 Producto del Menú</div>
    <div class="fg"><label>Nombre</label><input id="pr-nom" placeholder="Ej: Torta Cubana"></div>
    <div class="fg"><label>Categoría</label>
      <select id="pr-cat"><option>Tortas</option><option>Bebidas</option><option>Extras</option><option>Postres</option></select>
    </div>
    <div class="grid2">
      <div class="fg"><label>Precio ($)</label><input type="number" id="pr-precio" step="0.5" placeholder="0.00"></div>
      <div class="fg"><label>Emoji / Ícono</label><input id="pr-icono" placeholder="🥪" maxlength="2"></div>
    </div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-prod')">Cancelar</button><button class="btn btn-primary" onclick="saveProd()">Guardar</button></div>
  </div>
</div>

<div class="mo" id="mo-usuario">
  <div class="md">
    <div class="md-title">👤 Usuario</div>
    <div class="fg"><label>Nombre completo</label><input id="us-nom" placeholder="Nombre completo"></div>
    <div class="fg"><label>Usuario / Login</label><input id="us-user" placeholder="nombre_usuario"></div>
    <div class="fg"><label>Contraseña</label><input type="password" id="us-pass" placeholder="••••••••"></div>
    <div class="fg"><label>Rol</label>
      <select id="us-rol"><option value="admin">Administrador</option><option value="mesero">Mesero</option><option value="cocina">Cocina</option><option value="repartidor">Repartidor</option></select>
    </div>
    <div class="md-foot"><button class="btn btn-secondary" onclick="closeMo('mo-usuario')">Cancelar</button><button class="btn btn-primary" onclick="saveUsuario()">Crear Usuario</button></div>
  </div>
</div>

<script>
// ════ BASE DE DATOS Y CONEXIONES ════
let pedidos = []; 
let ventas = []; 
let gastos = [];
let folioV = 100;
let ticketCaja = [];
let cajaCat = 'Tortas';

let productos = [
  {id:1, nom:'Torta Cubana', cat:'Tortas', precio:90, ic:'🥪', disp:true},
  {id:2, nom:'Torta Milanesa', cat:'Tortas', precio:75, ic:'🥩', disp:true},
  {id:3, nom:'Torta de Pierna', cat:'Tortas', precio:70, ic:'🐷', disp:true},
  {id:7, nom:'Agua Jamaica', cat:'Bebidas', precio:25, ic:'🍹', disp:true},
  {id:8, nom:'Refresco', cat:'Bebidas', precio:20, ic:'🥤', disp:true}
];

let inventario = [
  {id:1, nom:'Milanesa de res', cat:'Carnes', stock:12, min:5, un:'pz'},
  {id:2, nom:'Pierna de cerdo', cat:'Carnes', stock:8, min:4, un:'pz'},
  {id:3, nom:'Teleras', cat:'Panes', stock:30, min:10, un:'pz'},
  {id:4, nom:'Refresco', cat:'Bebidas', stock:24, min:12, un:'pz'},
  {id:5, nom:'Agua Jamaica', cat:'Bebidas', stock:15, min:5, un:'pz'}
];

const recetas = {
  1: [{id:3, q:1}, {id:1, q:1}, {id:2, q:1}], 
  2: [{id:3, q:1}, {id:1, q:1}],              
  3: [{id:3, q:1}, {id:2, q:1}],              
  7: [{id:5, q:1}],                           
  8: [{id:4, q:1}]                            
};

let usuarios = [
  {id:1, nom:'Admin', user:'admin', rol:'admin', activo:true, ultimo:'Hoy 09:15'},
  {id:2, nom:'Mesero Juan', user:'mesero', rol:'mesero', activo:true, ultimo:'Hoy 08:30'},
  {id:3, nom:'Chef María', user:'cocina', rol:'cocina', activo:true, ultimo:'Hoy 07:45'},
  {id:4, nom:'Repartidor Luis', user:'repartidor', rol:'repartidor', activo:true, ultimo:'Ayer'}
];

function hn(){return new Date().toLocaleTimeString('es-MX',{hour:'2-digit',minute:'2-digit'});}

function cargarDB() {
  const db = localStorage.getItem('torteria_4f_pedidos');
  if(db) pedidos = JSON.parse(db);
  const dbVentas = localStorage.getItem('torteria_4f_ventas');
  if(dbVentas) ventas = JSON.parse(dbVentas);
  const dbGastos = localStorage.getItem('torteria_4f_gastos');
  if(dbGastos) gastos = JSON.parse(dbGastos);
}
function guardarVentasDB() { 
  localStorage.setItem('torteria_4f_ventas', JSON.stringify(ventas)); 
  localStorage.setItem('torteria_4f_pedidos', JSON.stringify(pedidos)); 
  localStorage.setItem('torteria_4f_gastos', JSON.stringify(gastos));
}
window.addEventListener('storage', () => { cargarDB(); if(document.getElementById('ni-dashboard').classList.contains('active')) renderDashboard(); if(document.getElementById('ni-caja').classList.contains('active')) renderCaja(); });
document.addEventListener('DOMContentLoaded', () => { cargarDB(); navigateTo('dashboard'); });

function showNotif(msg, type='info'){ const n = document.createElement('div'); n.className = `notif-item ${type}`; n.textContent = msg; document.getElementById('notif').appendChild(n); setTimeout(() => n.remove(), 3500); }
function openMo(id){ document.getElementById(id).classList.add('open'); }
function closeMo(id){ document.getElementById(id).classList.remove('open'); }

const TITLES = { 'dashboard': 'Dashboard General', 'caja': 'Caja / POS y Recepción de Órdenes', 'inventario': 'Control de Inventario', 'ventas': 'Historial de Ventas', 'corte': 'Corte del Día', 'usuarios': 'Gestión de Usuarios', 'menu': 'Menú y Precios' };

function navigateTo(key) {
  document.querySelectorAll('.ni').forEach(n => n.classList.remove('active'));
  document.getElementById('ni-' + key).classList.add('active');
  document.getElementById('pg-title').textContent = TITLES[key];
  const fns = { dashboard: renderDashboard, caja: renderCaja, inventario: renderInventario, ventas: renderVentas, corte: renderCorte, usuarios: renderUsuarios, menu: renderMenu };
  if(fns[key]) fns[key]();
}

// ════ LÓGICA DE INVENTARIO ════
function verificarStock(idProd, qty) {
  const rec = recetas[idProd];
  if(!rec) return true; 
  for(let item of rec) {
    const inv = inventario.find(i => i.id === item.id);
    if(inv && inv.stock < (item.q * qty)) { showNotif(`Stock insuficiente de: ${inv.nom}`, 'error'); return false; }
  }
  return true;
}

function descontarStock(idProd, qty) {
  const rec = recetas[idProd];
  if(!rec) return;
  for(let item of rec) {
    const inv = inventario.find(i => i.id === item.id);
    if(inv) inv.stock -= (item.q * qty);
  }
}

// ════ DASHBOARD ════
function renderDashboard() {
  const c = document.getElementById('content');
  const tv = ventas.reduce((a, v) => a + v.total, 0);
  const tg = gastos.reduce((a, g) => a + g.monto, 0);
  const act = pedidos.filter(p => !['entregado', 'cancelado'].includes(p.estado)).length;
  const enCoc = pedidos.filter(p => ['recibido', 'preparando'].includes(p.estado)).length;
  const bajo = inventario.filter(i => i.stock <= i.min).length;

  c.innerHTML = `
  <div class="g4">
    <div class="sc"><div class="sc-ic">💰</div><div class="sc-lbl">Ventas Totales</div><div class="sc-val" style="color:var(--green)">$${tv.toLocaleString()}</div><div class="sc-sub">Gastos: -$${tg}</div></div>
    <div class="sc"><div class="sc-ic">📋</div><div class="sc-lbl">Pedidos Activos</div><div class="sc-val" style="color:var(--accent)">${act}</div><div class="sc-sub">En operación</div></div>
    <div class="sc"><div class="sc-ic">👨‍🍳</div><div class="sc-lbl">En Cocina</div><div class="sc-val" style="color:#f59e0b">${enCoc}</div><div class="sc-sub">Órdenes cocinándose</div></div>
    <div class="sc"><div class="sc-ic">⚠️</div><div class="sc-lbl">Alertas Stock</div><div class="sc-val" style="color:var(--red)">${bajo}</div><div class="sc-sub">Insumos bajos</div></div>
  </div>`;
}

// ════ CAJA / POS ════
function renderCaja(){
  const c = document.getElementById('content');
  const cats = [...new Set(productos.map(p=>p.cat))];
  const comandas = pedidos.filter(p => p.estado !== 'cancelado' && !p.pagoConfirmado);

  c.innerHTML = `
  <div class="caja-layout">
    <div>
      <div class="cat-tabs">${cats.map(cat=>`<div class="cat-tab ${cajaCat===cat?'act':''}" onclick="setCajaCat('${cat}')">${cat}</div>`).join('')}</div>
      <div class="prod-grid" id="caja-prod-grid" style="margin-bottom: 30px;"></div>
      
      <div class="ch" style="margin-top:20px; border-radius:12px 12px 0 0; background:var(--surface2);"><div class="ct">📋 Comandas (Por cobrar)</div></div>
      <div style="background:var(--surface); border:1px solid var(--border); border-top:none; border-radius:0 0 12px 12px; padding:16px;">
        ${comandas.length === 0 ? '<p style="color:var(--muted); font-size:13px; text-align:center;">No hay comandas pendientes</p>' : 
          comandas.map(p => `
            <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 0; border-bottom:1px solid var(--border);">
              <div>
                <b style="font-size:14px;">${p.id} · ${p.cliente}</b>
                <div style="font-size:11px; color:var(--muted); margin-top:4px;">Método: <span style="color:var(--accent);">${p.pago || 'Efectivo'}</span> | Total: $${p.total}</div>
              </div>
              <button class="btn btn-green btn-sm" onclick="cobrarComanda('${p.id}')">Cobrar</button>
            </div>
          `).join('')
        }
      </div>
    </div>
    
    <div class="tkt-panel">
      <div class="ch" style="flex-direction:column; align-items:stretch; gap:10px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <div class="ct">📝 Nueva Orden (Caja)</div>
          <button class="btn btn-secondary btn-xs" onclick="limpiarTicket()">Limpiar</button>
        </div>
        <input id="caja-cliente" placeholder="Nombre del cliente o mesa" style="font-size:13px; padding:8px;">
        <select id="caja-tipo" onchange="checkCajaTipo()" style="font-size:13px; padding:8px;">
          <option value="local">Local</option><option value="llevar">Para llevar</option><option value="domicilio">A domicilio</option>
        </select>
        <div id="caja-dir-box" style="display:none; background:var(--bg); padding:10px; border-radius:8px; border:1px solid var(--border);">
          <input id="caja-tel" placeholder="Teléfono" style="margin-bottom:6px; font-size:12px; padding:8px;">
          <input id="caja-calle" placeholder="Calle y número" style="margin-bottom:6px; font-size:12px; padding:8px;">
          <input id="caja-ref" placeholder="Referencias de la casa" style="font-size:12px; padding:8px;">
        </div>
      </div>
      
      <div class="tkt-list" id="tkt-list"><div class="empty" style="padding:20px"><span>🛒</span><p style="font-size:12px">Vacío</p></div></div>
      
      <div class="tkt-sum">
        <div class="sum-row"><span>Subtotal</span><span id="t-sub">$0.00</span></div>
        <div class="sum-row"><span>IVA (16%)</span><span id="t-iva">$0.00</span></div>
        <div class="sum-tot"><span>TOTAL</span><span id="t-tot">$0.00</span></div>
        <div class="fg" style="margin-top:12px"><label>Método de pago</label><select id="metodo-pago" onchange="calcCambio()"><option value="Efectivo">Efectivo</option><option value="Tarjeta">Tarjeta</option><option value="Transferencia">Transferencia</option></select></div>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
          <div class="fg" style="margin:0"><label>Pago recibido</label><input type="number" id="pago" placeholder="$0" oninput="calcCambio()"></div>
          <div class="fg" style="margin:0"><label>Cambio</label><input id="cambio" readonly style="font-weight:800; color:var(--green)"></div>
        </div>
        <button class="btn btn-primary" style="width:100%; justify-content:center; padding:14px; margin-top:16px; font-size:14px;" onclick="cobrar()">✓ Enviar a Cocina y Cobrar</button>
      </div>
    </div>
  </div>`;
  renderCajaProd(productos.filter(p => p.disp && p.cat === cajaCat));
  renderTicket();
}

function checkCajaTipo() { const val = document.getElementById('caja-tipo').value; document.getElementById('caja-dir-box').style.display = (val === 'domicilio') ? 'block' : 'none'; calcCambio(); }
function setCajaCat(cat){ cajaCat = cat; renderCaja(); }
function renderCajaProd(lista){ document.getElementById('caja-prod-grid').innerHTML = lista.map(p=>`<div class="prod-tile" onclick="addTicket(${p.id})"><span class="p-ic">${p.ic}</span><div class="p-nm" style="color:var(--text)">${p.nom}</div><div class="p-pr">$${p.precio}</div></div>`).join(''); }
function addTicket(id){ if(!verificarStock(id, 1)) return; const p=productos.find(x=>x.id===id); const ex=ticketCaja.find(t=>t.id===id); if(ex)ex.qty++; else ticketCaja.push({...p,qty:1}); renderTicket(); }
function rmTicket(id){ const ex=ticketCaja.find(t=>t.id===id); if(ex.qty>1)ex.qty--; else ticketCaja=ticketCaja.filter(t=>t.id!==id); renderTicket(); }
function limpiarTicket(){ ticketCaja=[]; if(document.getElementById('caja-cliente')) document.getElementById('caja-cliente').value = ''; renderTicket(); }

function renderTicket(){
  const tl=document.getElementById('tkt-list'); if(!tl)return;
  if(!ticketCaja.length){ 
    tl.innerHTML='<div class="empty" style="padding:20px"><span>🛒</span><p style="font-size:12px">Vacío</p></div>'; 
    ['t-sub','t-iva','t-tot'].forEach(id=>{ if(document.getElementById(id)) document.getElementById(id).textContent='$0.00'; }); 
    if(document.getElementById('cambio')) document.getElementById('cambio').value=''; return; 
  }
  tl.innerHTML=ticketCaja.map(t=>`<div class="tl"><span class="tl-nm">${t.nom}</span><span class="tl-qty">${t.qty}</span><span class="tl-pr">$${(t.precio*t.qty).toFixed(2)}</span><span class="tl-rm" onclick="rmTicket(${t.id})">✕</span></div>`).join('');
  calcCambio();
}

function calcCambio(){
  const sub = ticketCaja.reduce((a,t)=>a+t.precio*t.qty,0); const tot = sub * 1.16;
  if(document.getElementById('t-sub')) { document.getElementById('t-sub').textContent='$'+sub.toFixed(2); document.getElementById('t-iva').textContent='$'+(sub*0.16).toFixed(2); document.getElementById('t-tot').textContent='$'+tot.toFixed(2); }
  const met = document.getElementById('metodo-pago')?.value; const tipo = document.getElementById('caja-tipo')?.value; const pEl = document.getElementById('pago'); const el = document.getElementById('cambio');
  if(!el || !pEl) return;

  if(met === 'Tarjeta' || met === 'Transferencia' || (tipo === 'domicilio' && met === 'Efectivo')) {
    pEl.value = tot.toFixed(2); pEl.classList.add('input-disabled'); pEl.readOnly = true;
    if (tipo === 'domicilio' && met === 'Efectivo') { el.value = 'Repartidor Cobra'; el.style.color = 'var(--accent)'; } else { el.value = 'N/A'; el.style.color = 'var(--muted)'; }
  } else {
    pEl.classList.remove('input-disabled'); pEl.readOnly = false;
    const pago = parseFloat(pEl.value) || 0; const cambio = pago - tot;
    el.value = cambio >= 0 ? '$'+cambio.toFixed(2) : ''; el.style.color = cambio >= 0 ? 'var(--green)' : 'var(--red)';
  }
}

function cobrar(){
  if(!ticketCaja.length){ showNotif('El ticket está vacío','error'); return; }
  const tot = ticketCaja.reduce((a,t)=>a+t.precio*t.qty,0) * 1.16; const met = document.getElementById('metodo-pago').value; const tipo = document.getElementById('caja-tipo').value;
  if(met === 'Efectivo' && tipo !== 'domicilio') { const pago = parseFloat(document.getElementById('pago')?.value)||0; if(pago < tot){ showNotif('Monto recibido insuficiente','error'); return; } }
  
  ticketCaja.forEach(t => descontarStock(t.id, t.qty));
  let pagoConfirmado = !(tipo === 'domicilio' && met === 'Efectivo');
  folioV++; const idPedido = 'P-' + folioV;

  pedidos.push({
    id: idPedido, cliente: document.getElementById('caja-cliente').value || 'Cliente Mostrador', tipo: tipo, pago: met,
    dirInfo: tipo === 'domicilio' ? `${document.getElementById('caja-calle').value} (Tel: ${document.getElementById('caja-tel').value}). Ref: ${document.getElementById('caja-ref').value}` : '',
    items: ticketCaja.map(t => ({id: t.id, nom: t.nom, precio: t.precio, qty: t.qty, sin: [], extra: [], nota: ''})),
    notas: 'Orden Caja', estado: 'recibido', hora: hn(), total: parseFloat(tot.toFixed(2)), pagoConfirmado: pagoConfirmado
  });

  if (pagoConfirmado) { ventas.push({ folio: 'V-'+folioV, hora: hn(), items: `Ticket ${idPedido} (${tipo})`, itemsArr: ticketCaja.map(t=>({nom:t.nom, qty:t.qty})), metodo: met, total: parseFloat(tot.toFixed(2)) }); }

  guardarVentasDB(); showNotif(`Orden enviada a cocina`,'success'); limpiarTicket(); if(document.getElementById('pago')) document.getElementById('pago').value=''; renderCaja();
}

function cobrarComanda(id) {
  const p = pedidos.find(x => x.id === id); if(!p) return;
  for(let item of p.items) { if(!verificarStock(item.id, item.qty)) return; }
  p.items.forEach(item => descontarStock(item.id, item.qty));
  
  p.pagoConfirmado = true; folioV++;
  ventas.push({ folio:'V-'+folioV, hora:hn(), items:`Comanda ${p.id} (${p.tipo})`, itemsArr: p.items.map(t=>({nom:t.nom, qty:t.qty})), metodo:p.pago || 'Efectivo', total:p.total });
  guardarVentasDB(); showNotif(`Comanda cobrada`, 'success'); renderCaja();
}

// ════ INVENTARIO ════
let editInsId=null;
function renderInventario(){
  const c=document.getElementById('content');
  c.innerHTML=`
  <div style="display:flex;justify-content:flex-end;margin-bottom:18px;"><button class="btn btn-primary" onclick="openMoInsumo(null)">➕ Agregar Insumo</button></div>
  <div class="card"><div style="padding:0">
      <table><thead><tr><th>Insumo</th><th>Cat.</th><th>Stock Real</th><th>Mínimo</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>${inventario.map(i=>{
          const pct=Math.min(100,i.stock/i.min*100); const col=i.stock<i.min*.5?'var(--red)':i.stock<=i.min?'#f59e0b':'var(--green)'; const est=i.stock<i.min*.5?'Crítico':i.stock<=i.min?'Bajo':'OK';
          return `<tr><td><b style="color:var(--text);">${i.nom}</b></td><td>${i.cat}</td>
            <td><b style="color:${col}">${i.stock} ${i.un}</b><div class="pbar" style="width:100px;margin-top:4px"><div class="pfill" style="width:${pct}%;background:${col}"></div></div></td>
            <td style="color:var(--muted)">${i.min} ${i.un}</td><td><span class="badge ${col==='var(--red)'?'bg-re':col==='var(--green)'?'bg-gr':'bg-or'}">${est}</span></td>
            <td style="display:flex;gap:8px;"><button class="btn btn-green btn-xs" onclick="surtir(${i.id})">+ Surtir</button><button class="btn btn-secondary btn-xs" onclick="openMoInsumo(${i.id})">✏️</button></td></tr>`;}).join('')}
        </tbody></table>
  </div></div>`;
}
function surtir(id){ const cant=prompt('¿Cuántas unidades vas a agregar?','10'); if(cant && !isNaN(cant) && parseInt(cant)>0){ inventario.find(i=>i.id===id).stock+=parseInt(cant); renderInventario(); showNotif('Stock surtido','success'); } }
function openMoInsumo(id){ editInsId=id; if(id){ const i=inventario.find(x=>x.id===id); document.getElementById('ins-nom').value=i.nom; document.getElementById('ins-cat').value=i.cat; document.getElementById('ins-stock').value=i.stock; document.getElementById('ins-min').value=i.min; document.getElementById('ins-unidad').value=i.un; document.getElementById('mo-ins-title').textContent='✏️ Editar Insumo'; } else { ['ins-nom','ins-stock','ins-min','ins-unidad'].forEach(id=>document.getElementById(id).value=''); document.getElementById('mo-ins-title').textContent='📦 Nuevo Insumo'; } openMo('mo-insumo'); }
function saveInsumo(){ const nom=document.getElementById('ins-nom').value.trim(); if(!nom)return; const data={nom, cat:document.getElementById('ins-cat').value, stock:parseFloat(document.getElementById('ins-stock').value)||0, min:parseFloat(document.getElementById('ins-min').value)||0, un:document.getElementById('ins-unidad').value||'pz'}; if(editInsId) Object.assign(inventario.find(i=>i.id===editInsId),data); else inventario.push({id:Date.now(),...data}); closeMo('mo-insumo'); renderInventario(); showNotif('Insumo guardado','success'); }

// ════ VENTAS ════
function renderVentas(){
  const tot=ventas.reduce((a,v)=>a+v.total,0);
  document.getElementById('content').innerHTML=`
  <div class="g3">
    <div class="sc"><div class="sc-lbl">Total Ventas (Caja)</div><div class="sc-val" style="color:var(--green)">$${tot.toLocaleString()}</div></div>
    <div class="sc"><div class="sc-lbl">Transacciones</div><div class="sc-val" style="color:var(--accent)">${ventas.length}</div></div>
    <div class="sc"><div class="sc-lbl">Ticket Promedio</div><div class="sc-val" style="color:var(--blue)">$${(ventas.length?tot/ventas.length:0).toFixed(0)}</div></div>
  </div>
  <div class="card"><div class="ch"><div class="ct">Historial de Ventas Generales</div></div><div style="padding:0">
      <table><thead><tr><th>Folio</th><th>Hora</th><th>Descripción</th><th>Método</th><th>Total</th></tr></thead>
        <tbody>${[...ventas].reverse().map(v=>`<tr><td><b>${v.folio}</b></td><td>${v.hora}</td><td style="font-size:12px;color:var(--muted);">${v.items}</td><td><span class="badge ${v.metodo==='Efectivo'?'bg-gr':v.metodo==='Tarjeta'?'bg-bl':'bg-pu'}">${v.metodo}</span></td><td style="color:var(--accent);font-weight:800">$${v.total.toFixed(2)}</td></tr>`).join('') || '<tr><td colspan="5" style="text-align:center; color:var(--muted)">Sin ventas aún</td></tr>'}
        </tbody></table>
  </div></div>`;
}

// ════ CORTE DE CAJA (CORREGIDO PARA IMPRESIÓN Y ALINEACIÓN DE TABLAS) ════
function renderCorte(){
  const totGastos = gastos.reduce((a,g)=>a+g.monto, 0);

  let dineroBanco = 0;
  let efectivoBruto = 0;
  const mets = {};
  
  ventas.forEach(v => {
    const m = v.metodo.toLowerCase();
    const nombreMetodo = v.metodo.charAt(0).toUpperCase() + v.metodo.slice(1).toLowerCase();
    if(m === 'tarjeta' || m === 'transferencia') {
      dineroBanco += v.total;
      mets[nombreMetodo] = (mets[nombreMetodo] || 0) + v.total;
    } else {
      efectivoBruto += v.total;
    }
  });

  const efectivoNeto = efectivoBruto - totGastos;
  const totalGeneral = efectivoNeto + dineroBanco;

  const conteo = {};
  ventas.forEach(v => {
    if(v.itemsArr) { 
      v.itemsArr.forEach(i => { conteo[i.nom] = (conteo[i.nom] || 0) + i.qty; }); 
    } else if (v.items && v.items.includes('x')) {
      const partes = v.items.split(',');
      partes.forEach(p => {
        const match = p.match(/(.*?)\s+x(\d+)/);
        if(match) { conteo[match[1].trim()] = (conteo[match[1].trim()] || 0) + parseInt(match[2]); }
      });
    }
  });
  const topProd = Object.entries(conteo).sort((a,b)=>b[1]-a[1]);

  document.getElementById('content').innerHTML = `
  <div class="corte-hero" style="background: linear-gradient(135deg, var(--accent), var(--accent2)); border-radius: 15px; padding: 28px; color: #fff; margin-bottom: 24px;">
    <div class="corte-hero-lbl" style="font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Ingresos Brutos del Día</div>
    <div class="corte-hero-val" style="font-size: 42px; font-weight: 800;">$${(efectivoBruto + dineroBanco).toFixed(2)}</div>
    <div style="font-size:13px; margin-top:8px; opacity:0.9;">${ventas.length} transacciones registradas hoy.</div>
  </div>

  <div class="corte-grid">
    <div class="corte-box green">
      <div class="cbox-title">Efectivo Físico en Caja</div>
      <div class="cbox-val">$${efectivoNeto.toFixed(2)}</div>
      <div style="font-size:11px; color:var(--muted); margin-top:5px;">(Bruto: $${efectivoBruto.toFixed(2)} - Gastos: $${totGastos.toFixed(2)})</div>
    </div>
    <div class="corte-box blue">
      <div class="cbox-title">Dinero en Banco</div>
      <div class="cbox-val">$${dineroBanco.toFixed(2)}</div>
      <div style="font-size:11px; color:var(--muted); margin-top:5px;">(Total cobrado con Terminal/Transf.)</div>
    </div>
    <div class="corte-box purple">
      <div class="cbox-title">Total Neto General</div>
      <div class="cbox-val">$${totalGeneral.toFixed(2)}</div>
      <div style="font-size:11px; color:var(--muted); margin-top:5px;">Suma exacta del corte de hoy.</div>
    </div>
  </div>

  <div class="g3">
    <!-- Desglose Métodos -->
    <div class="card">
      <div class="ch"><div class="ct">Desglose Físico y Banco</div></div>
      <div class="cb">
        <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border);">
          <span>💵 Efectivo en Caja</span>
          <span style="font-weight:800;color:var(--green)">$${efectivoNeto.toFixed(2)}</span>
        </div>
        ${Object.entries(mets).map(([m,t])=>`
          <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border);">
            <span>💳 ${m}</span>
            <span style="font-weight:800;color:var(--accent)">$${t.toFixed(2)}</span>
          </div>
        `).join('')}
      </div>
    </div>

    <!-- Top Productos -->
    <div class="card">
      <div class="ch"><div class="ct">Top Productos Vendidos</div></div>
      <div class="cb" style="max-height:250px; overflow-y:auto; padding-top:0;">
        <table style="width:100%; text-align:left; font-size:13px; table-layout: fixed;">
          <thead style="position:sticky; top:0; background:var(--surface); z-index:10;">
            <tr>
              <th style="padding:10px 0; width: 75%;">Producto</th>
              <th style="padding:10px 0; text-align:right; width: 25%;">Cant.</th>
            </tr>
          </thead>
          <tbody>
            ${topProd.length ? topProd.map(([n,q])=>`
              <tr>
                <td style="padding:8px 0; border-bottom:1px solid var(--border);">${n}</td>
                <td style="padding:8px 0; border-bottom:1px solid var(--border); text-align:right; font-weight:800; color:var(--accent);">${q}</td>
              </tr>
            `).join('') : '<tr><td colspan="2" style="text-align:center; padding:10px; color:var(--muted);">Sin datos</td></tr>'}
          </tbody>
        </table>
      </div>
    </div>

    <!-- Gastos -->
    <div class="card">
      <div class="ch"><div class="ct">Salidas / Gastos (Efectivo)</div></div>
      <div class="cb">
        <div class="fg" style="margin-bottom:10px;">
          <label>Motivo del gasto</label>
          <input id="desc-gasto" placeholder="Ej: Pago de hielo..." style="background:var(--bg);">
        </div>
        <div class="fg" style="margin-bottom:15px;">
          <label>Monto retirado ($)</label>
          <input id="monto-gasto" type="number" placeholder="0.00" style="background:var(--bg);">
        </div>
        <button class="btn btn-danger" style="width:100%; justify-content:center; padding:12px;" onclick="agregarGasto()">Registrar Salida de Efectivo</button>
        
        <div style="margin-top:20px; max-height:100px; overflow-y:auto; font-size:12px; border-top:1px solid var(--border); padding-top:10px;">
          ${gastos.length ? gastos.map((g,i)=>`
            <div style="display:flex; justify-content:space-between; padding:6px 0;">
              <span style="color:var(--text)">${g.desc}</span>
              <div style="display:flex; gap:10px;">
                <span style="color:var(--red); font-weight:700;">-$${g.monto.toFixed(2)}</span>
                <span style="cursor:pointer; color:var(--muted); font-size:14px; font-weight:bold;" onclick="gastos.splice(${i},1); guardarVentasDB(); renderCorte();" title="Eliminar">✕</span>
              </div>
            </div>
          `).join('') : '<div style="color:var(--muted); text-align:center;">No hay gastos hoy</div>'}
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex; gap:12px; margin-top:24px;">
    <button class="btn btn-primary" onclick="window.print()">🖨️ Imprimir Corte</button>
    <button class="btn btn-danger" onclick="if(confirm('¿Cerrar caja y reiniciar ventas y gastos a cero?')) { ventas=[]; gastos=[]; guardarVentasDB(); renderCorte(); showNotif('Caja cerrada','success'); }">🔒 Cerrar Día (Reiniciar)</button>
  </div>`;
}

function agregarGasto() {
  const desc = document.getElementById('desc-gasto').value.trim();
  const monto = parseFloat(document.getElementById('monto-gasto').value);
  if(!desc || !monto || monto <= 0) { showNotif('Datos de gasto inválidos', 'error'); return; }
  gastos.push({ desc, monto });
  guardarVentasDB(); renderCorte(); showNotif('Gasto registrado y restado de caja', 'success');
}

// ════ USUARIOS ════
function renderUsuarios(){
  document.getElementById('content').innerHTML=`
  <div style="display:flex;justify-content:flex-end;margin-bottom:18px;"><button class="btn btn-primary" onclick="openMo('mo-usuario')">➕ Nuevo Usuario</button></div>
  <div class="card"><div style="padding:0">
    <table><thead><tr><th>Usuario</th><th>Nombre</th><th>Rol</th><th>Estado</th><th>Acción</th></tr></thead>
      <tbody>${usuarios.map(u=>`<tr><td><b>${u.user}</b></td><td style="color:var(--text)">${u.nom}</td><td><span class="badge bg-pu">${u.rol.toUpperCase()}</span></td><td><span class="badge ${u.activo?'bg-gr':'bg-re'}">${u.activo?'Activo':'Inactivo'}</span></td><td><button class="btn btn-secondary btn-xs" onclick="const us=usuarios.find(x=>x.id===${u.id});us.activo=!us.activo;renderUsuarios();">${u.activo?'Desactivar':'Activar'}</button></td></tr>`).join('')}
      </tbody></table>
  </div></div>`;
}
function saveUsuario(){
  const nom=document.getElementById('us-nom').value.trim(); if(!nom)return;
  usuarios.push({id:Date.now(), nom, user:document.getElementById('us-user').value, rol:document.getElementById('us-rol').value, activo:true});
  closeMo('mo-usuario'); renderUsuarios(); showNotif('Usuario creado','success');
}

// ════ MENÚ ════
let editProdId = null;
function renderMenu(){
  document.getElementById('content').innerHTML=`
  <div style="display:flex;justify-content:flex-end;margin-bottom:18px;"><button class="btn btn-primary" onclick="openMoProd(null)">➕ Agregar Producto</button></div>
  <div class="card"><div style="padding:0">
    <table><thead><tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Estado</th><th>Acciones</th></tr></thead>
      <tbody>${productos.map(p=>`<tr><td><span style="font-size:18px;margin-right:8px">${p.ic}</span> <b style="color:var(--text)">${p.nom}</b></td><td>${p.cat}</td><td style="color:var(--accent);font-weight:800">$${p.precio}</td><td><span class="badge ${p.disp?'bg-gr':'bg-re'}">${p.disp?'Activo':'Oculto'}</span></td><td style="display:flex;gap:8px;">
      <button class="btn btn-secondary btn-xs" onclick="openMoProd(${p.id})">✏️ Editar</button>
      <button class="btn btn-secondary btn-xs" onclick="const pr=productos.find(x=>x.id===${p.id});pr.disp=!pr.disp;renderMenu();">${p.disp?'Ocultar':'Mostrar'}</button>
      <button class="btn btn-danger btn-xs" onclick="productos=productos.filter(x=>x.id!==${p.id});renderMenu();">✕</button></td></tr>`).join('')}
      </tbody></table>
  </div></div>`;
}
function openMoProd(id) {
  editProdId = id;
  if(id) {
    const p = productos.find(x=>x.id===id);
    document.getElementById('pr-nom').value = p.nom; document.getElementById('pr-cat').value = p.cat; document.getElementById('pr-precio').value = p.precio; document.getElementById('pr-icono').value = p.ic;
    document.getElementById('mo-prod-title').textContent = '✏️ Editar Producto';
  } else {
    ['pr-nom','pr-precio'].forEach(id=>document.getElementById(id).value=''); document.getElementById('pr-icono').value='🥪';
    document.getElementById('mo-prod-title').textContent = '🥪 Nuevo Producto';
  }
  openMo('mo-prod');
}
function saveProd(){
  const nom=document.getElementById('pr-nom').value.trim(); const precio=parseFloat(document.getElementById('pr-precio').value); if(!nom||!precio)return;
  if(editProdId) {
    const p = productos.find(x=>x.id===editProdId);
    p.nom = nom; p.cat = document.getElementById('pr-cat').value; p.precio = precio; p.ic = document.getElementById('pr-icono').value || '🥪';
  } else {
    productos.push({id:Date.now(), nom, cat:document.getElementById('pr-cat').value, precio, ic:document.getElementById('pr-icono').value||'🥪', disp:true});
  }
  closeMo('mo-prod'); renderMenu(); showNotif('Producto guardado','success');
}
</script>
</body>
</html>
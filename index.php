<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - 4 Fantásticos</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
  <style>
    /* ── DISEÑO OSCURO Y MORADO ── */
    :root {
      --bg: #050505; 
      --surface: #121212; 
      --border: #2a2a2a;
      --accent: #a855f7; 
      --accent2: #9333ea;
      --text: #f3f4f6; 
      --muted: #9ca3af;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
    
    .login-wrap { width: 420px; max-width: 95vw; }
    .login-logo { font-size: 32px; font-weight: 800; color: var(--accent); text-align: center; margin-bottom: 8px; }
    .login-tagline { text-align: center; color: var(--muted); font-size: 14px; margin-bottom: 32px; }
    
    .login-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 36px; box-shadow: 0 15px 35px rgba(0,0,0,0.8); }
    .login-card h2 { font-size: 16px; font-weight: 700; margin-bottom: 24px; text-align: center; color: var(--text); }
    
    /* ── TARJETAS DE ROLES ── */
    .roles-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 28px; }
    .role-btn { padding: 0; border: 1px solid var(--border); border-radius: 12px; cursor: pointer; transition: all 0.2s; background: var(--bg); display: flex; align-items: center; justify-content: center; height: 50px; }
    .role-btn:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.05); }
    .role-btn.sel { border-color: var(--accent); background: rgba(168, 85, 247, 0.15); border-width: 2px; }
    .role-name { font-size: 14px; font-weight: 700; color: var(--text); }
    
    /* ── FORMULARIOS ── */
    .fg { margin-bottom: 20px; } 
    label { display: block; font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
    input { width: 100%; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; padding: 14px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 14px; }
    input:focus { outline: none; border-color: var(--accent); }
    
    /* ── BOTÓN INGRESAR ── */
    .btn-primary { background: var(--accent); color: #fff; display: flex; align-items: center; justify-content: center; padding: 14px; border-radius: 8px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 700; cursor: pointer; border: none; transition: all 0.2s; width: 100%; margin-top: 12px; }
    .btn-primary:hover { background: var(--accent2); transform: translateY(-1px); }
  </style>
</head>
<body>

  <div class="login-wrap">
    <div class="login-logo">4 Fantásticos</div>
    <div class="login-tagline">Sistema Integral de Tortería</div>
    
    <div class="login-card">
      <h2>¿A qué módulo deseas ingresar?</h2>
      
      <div class="roles-grid">
        <div class="role-btn sel" onclick="seleccionarRol('admin', this)">
          <div class="role-name">Administrador</div>
        </div>
        <div class="role-btn" onclick="seleccionarRol('mesero', this)">
          <div class="role-name">Mesero</div>
        </div>
        <div class="role-btn" onclick="seleccionarRol('cocina', this)">
          <div class="role-name">Cocina</div>
        </div>
        <div class="role-btn" onclick="seleccionarRol('repartidor', this)">
          <div class="role-name">Repartidor</div>
        </div>
      </div>
      
      <div class="fg">
        <label>Usuario / Correo</label>
        <!-- Le pusimos un ID para cambiarlo con JavaScript -->
        <input type="text" id="login-user" value="admin@torteria.com" readonly style="color: var(--muted); cursor: not-allowed;">
      </div>
      <div class="fg">
        <label>Contraseña</label>
        <!-- ID agregado y sin valor por defecto -->
        <input type="password" id="login-pass" placeholder="••••••••">
      </div>
      
      <button class="btn-primary" onclick="ingresarAlSistema()">
        Ingresar al Sistema →
      </button>
    </div>
  </div>

  <script>
    // Variables iniciales
    let rutaDestino = 'panel.php';
    
    // Diccionario con los correos automáticos
    const correos = {
      'admin': 'admin@torteria.com',
      'mesero': 'mesero@torteria.com',
      'cocina': 'cocina@torteria.com',
      'repartidor': 'repartidor@torteria.com'
    };

    function seleccionarRol(rol, elemento) {
      // 1. Cambia el color del botón seleccionado
      document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('sel'));
      elemento.classList.add('sel');

      // 2. Define a qué página te va a llevar
      if (rol === 'admin') {
        rutaDestino = 'panel.php';
      } else if (rol === 'mesero') {
        rutaDestino = 'mesero_panel.php';
      } else if (rol === 'cocina') {
        rutaDestino = 'cocina_pedidos.php';
      } else if (rol === 'repartidor') {
        rutaDestino = 'repartidor_entregas.php';
      }

      // 3. Autocompleta el correo
      document.getElementById('login-user').value = correos[rol];
      
      // 4. Limpia la contraseña anterior (por seguridad)
      document.getElementById('login-pass').value = '';
      
      // 5. Pone el cursor en la contraseña para que escribas directo
      document.getElementById('login-pass').focus();
    }

    function ingresarAlSistema() {
      // 6. Validación de contraseña vacía
      const password = document.getElementById('login-pass').value;
      if (password.trim() === '') {
        alert('Por favor, ingresa tu contraseña para acceder al módulo.');
        document.getElementById('login-pass').focus();
        return;
      }
      
      // Si hay contraseña, ingresa al sistema
      window.location.href = rutaDestino;
    }
  </script>

</body>
</html>
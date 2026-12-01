<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>API Sanitaria</title>
</head>
<body>
@verbatim
<h1>API Sanitaria</h1>

<form onsubmit="login(event)">
    <p><input id="email" type="email" placeholder="Email" value="paciente1@salud.test"></p>
    <p><input id="password" type="password" placeholder="Contraseña" value="password"></p>
    <button>Login</button>
</form>

<p><button onclick="me()">Ver mis datos</button></p>

<pre id="response"></pre>

<script>
let token = '';

async function call(method, url, body) {
    const response = await fetch(url, {
        method,
        headers: { Accept: 'application/json', 'Content-Type': 'application/json', Authorization: 'Bearer ' + token },
        body: body ? JSON.stringify(body) : undefined,
    });
    const json = await response.json();
    document.getElementById('response').textContent = 'HTTP ' + response.status + '\n' + JSON.stringify(json, null, 2);
    return json;
}

async function login(event) {
    event.preventDefault();
    const json = await call('POST', '/api/login', {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
    });
    token = json.success ? json.data.token : '';
}

function me() {
    call('GET', '/api/me');
}
</script>
@endverbatim
</body>
</html>

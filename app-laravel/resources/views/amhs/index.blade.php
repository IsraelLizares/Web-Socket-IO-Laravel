<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mensajes AMHS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.cs
s">
</head>

<body>
    <div class="container mt-4">
        <h3>Mensajes AMHS en Tiempo Real</h3>
        <table class="table table-bordered" id="tabla-amhs">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Vuelo</th>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Línea Aérea</th>
                </tr>
            </thead>
            <tbody id="contenido-amhs">
                <!-- Se llenará automáticamente -->
            </tbody>
        </table>
    </div>
    <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
    <script>
        const socket = io('http://localhost:3001');
        socket.on('amhs_actualizado', function(data) {
            let html = '';
            data.forEach(item => {
                html += `<tr>
<td>${item.id}</td>
<td>${item.fecha}</td>
<td>${item.hora}</td>
<td>${item.vuelo}</td>
<td>${item.origen}</td>
<td>${item.destino}</td>
<td>${item.linea_aerea}</td>
</tr>`;
            });
            document.getElementById('contenido-amhs').innerHTML = html;
        });
    </script>
</body>

</html>

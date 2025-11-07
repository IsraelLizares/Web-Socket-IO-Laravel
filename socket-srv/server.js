const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const { Pool } = require('pg');
const cors = require('cors');
const app = express();
app.use(cors());
const server = http.createServer(app);
const io = new Server(server, {
    cors: {
        origin: "*", // ⚠️ En producción, pon la IP exacta o dominio
        methods: ["GET", "POST"]
    }
});
// Conexión PostgreSQL [CAMBIAR CON TUS DATOS DE CONEXION]
const pool = new Pool({
    user: 'postgres',
    host: 'localhost',
    database: 'db_amhs',
    password: 'admin123.',
    port: 5432,
});

// Cada 5 segundos, obtiene los últimos mensajes y los emite
setInterval(async () => {
    const result = await pool.query(
        'SELECT * FROM amhs WHERE activo = TRUE ORDER BY id DESC LIMIT 20'
    );
    io.emit('amhs_actualizado', result.rows);
}, 5000); // cada 5 segundos
io.on('connection', (socket) => {
    console.log('Cliente conectado');
});
server.listen(3001, () => {
    console.log('Socket.IO corriendo en http://localhost:3001');
});

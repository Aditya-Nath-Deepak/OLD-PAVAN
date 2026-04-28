const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const app = express();

app.use(cors());
app.use(express.json());

const db = mysql.createConnection({host: 'localhost', user: 'root', password: 'root', database: 'complaints'});

app.post('/login', (req, res) => {
    const {username, password, role} = req.body;
    db.query('SELECT * FROM users WHERE username=? AND password=? AND role=?', [username, password, role], (err, result) => {
        res.json(result.length > 0 ? {success: true} : {success: false});
    });
});

app.post('/complaint', (req, res) => {
    const {student, complaint} = req.body;
    db.query('INSERT INTO complaints (student, complaint) VALUES (?, ?)', [student, complaint], () => {
        res.json({success: true});
    });
});

app.get('/complaints', (req, res) => {
    db.query('SELECT * FROM complaints', (err, result) => {
        res.json(result);
    });
});

app.listen(5000);

const express = require('express');
const mysql = require('mysql2');
const cors = require('cors');
const app = express();

app.use(cors());
app.use(express.json());

const db = mysql.createConnection({host: 'localhost', user: 'root', password: 'root', database: 'results'});

app.post('/calculate', (req, res) => {
    const {name, marks} = req.body;
    const total = marks.reduce((sum, m) => sum + m.mse * 0.3 + m.ese * 0.7, 0);
    db.query('INSERT INTO results (name, total) VALUES (?, ?)', [name, total], () => {
        res.json({total: total.toFixed(2), percentage: (total / 4).toFixed(2)});
    });
});

app.listen(5000);

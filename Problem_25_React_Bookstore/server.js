const express = require('express');
const cors = require('cors');
const app = express();

app.use(cors());
app.use(express.json());

let users = [];
let books = [{id: 1, title: 'Book 1', price: 500}, {id: 2, title: 'Book 2', price: 600}];

app.post('/register', (req, res) => {
    users.push(req.body);
    res.json({success: true});
});

app.post('/login', (req, res) => {
    const user = users.find(u => u.username === req.body.username && u.password === req.body.password);
    res.json({success: !!user});
});

app.get('/books', (req, res) => {
    res.json(books);
});

app.listen(5000);

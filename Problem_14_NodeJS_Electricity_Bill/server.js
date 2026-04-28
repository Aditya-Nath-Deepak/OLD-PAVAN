const express = require('express');
const app = express();

app.use(express.static('public'));
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

app.post('/calculate', (req, res) => {
    let units = Number(req.body.units);
    let bill = 0;

    if (units <= 50)
        bill = units * 3.5;
    else if (units <= 150)
        bill = 50 * 3.5 + (units - 50) * 4;
    else if (units <= 250)
        bill = 50 * 3.5 + 100 * 4 + (units - 150) * 5.2;
    else
        bill = 50 * 3.5 + 100 * 4 + 100 * 5.2 + (units - 250) * 6.5;

    res.json({ bill: bill.toFixed(2) });
});

app.listen(3000, () => {
    console.log("Running on http://localhost:3000");
});
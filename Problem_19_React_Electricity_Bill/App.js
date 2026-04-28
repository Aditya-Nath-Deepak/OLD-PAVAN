import React, { useState } from 'react';

function App() {
  const [units, setUnits] = useState('');
  const [bill, setBill] = useState(0);

  const calculate = () => {
    let u = parseFloat(units);
    let b = 0;
    if (u <= 50) b = u * 3.5;
    else if (u <= 150) b = 50 * 3.5 + (u - 50) * 4;
    else if (u <= 250) b = 50 * 3.5 + 100 * 4 + (u - 150) * 5.2;
    else b = 50 * 3.5 + 100 * 4 + 100 * 5.2 + (u - 250) * 6.5;
    setBill(b.toFixed(2));
  };

  return (
    <div style={{padding: '20px'}}>
      <h2>Electricity Bill Calculator</h2>
      <input type="number" value={units} onChange={(e) => setUnits(e.target.value)} placeholder="Enter units" />
      <button onClick={calculate}>Calculate</button>
      <p>Bill: Rs. {bill}</p>
    </div>
  );
}

export default App;

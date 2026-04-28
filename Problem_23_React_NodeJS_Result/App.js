import React, { useState } from 'react';

function App() {
  const [name, setName] = useState('');
  const [marks, setMarks] = useState([{mse: '', ese: ''}, {mse: '', ese: ''}, {mse: '', ese: ''}, {mse: '', ese: ''}]);
  const [result, setResult] = useState(null);

  const calculate = () => {
    fetch('http://localhost:5000/calculate', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({name, marks})
    }).then(r => r.json()).then(setResult);
  };

  return (
    <div style={{padding: '20px'}}>
      <h2>VIT Result System</h2>
      <input placeholder="Name" onChange={(e) => setName(e.target.value)} />
      {marks.map((m, i) => (
        <div key={i}>
          <h4>Subject {i + 1}</h4>
          <input placeholder="MSE" onChange={(e) => {
            const newMarks = [...marks];
            newMarks[i].mse = e.target.value;
            setMarks(newMarks);
          }} />
          <input placeholder="ESE" onChange={(e) => {
            const newMarks = [...marks];
            newMarks[i].ese = e.target.value;
            setMarks(newMarks);
          }} />
        </div>
      ))}
      <button onClick={calculate}>Calculate</button>
      {result && <p>Total: {result.total}, Percentage: {result.percentage}%</p>}
    </div>
  );
}

export default App;

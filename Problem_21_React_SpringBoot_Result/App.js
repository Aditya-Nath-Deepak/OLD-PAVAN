import React, { useState } from 'react';

function App() {
  const [marks, setMarks] = useState({sub1Mse: '', sub1Ese: '', sub2Mse: '', sub2Ese: '', sub3Mse: '', sub3Ese: '', sub4Mse: '', sub4Ese: ''});
  const [result, setResult] = useState(null);

  const calculate = () => {
    const total = (parseFloat(marks.sub1Mse) * 0.3 + parseFloat(marks.sub1Ese) * 0.7) +
                  (parseFloat(marks.sub2Mse) * 0.3 + parseFloat(marks.sub2Ese) * 0.7) +
                  (parseFloat(marks.sub3Mse) * 0.3 + parseFloat(marks.sub3Ese) * 0.7) +
                  (parseFloat(marks.sub4Mse) * 0.3 + parseFloat(marks.sub4Ese) * 0.7);
    setResult({total: total.toFixed(2), percentage: (total / 4).toFixed(2)});
  };

  return (
    <div style={{padding: '20px'}}>
      <h2>VIT Result System</h2>
      {['sub1', 'sub2', 'sub3', 'sub4'].map((sub, i) => (
        <div key={i}>
          <h4>Subject {i + 1}</h4>
          <input placeholder="MSE (30)" onChange={(e) => setMarks({...marks, [sub + 'Mse']: e.target.value})} />
          <input placeholder="ESE (70)" onChange={(e) => setMarks({...marks, [sub + 'Ese']: e.target.value})} />
        </div>
      ))}
      <button onClick={calculate}>Calculate</button>
      {result && <p>Total: {result.total}, Percentage: {result.percentage}%</p>}
    </div>
  );
}

export default App;

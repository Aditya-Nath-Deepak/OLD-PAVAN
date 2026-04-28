import React, { useState } from 'react';

function App() {
  const [view, setView] = useState('studentLogin');
  const [user, setUser] = useState('');
  const [complaints, setComplaints] = useState([]);

  const login = (role) => {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    fetch('http://localhost:5000/login', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({username, password, role})
    }).then(r => r.json()).then(d => {
      if (d.success) {
        setUser(username);
        setView(role === 'student' ? 'complaint' : 'adminView');
        if (role === 'admin') loadComplaints();
      }
    });
  };

  const submitComplaint = () => {
    const complaint = document.getElementById('complaint').value;
    fetch('http://localhost:5000/complaint', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({student: user, complaint})
    }).then(() => alert('Complaint submitted'));
  };

  const loadComplaints = () => {
    fetch('http://localhost:5000/complaints').then(r => r.json()).then(setComplaints);
  };

  return (
    <div style={{padding: '20px'}}>
      {view === 'studentLogin' && (
        <div>
          <h2>Student Login</h2>
          <input id="username" placeholder="Username" /><br/>
          <input id="password" type="password" placeholder="Password" /><br/>
          <button onClick={() => login('student')}>Login</button>
          <button onClick={() => setView('adminLogin')}>Admin Login</button>
        </div>
      )}
      {view === 'adminLogin' && (
        <div>
          <h2>Admin Login</h2>
          <input id="username" placeholder="Username" /><br/>
          <input id="password" type="password" placeholder="Password" /><br/>
          <button onClick={() => login('admin')}>Login</button>
          <button onClick={() => setView('studentLogin')}>Student Login</button>
        </div>
      )}
      {view === 'complaint' && (
        <div>
          <h2>Register Complaint</h2>
          <textarea id="complaint" placeholder="Enter complaint"></textarea><br/>
          <button onClick={submitComplaint}>Submit</button>
        </div>
      )}
      {view === 'adminView' && (
        <div>
          <h2>All Complaints</h2>
          {complaints.map((c, i) => <div key={i}><b>{c.student}:</b> {c.complaint}</div>)}
        </div>
      )}
    </div>
  );
}

export default App;

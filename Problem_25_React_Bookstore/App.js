import React, { useState } from 'react';

function App() {
  const [view, setView] = useState('home');
  const books = [{title: 'Book 1', price: 500}, {title: 'Book 2', price: 600}];

  return (
    <div style={{padding: '20px'}}>
      <nav>
        <button onClick={() => setView('home')}>Home</button>
        <button onClick={() => setView('login')}>Login</button>
        <button onClick={() => setView('register')}>Register</button>
        <button onClick={() => setView('catalogue')}>Catalogue</button>
      </nav>
      {view === 'home' && <h2>Welcome to Online Bookstore</h2>}
      {view === 'login' && (
        <div>
          <h2>Login</h2>
          <input placeholder="Username" /><br/>
          <input type="password" placeholder="Password" /><br/>
          <button>Login</button>
        </div>
      )}
      {view === 'register' && (
        <div>
          <h2>Register</h2>
          <input placeholder="Username" /><br/>
          <input placeholder="Email" /><br/>
          <input type="password" placeholder="Password" /><br/>
          <button>Register</button>
        </div>
      )}
      {view === 'catalogue' && (
        <div>
          <h2>Books</h2>
          {books.map((b, i) => <div key={i}>{b.title} - Rs. {b.price}</div>)}
        </div>
      )}
    </div>
  );
}

export default App;

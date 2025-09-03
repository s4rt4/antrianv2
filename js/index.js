// js/index.js
(function(){
  const $ = id => document.getElementById(id);
  const takeBtn = $('takeBtn');
  const reprintBtn = $('reprintBtn');
  const myTicketEl = $('myTicket');
  const lastCalledEl = $('lastCalled');
  const lastTakenEl = $('lastTaken');
  const remainingEl = $('remaining');
  const showCallBtn = $('showCallBtn');
  const clock = $('clock');
  const themeBtn = $('themeBtn');

  // Clock
  function updateClock(){ clock.innerText = new Date().toLocaleString(); }
  setInterval(updateClock,1000); updateClock();

  // Theme toggle
  const savedTheme = localStorage.getItem('theme') || 'light';
  if (savedTheme === 'dark') document.body.classList.add('dark');
  themeBtn.addEventListener('click', ()=>{
    document.body.classList.toggle('dark');
    localStorage.setItem('theme', document.body.classList.contains('dark') ? 'dark' : 'light');
  });

  // Fetch queue stats
  function fetchStats(){
    fetch('api/stats.php')
      .then(r=>{
        if(!r.ok) throw new Error("HTTP "+r.status);
        return r.json();
      })
      .then(j=>{
        if(!j.ok) return;
        lastCalledEl.innerText = j.lastCalled || '—';
        lastTakenEl.innerText = j.lastTaken || '—';
        remainingEl.innerText = j.remaining;
      })
      .catch(e=>{
        console.error("Stats fetch error:", e);
      });
  }
  setInterval(fetchStats,1000);
  fetchStats();

  // Take ticket
  takeBtn.addEventListener('click', ()=>{
    takeBtn.disabled = true;
    fetch('api/take_ticket.php', { method: 'POST' })
      .then(r=>{
        if(!r.ok) throw new Error("HTTP "+r.status);
        return r.json();
      })
      .then(j=>{
        takeBtn.disabled = false;
        if(!j.ok){
          if(j.error === 'sold_out') alert('Tickets sold out for today.');
          else alert('Error taking ticket.');
          return;
        }
        sessionStorage.setItem('myTicket', j.number);
        myTicketEl.innerText = 'Your Ticket: ' + j.number;
        // print ticket
        const w = window.open('', '_blank','width=360,height=420');
                          w.document.write(`
                    <html>
                    <head>
                      <title>Ticket</title>
                      <link rel="stylesheet" href="ticket-logo.css">
                      <style>
                        /* styling lain ticket */
                      </style>
                    </head>
                    <body>
                      <div class="ticket">
                        <div class="logo"></div>
                        <h2>DINAS PELAYANAN PUBLIK</h2>
                        <h3>Loket 1</h3>
                        <h1>${j.number}</h1>
                        <p>${new Date().toLocaleString()}</p>
                        <div class="footer">Harap menunggu panggilan</div>
                      </div>
                    </body>
                    </html>
                  `);


        w.document.close();
        w.print();
      })
      .catch(e=>{
        takeBtn.disabled = false;
        console.error("Take ticket error:", e);
        alert('Network error: ' + e.message);
      });
  });

  // Reprint ticket
  reprintBtn.addEventListener('click', ()=>{
    const t = sessionStorage.getItem('myTicket');
    if(!t){
      alert('You have not taken a ticket on this device.');
      return;
    }
    const w = window.open('', '_blank','width=360,height=420');
    w.document.write(`
      <html>
        <head>
          <title>Reprint</title>
          <style>
            body{font-family:Arial;text-align:center;padding:20px}
            h1{font-size:60px}
          </style>
        </head>
        <body>
          <h2>Ticket (Reprint)</h2>
          <h1>${t}</h1>
          <p>${new Date().toLocaleString()}</p>
        </body>
      </html>
    `);
    w.document.close();
    w.print();
  });

  // Show current call
  showCallBtn.addEventListener('click', ()=>{
    fetch('api/stats.php')
      .then(r=>{
        if(!r.ok) throw new Error("HTTP "+r.status);
        return r.json();
      })
      .then(j=>{
        if(!j.ok){
          alert('Error fetching current call.');
          return;
        }
        if(j.lastCalled <= 0) {
          alert('No calls yet.');
        } else {
          alert('Now calling: ' + j.lastCalled);
        }
      })
      .catch(e=>{
        console.error("Show call error:", e);
        alert("Network error: " + e.message);
      });
  });

})();

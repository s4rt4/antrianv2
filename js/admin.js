// js/admin.js
(function(){
  const $ = id => document.getElementById(id);
  const callBtn = $('callBtn');
  const repeatBtn = $('repeatBtn');
  const resetBtn = $('resetBtn');
  const saveMaxBtn = $('saveMaxBtn');
  const maxTicketsInput = $('maxTickets');
  const adminLastCalled = $('adminLastCalled');
  const adminLastTaken = $('adminLastTaken');
  const adminRemaining = $('adminRemaining');
  const logoutBtn = $('logoutBtn');
  const clockAdmin = $('clockAdmin');

  function updateClock(){ clockAdmin.innerText = new Date().toLocaleString(); }
  setInterval(updateClock,1000); updateClock();

  // fetch stats and fill max tickets input
  function fetchStats(){
    fetch('api/stats.php')
      .then(r=>{
        if(!r.ok) throw new Error('HTTP '+r.status);
        return r.json();
      })
      .then(j=>{
        if(!j.ok) return;
        adminLastCalled.innerText = j.lastCalled || '—';
        adminLastTaken.innerText = j.lastTaken || '—';
        adminRemaining.innerText = j.remaining;
        // don't overwrite while admin typing
        if (document.activeElement !== maxTicketsInput) {
          maxTicketsInput.value = j.maxTickets || '';
        }
      })
      .catch(e=>{
        console.error("Stats error:", e);
      });
  }
  setInterval(fetchStats,1000);
  fetchStats();

  // audio player: play a sequence of files
  function playFiles(list) {
    if(!list || !list.length) return;
    let i = 0;
    const base = 'sounds/';
    function playNext() {
      if (i >= list.length) return;
      const src = base + list[i];
      const a = new Audio(src);
      a.play().catch(err => {
        console.error('Play error', err);
      });
      a.onended = function() {
        i++;
        playNext();
      };
    }
    playNext();
  }

  callBtn.addEventListener('click', ()=>{
    callBtn.disabled = true;
    fetch('api/call_next.php', { method: 'POST' })
      .then(r=>{
        callBtn.disabled = false;
        if(!r.ok) throw new Error('HTTP '+r.status);
        return r.json();
      })
      .then(j=>{
        if(!j.ok){
          // handle server error codes
          if (j.error === 'no_ticket') {
            // nothing taken yet
            playFiles(['belumadaantrian.mp3']);
            return;
          }
          if (j.error === 'all_called' || j.error === 'finished' || j.error === 'no_more') {
            // all tickets called
            playFiles(['antrianhabis.mp3']);
            return;
          }
          // fallback alert
          alert('Error calling next: ' + (j.error||'unknown'));
          return;
        }

        // success
        adminLastCalled.innerText = j.number;
        playFiles(j.files || []);
      })
      .catch(e=>{
        callBtn.disabled = false;
        console.error("Call error:", e);
        alert('Network error: ' + e.message);
      });
  });

  repeatBtn.addEventListener('click', ()=>{
    repeatBtn.disabled = true;
    fetch('api/repeat_call.php', { method: 'POST' })
      .then(r=>{
        repeatBtn.disabled = false;
        if(!r.ok) throw new Error('HTTP '+r.status);
        return r.json();
      })
      .then(j=>{
        if(!j.ok) {
          if (j.error === 'no_call' || j.error === 'no_last') {
            alert('No last call to repeat');
            return;
          }
          alert('Error: ' + (j.error||'unknown'));
          return;
        }
        playFiles(j.files || []);
      })
      .catch(e=>{
        repeatBtn.disabled = false;
        console.error("Repeat error:", e);
        alert('Network error: ' + e.message);
      });
  });

  resetBtn.addEventListener('click', ()=>{
    if(!confirm('Reset all today tickets?')) return;
    fetch('api/reset.php', { method: 'POST' })
      .then(r=>{
        if(!r.ok) throw new Error('HTTP '+r.status);
        return r.json();
      })
      .then(j=>{
        if(j.ok) {
          // clear UI immediately
          adminLastCalled.innerText = '—';
          adminLastTaken.innerText = '—';
          adminRemaining.innerText = '—';
          maxTicketsInput.value = maxTicketsInput.value || '';
          alert('Reset done');
          fetchStats();
        } else {
          alert('Reset failed: ' + (j.error || 'unknown'));
        }
      })
      .catch(e=>{
        console.error("Reset error:", e);
        alert('Network error: ' + e.message);
      });
  });

  saveMaxBtn.addEventListener('click', ()=>{
    const v = parseInt(maxTicketsInput.value) || 0;
    if (v <= 0 || v > 500) { alert('Enter a valid number 1–500'); return; }
    fetch('api/set_setting.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({name:'max_tickets_per_day', value: String(v)})
    }).then(r=>r.json()).then(j=>{
      if(j.ok) alert('Saved');
      else if (j.error === 'out_of_range') alert('Value must be 1–500');
      else alert('Failed to save');
    }).catch(e=>{
      console.error("Save setting error:", e);
      alert('Network error: ' + e.message);
    });
  });

  logoutBtn.addEventListener('click', ()=>{
    fetch('api/logout.php', { method: 'POST' })
      .finally(()=> window.location.href = 'login.php');
  });

})();

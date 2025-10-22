(function(){
  const $ = (sel, ctx=document) => ctx.querySelector(sel);
  const $$ = (sel, ctx=document) => Array.from(ctx.querySelectorAll(sel));

  const storage = {
    get(key, fallback){
      try{ return JSON.parse(localStorage.getItem(key)) ?? fallback; }catch{ return fallback }
    },
    set(key, value){ localStorage.setItem(key, JSON.stringify(value)); }
  };

  function setYear(){ const y = new Date().getFullYear(); const el=$('#year'); if(el) el.textContent = y; }

  // Auth
  function getUser(){ return storage.get('user', null); }
  function setUser(user){ storage.set('user', user); }
  function clearUser(){ localStorage.removeItem('user'); }

  function requireAuthOnHome(){
    const isHome = (location.pathname.split('/').pop() || 'index.html') === 'index.html';
    if(!isHome) return;
    if(!getUser()){
      location.href = 'login.php';
    }
  }

  function updateAuthLinks(){
    const user = getUser();
    const login = $('#nav-login');
    const register = $('#nav-register');
    const logout = $('#nav-logout');
    if(!login || !register || !logout) return;
    if(user){
      login.style.display = 'none';
      register.style.display = 'none';
      logout.classList.remove('hide');
    } else {
      login.style.display = '';
      register.style.display = '';
      logout.classList.add('hide');
    }
  }

  // Nav active
  function setActiveNav(){
    const path = location.pathname.split('/').pop() || 'index.html';
    $$('.nav a, .side-nav a').forEach(a => {
      const href = a.getAttribute('href');
      if(href === path){ a.classList.add('active'); }
    });
  }

  // Cart
  function getCart(){ return storage.get('cartItems', []); }
  function setCart(items){ storage.set('cartItems', items); updateNavCartCount(); }
  function updateNavCartCount(){
    const n = getCart().reduce((s,i)=>s+i.qty,0);
    const c = $('#nav-cart-count'); if(c) c.textContent = String(n);
    const pill = $('#pill-cart-count'); if(pill) pill.textContent = `${n} Items`;
  }
  function addToCart(item){
    const cart = getCart();
    const existing = cart.find(i => i.id === item.id);
    if(existing){ existing.qty += item.qty; }
    else { cart.push(item); }
    setCart(cart);
  }
  function removeFromCart(id){ setCart(getCart().filter(i=>i.id!==id)); }
  function changeQty(id, delta){
    const cart = getCart().map(i => i.id===id ? { ...i, qty: Math.max(1, i.qty + delta)} : i);
    setCart(cart);
  }
  function cartTotal(){ return getCart().reduce((s,i)=> s + i.price * i.qty, 0); }

  // final order placement helper
  function placeOrder(items, paymentInfo){
    const order = {
      id: 'ord_' + Date.now(),
      items: items,
      total: cartTotal(),
      placedAt: new Date().toISOString(),
      image: 'images/order-sample.png',
      payment: paymentInfo || {}
    };
    const orders = storage.get('orders', []);
    orders.unshift(order);
    storage.set('orders', orders);
    alert('Order placed successfully!');
    setCart([]);
    location.href = 'orders.html';
  }

  function bindAddToCart(){
    $$('.add-to-cart').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const price = parseFloat(btn.getAttribute('data-price') || '0');
        addToCart({ id, name, price, qty: 1 });
        btn.disabled = true;
        const original = btn.textContent;
        btn.textContent = 'Added!';
        setTimeout(()=>{ btn.disabled = false; btn.textContent = original; }, 700);
      });
    });
  }

  // Cart page renderer
  function renderCartPage(){
    const table = $('#cart-table');
    if(!table) return;
    const tbody = table.querySelector('tbody');
    const tfootTotal = $('#cart-total');
    const items = getCart();
    tbody.innerHTML = items.map(i => `
      <tr>
        <td>${i.name}</td>
        <td>${i.price.toFixed(2)}</td>
        <td>
          <span class="qty">
            <button type="button" data-action="dec" data-id="${i.id}">-</button>
            <strong>${i.qty}</strong>
            <button type="button" data-action="inc" data-id="${i.id}">+</button>
          </span>
        </td>
        <td>${(i.price * i.qty).toFixed(2)}</td>
        <td><button class="btn" type="button" data-action="remove" data-id="${i.id}">Remove</button></td>
      </tr>
    `).join('');
    if(tfootTotal) tfootTotal.textContent = `${cartTotal().toFixed(2)}`;

    const sumItems = $('#sum-items');
    const sumPrice = $('#sum-price');
    if(sumItems) sumItems.textContent = String(items.reduce((s,i)=>s+i.qty,0));
    if(sumPrice) sumPrice.textContent = `${cartTotal().toFixed(2)}`;

    // note: click handlers are bound once in bindCartDelegation()
  }

  function bindCartDelegation(){
    const table = $('#cart-table');
    if(!table || table.dataset.bound === 'true') return;
    table.dataset.bound = 'true';
    table.addEventListener('click', (e) => {
      const t = e.target;
      if(!(t instanceof Element)) return;
      const action = t.getAttribute('data-action');
      const id = t.getAttribute('data-id');
      if(!action || !id) return;
      if(action==='inc') changeQty(id, +1);
      if(action==='dec') changeQty(id, -1);
      if(action==='remove') removeFromCart(id);
      renderCartPage();
    });
  }

  // Checkout page
  function renderCheckout(){
    const list = $('#checkout-items');
    const total = $('#checkout-total');
    if(!list || !total) return;
    const items = getCart();
    list.innerHTML = items.map(i => `<li>${i.qty} × ${i.name} — ${(i.price*i.qty).toFixed(2)}</li>`).join('');
    total.textContent = `${cartTotal().toFixed(2)}`;

    const form = $('#checkout-form');
    if(form){
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        if(items.length===0){ alert('Your cart is empty.'); return; }
        const modal = $('#payment-modal');
        const payAmount = $('#pay-amount');
          if(modal && payAmount){
          payAmount.textContent = `${cartTotal().toFixed(2)}`;
          modal.setAttribute('aria-hidden','false');          // bind modal interactions once
          if(modal.dataset.bound !== 'true'){
            modal.dataset.bound = 'true';
            const pmClose = $('#pm-close');
            const payBtn = $('#pay-button');
            const options = $$('.pm-option', modal);
            const panels = $$('.pm-panel', modal);
            const bankButtons = $$('.bank', modal);
            const overlay = $('#pay-overlay');
            const payMsg = $('#pay-msg');

            let selectedMethod = 'card';
            let selectedBank = null;

            function showPanelFor(method){
              panels.forEach(p => { p.style.display = (p.getAttribute('data-for')===method) ? '' : 'none'; });
              options.forEach(o => {
                const m = o.getAttribute('data-method');
                const isActive = m===method;
                o.classList.toggle('active', isActive);
                o.setAttribute('aria-pressed', String(isActive));
              });
              // if switching to QR, generate a random QR code
              if(method === 'qr'){
                const qrPanel = panels.find(p => p.getAttribute('data-for')==='qr');
                if(qrPanel){
                  const token = 'pay_' + Math.random().toString(36).slice(2,10) + Date.now().toString(36).slice(-4);
                  
                    const payloadObj = { token, amount: cartTotal().toFixed(2) };
                    const payload = JSON.stringify(payloadObj);
                    const qrBox = qrPanel.querySelector('.qr-box');
                    qrBox.innerHTML = '';
                    const container = document.createElement('div');
                    qrBox.appendChild(container);
                    // generate QR locally into a canvas (QRCode is the small generator added)
                    try{
                      QRCode(container, { text: payload, width: 180 });
                    }catch(err){
                      // fallback: show text
                      container.textContent = payload;
                    }
                    const canvas = container.querySelector('canvas');
                    const dataUrl = canvas ? canvas.toDataURL('image/png') : null;
                    if(modal) modal.dataset.qrToken = token;
                    if(modal && dataUrl) modal.dataset.qrData = dataUrl;

                    // add copy/download controls
                    let ctrl = qrPanel.querySelector('.qr-ctrl');
                    if(!ctrl){
                      ctrl = document.createElement('div'); ctrl.className = 'qr-ctrl'; ctrl.style.marginTop='8px';
                      const copyBtn = document.createElement('button'); copyBtn.className='btn'; copyBtn.textContent='Copy Code';
                      const dlBtn = document.createElement('button'); dlBtn.className='btn'; dlBtn.style.marginLeft='8px'; dlBtn.textContent='Download';
                      ctrl.appendChild(copyBtn); ctrl.appendChild(dlBtn); qrPanel.appendChild(ctrl);
                      copyBtn.addEventListener('click', ()=>{ navigator.clipboard && navigator.clipboard.writeText(token); alert('QR token copied'); });
                      dlBtn.addEventListener('click', ()=>{
                        const href = (modal && modal.dataset.qrData) ? modal.dataset.qrData : null;
                        if(href){ const a=document.createElement('a'); a.href=href; a.download='payment-qr.png'; document.body.appendChild(a); a.click(); a.remove(); }
                        else alert('No QR image available to download');
                      });
                    }
                }
              }
            }

            options.forEach(o => {
              o.addEventListener('click', ()=>{
                selectedMethod = o.getAttribute('data-method');
                showPanelFor(selectedMethod);
              });
            });

            bankButtons.forEach(b => b.addEventListener('click', ()=>{
              bankButtons.forEach(x=>x.classList.remove('active'));
              b.classList.add('active');
              selectedBank = b.getAttribute('data-bank');
            }));

            if(pmClose) pmClose.addEventListener('click', ()=> modal.setAttribute('aria-hidden','true'));

            if(payBtn) payBtn.addEventListener('click', ()=>{
              // basic validation for demonstration
              if(selectedMethod === 'card'){
                const num = $('#card-number').value.trim();
                const cvv = $('#card-cvv').value.trim();
                if(num.length < 12 || cvv.length < 3){ alert('Enter valid card number and CVV'); return; }
              }

              // show overlay
              if(overlay){ overlay.setAttribute('aria-hidden','false'); payMsg.textContent = 'Processing payment...'; }

              // simulate async payment processing
              setTimeout(()=>{
                if(overlay){ overlay.classList.add('success'); payMsg.textContent = 'Payment successful'; }
                setTimeout(()=>{
                  if(overlay){ overlay.setAttribute('aria-hidden','true'); overlay.classList.remove('success'); }
                  modal.setAttribute('aria-hidden','true');
                  const paymentInfo = { method: selectedMethod, bank: selectedBank };
                  if(selectedMethod === 'qr' && modal && modal.dataset.qrToken){ paymentInfo.qrToken = modal.dataset.qrToken; }
                  placeOrder(items, paymentInfo);
                }, 900);
              }, 1200);
            });

            // show initial panel
            showPanelFor(selectedMethod);
          }
        } else {
          // fallback: immediately place order
          placeOrder(items);
        }
      });
    }
  }

  // Register
  function bindRegister(){
    const form = $('#register-form');
    if(!form) return;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const username = ($('#reg-username') && $('#reg-username').value.trim()) || '';
      const name = ($('#reg-name') && $('#reg-name').value.trim()) || '';
      const email = ($('#reg-email') && $('#reg-email').value.trim()) || '';
      const password = ($('#reg-password') && $('#reg-password').value) || '';
      if(!name || !email || !password){ alert('Please fill all fields'); return; }
      // if username not provided, derive from name
      const finalUsername = username || (name ? name.split(' ')[0].toLowerCase() : 'user'+Date.now());
  setUser({ username: finalUsername, name, email });
  alert('Registration successful. Please login to continue.');
  location.href = 'login.php';
    });
  }

  // Login
  function bindLogin(){
    const form = $('#login-form');
    if(!form) return;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const username = ($('#log-username') && $('#log-username').value.trim()) || '';
      const email = ($('#log-email') && $('#log-email').value.trim()) || '';
      const password = ($('#log-password') && $('#log-password').value) || '';
      if(!email || !password){ alert('Enter email and password'); return; }
      const existing = getUser() || {};
      // save username when provided
  setUser({ ...existing, username: username || existing.username || '', email });
  // clear cart on login
  setCart([]);
  alert('Logged in successfully — your cart has been cleared.');
  location.href = 'home.html';
    });
  }

  // Logout
  function handleLogout(){
    const logoutBanner = $('#logout-banner');
    if(!logoutBanner) return;
    clearUser();
    updateAuthLinks();
  logoutBanner.textContent = 'You have been logged out.';
  setTimeout(()=> location.href = 'login.php', 1200);
  }

  // Contact form
  function bindContact(){
    const form = $('#contact-form');
    if(!form) return;
    form.addEventListener('submit',(e)=>{
      e.preventDefault();
      alert('Thanks for reaching out! We will get back to you soon.');
      form.reset();
    });
  }

  function init(){
    requireAuthOnHome();
    setYear();
    setActiveNav();
    updateAuthLinks();
    updateNavCartCount();
    bindAddToCart();
    renderCartPage();
    bindCartDelegation();
    renderCheckout();
    bindRegister();
    bindLogin();
    bindContact();
    handleLogout();

    // address pill interaction
    const pillAddress = $('#pill-address');
    if(pillAddress){
      pillAddress.addEventListener('click', ()=>{
        const current = $('#address-text').textContent.trim();
        const next = prompt('Enter delivery address:', current || '');
        if(next!==null){ $('#address-text').textContent = next || 'Your Address'; }
      });
    }

    // wishlist toggle
    $$('.wish').forEach(w => w.addEventListener('click', ()=> w.classList.toggle('active')));

    // search pill interaction
    const pillSearch = $('#pill-search');
    if(pillSearch){
      pillSearch.addEventListener('click', ()=>{
        const q = prompt('Search for products (e.g. "biryani", "paneer")', '');
        if(q === null) return; // cancelled
        const query = String(q).trim().toLowerCase();
        if(!query){ alert('Please enter a search term'); return; }

        // clear previous highlights
        $$('.p-card.highlight').forEach(card => card.classList.remove('highlight'));

        // product pages have .p-card elements; search by product title (h3)
        const cards = $$('.p-card');
        if(cards.length === 0){
          alert('No searchable products on this page. Try the Home page.');
          return;
        }

        const matches = cards.filter(card => {
          const titleEl = card.querySelector('h3');
          const title = titleEl ? titleEl.textContent.trim().toLowerCase() : '';
          return title.includes(query);
        });

        if(matches.length === 0){
          alert('No products found for "' + query + '"');
          return;
        }

        // highlight matches and scroll first into view
        matches.forEach(m => m.classList.add('highlight'));
        matches[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    }
  }

  document.addEventListener('DOMContentLoaded', init);
})();



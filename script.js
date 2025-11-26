// script.js
$(function(){
  const deliveryCharges = 100;
  let cart = [];

  // render menu items into grid
  function renderMenu(category='all'){
    const container = $('#food-items-container').empty();
    const items = (category === 'all') ? MENU_DATA : MENU_DATA.filter(i => i.category === category);
    if(items.length === 0){
      container.html('<p class="text-center text-muted">No items found.</p>');
      return;
    }
    items.forEach(it => {
      const col = $(`
        <div class="col-12 col-sm-6 col-lg-4">
          <div class="food-card card h-100">
            <div class="img-wrap">
              <img src="${escapeHtml(it.image)}" alt="${escapeHtml(it.name)}" onerror="this.src='https://picsum.photos/seed/food/900/600'">
            </div>
            <div class="card-body">
              <h6 class="mb-1">${escapeHtml(it.name)}</h6>
              <div class="d-flex justify-content-between align-items-center">
                <div class="text-primary fw-bold">Rs. ${it.price}</div>
                <button class="btn btn-sm btn-outline-danger add-to-cart" data-id="${it.id}">Add</button>
              </div>
            </div>
          </div>
        </div>
      `);
      container.append(col);
    });
  }

  // escape helper
  function escapeHtml(s){ return String(s).replace(/[&<>"'\/]/g, function(ch){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;'}[ch]; }); }

  // init: render all
  renderMenu('all');

  // category clicks
  $(document).on('click', '.category-link', function(e){
    e.preventDefault();
    $('.category-link').removeClass('active');
    $(this).addClass('active');
    const cat = $(this).data('category');
    renderMenu(cat);
    // close bootstrap offcanvas if open (mobile)
    const offcanvasEl = document.getElementById('categorySidebar');
    if (offcanvasEl) {
      const off = bootstrap.Offcanvas.getInstance(offcanvasEl);
      if (off) off.hide();
    }
  });

  // add to cart
  $(document).on('click', '.add-to-cart', function(){
    const id = parseInt($(this).data('id'));
    const item = MENU_DATA.find(x => x.id === id);
    if(!item) return;
    const existing = cart.find(c => c.id === id);
    if(existing) existing.quantity++;
    else cart.push({ ...item, quantity: 1 });
    updateCartUI();
    // small feedback
    const btn = $(this);
    btn.text('Added').prop('disabled',true);
    setTimeout(()=>{ btn.text('Add').prop('disabled',false); },700);
  });

  // update cart UI
  function updateCartUI(){
    const container = $('#cart-items').empty();
    if(cart.length === 0){
      container.html('<p class="text-muted p-3">Your cart is empty.</p>');
    } else {
      cart.forEach(i => {
        const itemTotal = i.price * i.quantity;
        const row = $(`
          <div class="cart-row">
            <img src="${escapeHtml(i.image)}" onerror="this.src='https://picsum.photos/seed/food/60/60'">
            <div class="meta">
              <h6>${escapeHtml(i.name)}</h6>
              <p>Rs ${i.price} × ${i.quantity} = Rs ${itemTotal}</p>
            </div>
            <div class="text-end">
              <div class="qty-controls mb-2">
                <button class="btn btn-sm btn-outline-secondary decrease" data-id="${i.id}">-</button>
                <span class="mx-2">${i.quantity}</span>
                <button class="btn btn-sm btn-outline-secondary increase" data-id="${i.id}">+</button>
              </div>
              <button class="btn btn-sm btn-link text-danger remove" data-id="${i.id}">Remove</button>
            </div>
          </div>
        `);
        container.append(row);
      });
    }
    const subtotal = cart.reduce((s,x)=> s + x.price * x.quantity, 0);
    $('#cart-subtotal').text('Rs. ' + subtotal);
    $('#cart-total').text('Rs. ' + (subtotal + deliveryCharges));
    $('#cart-badge').text(cart.reduce((s,x)=> s + x.quantity, 0));
  }

  // qty handlers
  $('#cart-items').on('click', '.increase', function(){
    const id = parseInt($(this).data('id'));
    const it = cart.find(x=>x.id===id);
    if(it){ it.quantity++; updateCartUI(); }
  });
  $('#cart-items').on('click', '.decrease', function(){
    const id = parseInt($(this).data('id'));
    const it = cart.find(x=>x.id===id);
    if(it && it.quantity>1){ it.quantity--; updateCartUI(); }
  });
  $('#cart-items').on('click', '.remove', function(){
    const id = parseInt($(this).data('id'));
    cart = cart.filter(x=>x.id!==id);
    updateCartUI();
  });

  // open/close cart
  $('#floating-cart-btn').on('click', function(){
    $('#cart-sidebar').toggleClass('open');
  });
  $('#close-cart-btn').on('click', function(){
    $('#cart-sidebar').removeClass('open');
  });

  // checkout
  $('#checkout-btn').on('click', function(){
    if(cart.length === 0){ alert('Cart is empty'); return; }
    let html = '<ul class="list-group mb-2">';
    let subtotal = 0;
    cart.forEach(i => {
      subtotal += i.price * i.quantity;
      html += `<li class="list-group-item d-flex justify-content-between align-items-center">${escapeHtml(i.name)} <span>Rs ${i.price} x ${i.quantity}</span></li>`;
    });
    html += '</ul>';
    html += `<p>Subtotal: <b>Rs ${subtotal}</b></p>`;
    html += `<p>Delivery: <b>Rs ${deliveryCharges}</b></p>`;
    html += `<p class="mb-0">Total: <b>Rs ${subtotal + deliveryCharges}</b></p>`;
    $('#checkout-summary').html(html);
    const modal = new bootstrap.Modal(document.getElementById('checkoutModal'));
    modal.show();
  });

  // place order (simulate)
  $('#place-order-btn').on('click', function(){
    alert('Order placed! Thank you.');
    cart = []; updateCartUI();
    $('#cart-sidebar').removeClass('open');
    const modal = bootstrap.Modal.getInstance(document.getElementById('checkoutModal'));
    if(modal) modal.hide();
  });

  // initial
  updateCartUI();
});

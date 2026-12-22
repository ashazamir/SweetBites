/* SweetBites - shared script (cart, menu filter/search, contact form validation) */
(function () {
  "use strict";
  var KEY = "sweetbites-cart";

  /* ---------- Cart state (saved in localStorage so it follows you between pages) ---------- */
  function load() { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } }
  function save(c) { try { localStorage.setItem(KEY, JSON.stringify(c)); } catch (e) {} }
  var cart = load();
  var money = function (n) { return "RM " + n.toFixed(2); };

  function updateBadge() {
    var n = cart.reduce(function (s, i) { return s + i.qty; }, 0);
    document.querySelectorAll(".cart-count").forEach(function (el) { el.textContent = n; });
  }

  function renderCart() {
    var list = document.getElementById("cart-items");
    if (!list) return;
    list.innerHTML = "";
    var total = 0;
    if (!cart.length) {
      list.innerHTML = '<li class="empty">Your cart is empty. Add something sweet!</li>';
    }
    cart.forEach(function (item, idx) {
      total += item.price * item.qty;
      var li = document.createElement("li");
      li.innerHTML = '<span class="cart-name"></span>' +
        '<span class="qty"><button type="button" aria-label="Decrease quantity" data-act="dec">&minus;</button>' +
        '<span>' + item.qty + '</span>' +
        '<button type="button" aria-label="Increase quantity" data-act="inc">+</button></span>' +
        '<span class="line-total">' + money(item.price * item.qty) + '</span>';
      li.querySelector(".cart-name").textContent = item.name;
      li.querySelectorAll("button").forEach(function (b) {
        b.addEventListener("click", function () {
          cart[idx].qty += b.dataset.act === "inc" ? 1 : -1;
          if (cart[idx].qty <= 0) cart.splice(idx, 1);
          commit();
        });
      });
      list.appendChild(li);
    });
    document.getElementById("cart-total").textContent = money(total);
  }

  function commit() { save(cart); updateBadge(); renderCart(); }

  document.querySelectorAll(".btn-add").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var name = btn.dataset.name, price = parseFloat(btn.dataset.price);
      var found = cart.find(function (i) { return i.name === name; });
      if (found) found.qty++; else cart.push({ name: name, price: price, qty: 1 });
      commit();
      var old = btn.textContent; btn.textContent = "Added \u2713";
      setTimeout(function () { btn.textContent = old; }, 900);
    });
  });

  var clearBtn = document.getElementById("clear-cart");
  if (clearBtn) clearBtn.addEventListener("click", function () { cart = []; setMsg(""); commit(); });

  var checkoutBtn = document.getElementById("checkout");
  function setMsg(t) { var m = document.getElementById("cart-message"); if (m) m.textContent = t; }
  if (checkoutBtn) checkoutBtn.addEventListener("click", function () {
    if (!cart.length) { setMsg("Please add at least one item first."); return; }
    cart = []; commit(); setMsg("Thank you! Your order has been placed (demo only).");
  });

  /* ---------- Menu: category filter + live search ---------- */
  var cards = document.querySelectorAll(".menu-grid .product-card");
  var category = "all", term = "";
  function applyFilter() {
    var shown = 0;
    cards.forEach(function (c) {
      var okCat = category === "all" || c.dataset.category === category;
      var okTerm = c.querySelector("h3").textContent.toLowerCase().indexOf(term) !== -1;
      c.style.display = okCat && okTerm ? "" : "none";
      if (okCat && okTerm) shown++;
    });
    var nr = document.getElementById("no-results");
    if (nr) nr.style.display = shown ? "none" : "block";
  }
  document.querySelectorAll(".filter-btn").forEach(function (b) {
    b.addEventListener("click", function () {
      document.querySelectorAll(".filter-btn").forEach(function (x) { x.classList.remove("active"); });
      b.classList.add("active"); category = b.dataset.filter; applyFilter();
    });
  });
  var search = document.getElementById("menu-search");
  if (search) search.addEventListener("input", function () { term = search.value.trim().toLowerCase(); applyFilter(); });

  /* ---------- Contact form validation ---------- */
  var form = document.getElementById("contactForm");
  if (form) {
    var rules = {
      name: function (v) { return v.length >= 2 ? "" : "Please enter your full name."; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? "" : "Please enter a valid email address."; },
      message: function (v) { return v.length >= 10 ? "" : "Your message should be at least 10 characters."; }
    };
    function check(field) {
      var err = rules[field.name](field.value.trim());
      field.classList.toggle("invalid", !!err);
      field.setAttribute("aria-invalid", err ? "true" : "false");
      document.getElementById(field.name + "-error").textContent = err;
      return !err;
    }
    form.querySelectorAll("input:not([type=hidden]),textarea").forEach(function (f) { f.addEventListener("blur", function () { check(f); }); });
    form.addEventListener("submit", function (e) {
      var ok = true;
      form.querySelectorAll("input:not([type=hidden]),textarea").forEach(function (f) { if (!check(f)) ok = false; });
      var fb = document.getElementById("formFeedback");
      if (!ok) { e.preventDefault(); fb.className = "form-feedback"; fb.textContent = "Please fix the highlighted fields."; }
    });
  }

  updateBadge(); renderCart();
})();

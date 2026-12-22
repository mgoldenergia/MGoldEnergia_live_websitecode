// Handle tab switching
function openTab(evt, tabId) {
    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.tab-content');
  
    tabs.forEach(tab => tab.classList.remove('active'));
    contents.forEach(content => content.classList.remove('active'));
  
    document.getElementById(tabId).classList.add('active');
    evt.currentTarget.classList.add('active');
  }
  
  // Buy Now button alerts
  document.querySelectorAll('.buy-now').forEach(btn => {
    btn.addEventListener('click', () => {
      const parent = btn.closest('.tab-content.active');
      const id = parent.id;
      const name = parent.querySelector('h2')?.textContent || 'Product';
      const qtyInput = parent.querySelector(`input[type="number"]`);
      const quantity = parseInt(qtyInput.value) || 1;
  
      addToCart(id, name, quantity); // Adds correct quantity
  
      // Reset the input after a short delay
      setTimeout(() => {
        qtyInput.value = 1;
        window.location.href = "cart.html";
      }, 100);
    });
  });
  
  
  // Cart: Update icon count
  function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cartItems')) || [];
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const countEl = document.getElementById('cart-count');
    if (countEl) {
      countEl.textContent = count;
    }
  }
  // add to cart
  function addToCart(productId, productName, quantity = 1) {
    const productPrices = {
      urjoo: 40,
      colapower: 60,
      hydro: 30
    };
  
    const price = productPrices[productId] || 0;
  
    let cart = JSON.parse(localStorage.getItem('cartItems')) || [];
    const index = cart.findIndex(item => item.id === productId);
  
    if (index > -1) {
      cart[index].quantity = quantity; // 🔁 Replace instead of add
    } else {
      cart.push({ id: productId, name: productName, price: price, quantity: quantity });
    }
  
    localStorage.setItem('cartItems', JSON.stringify(cart));
    updateCartCount();
  }
  
  
  
  // Attach Add to Cart events after DOM loads
  document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
  
    document.querySelectorAll('.add-to-cart').forEach(button => {
      button.addEventListener('click', () => {
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        addToCart(id, name);
        alert(`${name} added to cart!`);
      });
    });
  });
  
  // FAQ toggle behavior
  const questions = document.querySelectorAll('.faq-question');
  questions.forEach(btn => {
    btn.addEventListener('click', () => {
      const answer = btn.nextElementSibling;
      const isOpen = answer.style.display === 'block';
  
      // Close all answers
      document.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
  
      // Open current one if it was closed
      if (!isOpen) {
        answer.style.display = 'block';
      }
    });
  });
  
  // Handle form submission and validation
  document.getElementById('userQueryForm').addEventListener('submit', function (e) {
    e.preventDefault(); // Prevent page reload
  
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const mobile = document.getElementById('mobile').value.trim();
    const address = document.getElementById('address').value.trim();
    const message = document.getElementById('message').value.trim();
  
    const mobileValid = /^[0-9]{10}$/.test(mobile);
  
    if (name && email && mobileValid && address && message) {
      const formData = new FormData();
      formData.append('name', name);
      formData.append('email', email);
      formData.append('mobile', mobile);
      formData.append('address', address);
      formData.append('message', message);
  
      const scriptURL = 'https://script.google.com/macros/s/AKfycbwK36ULYCX91Tml2SbhTMiRSmWvbUL9RUb5rW5TDxwrQcUO2hr6tWWJ_qBlbGWwH2ky/exec';
  
      fetch(scriptURL, {
        method: 'POST',
        body: formData
      })
        .then(() => {
          alert(`Thanks, ${name}! We’ve received your query and will get back to you soon.`);
          this.reset();
        })
        .catch(error => {
          console.error('Error!', error.message);
          alert("Something went wrong. Please try again later.");
        });
    } else {
      alert("Please fill out all fields correctly.");
    }
  });
  
  // Smooth scroll for Explore Drinks button
  const exploreBtn = document.querySelector('.btn-primary[href="#signature-drinks"]');
  if (exploreBtn) {
    exploreBtn.addEventListener('click', function (e) {
      e.preventDefault();
      document.getElementById('signature-drinks').scrollIntoView({ behavior: 'smooth' });
    });
  }
  
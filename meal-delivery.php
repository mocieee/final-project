<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🍽️ Meal Delivery - Alexandra's Catering</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
      margin: 0;
      padding: 0;
      min-height: 100vh;
    }

    .banner { width: 100%; height: 400px; overflow: hidden; position: relative; }
    .banner img { width: 100%; height: 100%; object-fit: cover; object-position: center; }

    .form-container {
      max-width: 600px;
      margin: -80px auto 60px;
      padding: 40px;
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.15);
      position: relative;
      z-index: 2;
    }

    h1 { text-align: center; color: #d32f2f; margin-bottom: 10px; font-size: 2.2em; }
    .subtitle { text-align: center; color: #666; margin-bottom: 30px; font-size: 1.1em; }
    label { font-weight: 600; color: #333; display: block; margin-bottom: 8px; }

    input, textarea, select {
      width: 100%;
      padding: 15px;
      margin-bottom: 20px;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      font-size: 16px;
      transition: all 0.3s;
      font-family: inherit;
    }

    input:focus, textarea:focus, select:focus {
      outline: none;
      border-color: #e65c00;
      box-shadow: 0 0 0 3px rgba(230, 92, 0, 0.1);
    }

    textarea { resize: vertical; min-height: 100px; }
    .required { color: #d32f2f; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px; }

    button {
      background: linear-gradient(135deg, #e65c00, #ff8c00);
      color: white;
      border: none;
      padding: 18px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s;
      width: 100%;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-top: 20px;
    }

    button:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(230, 92, 0, 0.4); }
    button:active { transform: translateY(-1px); }

    .success { background: linear-gradient(135deg, #d4edda, #c3e6cb); color: #155724; padding: 20px; border-radius: 12px; margin-bottom: 25px; border: 2px solid #c3e6cb; text-align: center; animation: slideIn 0.5s ease; }
    .error { background: linear-gradient(135deg, #f8d7da, #f5c6cb); color: #721c24; padding: 20px; border-radius: 12px; margin-bottom: 25px; border: 2px solid #f5c6cb; text-align: center; animation: slideIn 0.5s ease; }
    
    @keyframes slideIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    
    .stats { text-align: center; margin-top: 30px; color: #666; font-size: 0.9em; }

    /* Dynamic Menu Styles */
    .menu-selection-box { background: #fdfdfd; border: 2px solid #e0e0e0; border-radius: 15px; padding: 20px; margin-bottom: 25px; display: none; }
    .menu-selection-box h3 { color: #d32f2f; margin-top: 0; border-bottom: 2px dashed #ddd; padding-bottom: 10px; }
    .dynamic-field { display: none; margin-bottom: 15px; }
    .price-display { background: #fff3e0; padding: 20px; border-radius: 15px; margin-bottom: 25px; text-align: center; border: 2px dashed #ffb74d; }
    .price-display span { font-size: 2em; font-weight: bold; color: #d32f2f; display: block; margin-top: 5px; }
  </style>
</head>
<body>
  <div class="banner">
    <img src="pictures/6.jpg" alt="Catering Banner">
  </div>

  <div class="form-container">
    <h1>🚚 Meal Delivery</h1>
    <p class="subtitle">Custom packed meals delivered to your door</p>
    
    <?php
    session_start();
    require_once 'config.php';
    
    // Auto-create base table
    $pdo->exec("CREATE TABLE IF NOT EXISTS meal_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        phone VARCHAR(50) NOT NULL,
        address TEXT NOT NULL,
        delivery_date DATE NOT NULL,
        delivery_time TIME NOT NULL,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Auto-update table with the new columns safely
    try { $pdo->exec("ALTER TABLE meal_requests ADD COLUMN guest_count INT NOT NULL DEFAULT 0"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE meal_requests ADD COLUMN package_tier VARCHAR(50)"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE meal_requests ADD COLUMN total_cost DECIMAL(10,2)"); } catch (Exception $e) {}
    try { $pdo->exec("ALTER TABLE meal_requests ADD COLUMN menu_preferences TEXT"); } catch (Exception $e) {}
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $name = trim($_POST['name']);
            $phone = trim($_POST['phone']);
            $address = trim($_POST['address']);
            $date = $_POST['date'];
            $time = $_POST['time'];
            $notes = trim($_POST['notes']);
            
            // New dynamic fields
            $guest_count = (int)$_POST['guest_count'];
            $package_tier = trim($_POST['package_tier']);
            $total_cost = (float)$_POST['calculated_total'];
            
            // Format the dynamically selected menu into a single string
            $selected_menu = [];
            $selected_menu[] = "Package: ₱" . $package_tier . "/head (+₱10 Packaging)";
            if (!empty($_POST['sel_pork'])) $selected_menu[] = "Pork: " . $_POST['sel_pork'];
            if (!empty($_POST['sel_chicken'])) $selected_menu[] = "Chicken: " . $_POST['sel_chicken'];
            if (!empty($_POST['sel_beef'])) $selected_menu[] = "Beef: " . $_POST['sel_beef'];
            if (!empty($_POST['sel_veggies'])) $selected_menu[] = "Veggies: " . $_POST['sel_veggies'];
            if (!empty($_POST['sel_salad'])) $selected_menu[] = "Salad: " . $_POST['sel_salad'];
            if (!empty($_POST['sel_drink'])) $selected_menu[] = "Drinks: " . $_POST['sel_drink'];
            
            $final_menu_string = implode(" | ", $selected_menu);
            
            // Validation
            if (empty($name) || empty($phone) || empty($address) || empty($date) || empty($time) || $guest_count < 1) {
                throw new Exception('Please fill in all required fields marked with *');
            }
            
            // Insert into database
            $stmt = $pdo->prepare("INSERT INTO meal_requests (name, phone, address, delivery_date, delivery_time, notes, guest_count, package_tier, total_cost, menu_preferences) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $phone, $address, $date, $time, $notes, $guest_count, $package_tier, $total_cost, $final_menu_string]);
            
            $totalCount = $pdo->query("SELECT COUNT(*) FROM meal_requests")->fetchColumn();
            
            echo '<div class="success">';
            echo '✅ <strong>Thank you, ' . htmlspecialchars($name) . '!</strong><br>';
            echo 'Your delivery for <strong>' . $guest_count . ' packed meals</strong> is confirmed!<br>';
            echo 'Delivery Date: <strong>' . date('F j, Y', strtotime($date)) . ' at ' . date('g:i A', strtotime($time)) . '</strong><br><br>';
            echo 'Estimated Total: <strong>₱' . number_format($total_cost, 2) . '</strong><br>';
            echo '📦 Order #' . $pdo->lastInsertId() . ' | Total Orders: ' . $totalCount;
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="error">❌ ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    } else {
        $totalCount = $pdo->query("SELECT COUNT(*) FROM meal_requests")->fetchColumn();
        echo '<div class="stats">📊 ' . $totalCount . ' delivery orders placed</div>';
    }
    ?>

    <form method="POST" action="">
      <div class="form-row">
        <div>
          <label for="name">👤 Full Name <span class="required">*</span></label>
          <input type="text" id="name" name="name" required placeholder="John Doe">
        </div>
        <div>
          <label for="phone">📱 Phone <span class="required">*</span></label>
          <input type="tel" id="phone" name="phone" required placeholder="09XX XXX XXXX">
        </div>
      </div>

      <label for="address">📍 Delivery Address <span class="required">*</span></label>
      <textarea id="address" name="address" required placeholder="House No, Street, Barangay, City..." style="min-height: 60px;"></textarea>

      <div class="form-row">
        <div>
          <label for="date">📅 Delivery Date <span class="required">*</span></label>
          <input type="date" id="date" name="date" required min="<?php echo date('Y-m-d'); ?>">
        </div>
        <div>
          <label for="time">🕒 Delivery Time <span class="required">*</span></label>
          <input type="time" id="time" name="time" required>
        </div>
      </div>

      <div class="form-row">
        <div>
          <label for="guest_count">🍱 Meal Packs <span class="required">*</span></label>
          <input type="number" id="guest_count" name="guest_count" required min="10" placeholder="Number of packs">
        </div>
        <div>
          <label for="package_tier">🍽️ Package Rate <span class="required">*</span></label>
          <select id="package_tier" name="package_tier" required>
            <option value="">Select Package...</option>
            <option value="175">₱175/head (Pork, Veg, Water)</option>
            <option value="215">₱215/head (Pork, Chicken, Veg, Drinks)</option>
            <option value="250">₱250/head (Pork, Beef, Chicken, Veg, Drinks)</option>
            <option value="300">₱300/head (Pork, Beef, Chicken, Veg, Salad, Drinks)</option>
          </select>
        </div>
      </div>

      <div class="price-display">
          Estimated Delivery Total:<br>
          <small style="color: #666; font-weight: normal;">(Includes base package + ₱10/head packaging fee)</small>
          <span id="display_total">₱0.00</span>
          <input type="hidden" id="calculated_total" name="calculated_total" value="0">
      </div>

      <div id="dynamic_menu_box" class="menu-selection-box">
          <h3>Customize Your Packed Meals</h3>
          
          <div id="div_pork" class="dynamic-field">
              <label>🐷 Choose Pork Dish:</label>
              <select name="sel_pork">
                  <option value="">-- Select Pork --</option>
                  <option value="Igado">Igado</option><option value="Menudo">Menudo</option>
                  <option value="Afritada">Afritada</option><option value="Embutido">Embutido</option>
                  <option value="Mechado">Mechado</option><option value="Pork Steak">Pork Steak</option>
                  <option value="Teriyaki">Teriyaki</option><option value="Grilled Belly">Grilled Belly</option>
                  <option value="Nilaga">Nilaga</option><option value="Salt and Pepper Pork Ribs">Salt and Pepper Pork Ribs</option>
                  <option value="Hamonado">Hamonado</option><option value="Sweet and Sour">Sweet and Sour</option>
                  <option value="Lengua Estofado">Lengua Estofado</option>
              </select>
          </div>

          <div id="div_chicken" class="dynamic-field">
              <label>🐔 Choose Chicken Dish:</label>
              <select name="sel_chicken">
                  <option value="">-- Select Chicken --</option>
                  <option value="Buttered Chicken">Buttered Chicken</option><option value="Honey Glazed">Honey Glazed Chicken</option>
                  <option value="Lemon Chicken">Lemon Chicken</option><option value="Korean Chicken">Korean Chicken</option>
                  <option value="Fried">Fried</option><option value="Curry">Curry</option>
                  <option value="Cordon Bleu">Cordon Bleu</option><option value="Barbecue">Barbecue</option>
                  <option value="Teriyaki">Teriyaki</option><option value="Native Tinola">Native Tinola</option>
                  <option value="Ginataan">Ginataan</option>
              </select>
          </div>

          <div id="div_beef" class="dynamic-field">
              <label>🥩 Choose Beef Dish:</label>
              <select name="sel_beef">
                  <option value="">-- Select Beef --</option>
                  <option value="With Brocolli">With Brocolli</option><option value="With Ampalaya">With Ampalaya</option>
                  <option value="Caldereta">Caldereta</option><option value="Beef Steak">Beef Steak</option>
                  <option value="Kare-kare">Kare-kare</option><option value="Imbaliktad">Imbaliktad</option>
                  <option value="Singkutsar">Singkutsar</option><option value="Lengua Estofado">Lengua Estofado</option>
                  <option value="Lechon sa Kawali">Lechon sa Kawali</option>
              </select>
          </div>

          <div id="div_veggies" class="dynamic-field">
              <label>🥬 Choose Vegetables:</label>
              <select name="sel_veggies">
                  <option value="">-- Select Veggies --</option>
                  <option value="Banana Blossom with Gata">Banana Blossom with Gata</option><option value="Pinakbet">Pinakbet</option>
                  <option value="Chopsuey">Chopsuey</option><option value="Poqui-poqui">Poqui-poqui</option>
                  <option value="Talong with Oyster Sauce">Talong with Oyster Sauce</option><option value="Spring Beans with Oyster Sauce">Spring Beans with Oyster Sauce</option>
                  <option value="Laing">Laing (Spicy/Non Spicy)</option>
              </select>
          </div>

          <div id="div_salad" class="dynamic-field">
              <label>🥗 Choose Salad:</label>
              <select name="sel_salad">
                  <option value="">-- Select Salad --</option>
                  <option value="Garden Salad">Garden Salad</option><option value="Mixed Leafy Ensalada">Mixed Leafy Ensalada</option>
                  <option value="Ceasars Salad">Ceasars Salad</option>
              </select>
          </div>

          <div id="div_drink" class="dynamic-field">
              <label>🥤 Choose Drink:</label>
              <select name="sel_drink" required>
                  <option value="">-- Select Drink --</option>
              </select>
          </div>
      </div>

      <label for="notes">📝 Special Notes</label>
      <textarea id="notes" name="notes" placeholder="Dietary restrictions or special instructions..." style="min-height: 80px;"></textarea>

      <button type="submit">🚀 Confirm My Delivery</button>
    </form>
  </div>

  <script>
    // Set min date to today
    document.getElementById('date').min = new Date().toISOString().split('T')[0];
    
    // Variables for calculation & display
    const guestInput = document.getElementById('guest_count');
    const packageInput = document.getElementById('package_tier');
    const displayTotal = document.getElementById('display_total');
    const calcTotal = document.getElementById('calculated_total');

    // Variables for Dynamic Menu
    const menuBox = document.getElementById('dynamic_menu_box');
    const d_pork = document.getElementById('div_pork');
    const d_chicken = document.getElementById('div_chicken');
    const d_beef = document.getElementById('div_beef');
    const d_veg = document.getElementById('div_veggies');
    const d_salad = document.getElementById('div_salad');
    const d_drink = document.getElementById('div_drink');

    function updateForm() {
        // 1. Calculate Price (+ 10 Pesos for Packaging)
        const guests = parseFloat(guestInput.value) || 0;
        const basePrice = parseFloat(packageInput.value) || 0;
        let total = 0;
        
        if (basePrice > 0) {
            total = guests * (basePrice + 10); // Automatically adds 10 per head
        }
        
        displayTotal.innerText = "₱" + total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        calcTotal.value = total;

        // 2. Show/Hide Menu Options
        const tier = packageInput.value;
        const drinkSelect = document.querySelector('select[name="sel_drink"]');
        
        // Hide all first
        d_pork.style.display = 'none'; d_chicken.style.display = 'none'; d_beef.style.display = 'none';
        d_veg.style.display = 'none'; d_salad.style.display = 'none'; d_drink.style.display = 'none';

        if (tier === "") {
            menuBox.style.display = 'none';
        } else {
            menuBox.style.display = 'block';
            d_pork.style.display = 'block';  // All tiers get Pork
            d_veg.style.display = 'block';   // All tiers get Veggies
            d_drink.style.display = 'block'; // All tiers get the Drink box

            // --- DRINK LOGIC ---
            if (tier === "175") {
                // Lock to Bottled Water ONLY
                drinkSelect.innerHTML = '<option value="Bottled Water">Bottled Water (Included)</option>';
            } else {
                // 215, 250, and 300 unlock all custom drinks
                drinkSelect.innerHTML = `
                  <option value="">-- Select Drink --</option>
                  <option value="Bottled Water">Bottled Water</option>
                  <option value="Coca-Cola Products">Coca-Cola Products</option>
                  <option value="Cucumber Lemonade">Cucumber Lemonade</option>
                  <option value="Iced Tea">Iced Tea</option>
                  <option value="Blue Lemonade">Blue Lemonade</option>
                  <option value="Red Tea">Red Tea</option>
                `;
            }

            // --- FOOD LOGIC ---
            if (tier === "175") {
                // Just Pork, Veggies, Water
            } else if (tier === "215") {
                d_chicken.style.display = 'block';
            } else if (tier === "250") {
                d_chicken.style.display = 'block';
                d_beef.style.display = 'block';
            } else if (tier === "300") {
                d_chicken.style.display = 'block';
                d_beef.style.display = 'block';
                d_salad.style.display = 'block';
            }
        }
    }

    // Trigger update when values change
    guestInput.addEventListener('input', updateForm);
    packageInput.addEventListener('change', updateForm);
  </script>
</body>
</html>
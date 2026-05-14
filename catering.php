<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🎉 Catering Services - Alexandra's Catering</title>
  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); margin: 0; padding: 0; min-height: 100vh; }
    .banner { width: 100%; height: 450px; overflow: hidden; position: relative; }
    .banner img { width: 100%; height: 100%; object-fit: cover; object-position: center; }
    .banner-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4); display: flex; align-items: center; justify-content: center; }
    .banner-text { color: white; text-align: center; max-width: 800px; padding: 0 20px; }
    .banner-text h1 { font-size: 3.5em; margin: 0 0 20px 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
    .form-container { max-width: 600px; margin: -100px auto 60px; padding: 50px; background: white; border-radius: 25px; box-shadow: 0 25px 50px rgba(0,0,0,0.2); position: relative; z-index: 2; }
    h1 { text-align: center; color: #2e7d32; margin-bottom: 10px; font-size: 2.5em; }
    .subtitle { text-align: center; color: #666; margin-bottom: 35px; font-size: 1.2em; font-weight: 300; }
    label { font-weight: 600; color: #333; display: block; margin-bottom: 10px; }
    input, textarea, select { width: 100%; padding: 16px; margin-bottom: 25px; border: 2px solid #e0e0e0; border-radius: 15px; font-size: 16px; transition: all 0.3s; font-family: inherit; }
    input:focus, textarea:focus, select:focus { outline: none; border-color: #4caf50; box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1); }
    textarea { resize: vertical; min-height: 120px; }
    .required { color: #d32f2f; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
    button { background: linear-gradient(135deg, #4caf50, #66bb6a); color: white; border: none; padding: 20px; border-radius: 50px; font-weight: 700; font-size: 1.2rem; cursor: pointer; transition: all 0.3s; width: 100%; text-transform: uppercase; letter-spacing: 1.5px; }
    button:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(76, 175, 80, 0.4); }
    .success { background: linear-gradient(135deg, #d4edda, #c8e6c9); color: #2e7d32; padding: 25px; border-radius: 15px; margin-bottom: 30px; border: 3px solid #a5d6a7; text-align: center; animation: slideIn 0.6s ease; }
    .error { background: linear-gradient(135deg, #f8d7da, #ffcdd2); color: #c62828; padding: 25px; border-radius: 15px; margin-bottom: 30px; border: 3px solid #ef9a9a; text-align: center; animation: slideIn 0.6s ease; }
    @keyframes slideIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .stats { text-align: center; margin-top: 35px; color: #666; font-size: 1em; font-weight: 500; }

    /* Styles for Dynamic Menu */
    .menu-selection-box { background: #fdfdfd; border: 2px solid #e0e0e0; border-radius: 15px; padding: 20px; margin-bottom: 25px; display: none; }
    .menu-selection-box h3 { color: #e65c00; margin-top: 0; border-bottom: 2px dashed #ddd; padding-bottom: 10px; }
    .dynamic-field { display: none; margin-bottom: 15px; }
    .price-display { background: #e8f5e9; padding: 20px; border-radius: 15px; margin-bottom: 25px; text-align: center; border: 2px dashed #4caf50; }
    .price-display span { font-size: 2em; font-weight: bold; color: #2e7d32; display: block; margin-top: 5px; }
  </style>
</head>
<body>
  <div class="banner">
    <img src="pictures/7.jpg" alt="Catering Events">
    <div class="banner-overlay">
      <div class="banner-text">
        <h1>Premium Catering</h1>
        <p>Weddings • Corporate • Parties • Special Events</p>
      </div>
    </div>
  </div>

  <div class="form-container">
    <h1>🎊 Catering Request</h1>
    <p class="subtitle">Let us make your event unforgettable</p>
    
    <?php
    // Auto-create catering_requests table (Updated to hold package and total cost)
    $pdo->exec("CREATE TABLE IF NOT EXISTS catering_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        email VARCHAR(100) NOT NULL,
        event_type VARCHAR(100) NOT NULL,
        event_date DATE NOT NULL,
        guest_count INT NOT NULL,
        venue TEXT,
        package_tier VARCHAR(50),
        total_cost DECIMAL(10,2),
        menu_preferences TEXT,
        special_notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $name = trim($_POST['name']);
            $phone = trim($_POST['phone']);
            $email = trim($_POST['email']);
            $event_type = trim($_POST['event_type']);
            $event_date = $_POST['event_date'];
            $guest_count = (int)$_POST['guest_count'];
            $venue = trim($_POST['venue']);
            $package_tier = trim($_POST['package_tier']);
            $total_cost = (float)$_POST['calculated_total'];
            $special_notes = trim($_POST['special_notes']);
            
            // Format the dynamically selected menu into a single string for the database
            $selected_menu = [];
            $selected_menu[] = "Package: ₱" . $package_tier . "/head";
            if (!empty($_POST['sel_pork'])) $selected_menu[] = "Pork: " . $_POST['sel_pork'];
            if (!empty($_POST['sel_chicken'])) $selected_menu[] = "Chicken: " . $_POST['sel_chicken'];
            if (!empty($_POST['sel_beef'])) $selected_menu[] = "Beef: " . $_POST['sel_beef'];
            if (!empty($_POST['sel_veggies'])) $selected_menu[] = "Veggies: " . $_POST['sel_veggies'];
            if (!empty($_POST['sel_salad'])) $selected_menu[] = "Salad: " . $_POST['sel_salad'];
            if (!empty($_POST['sel_drink'])) $selected_menu[] = "Drinks: " . $_POST['sel_drink'];
            
            // Add any manual typed preferences
            $manual_pref = trim($_POST['menu_preferences']);
            if(!empty($manual_pref)) {
                $selected_menu[] = "Additional Notes: " . $manual_pref;
            }
            
            $final_menu_string = implode(" | ", $selected_menu);
            
            // Validation
            if (empty($name) || empty($phone) || empty($email) || empty($event_date) || $guest_count < 1) {
                throw new Exception('Please fill in all required fields marked with *');
            }
            
            // Insert into database
            $stmt = $pdo->prepare("INSERT INTO catering_requests (name, phone, email, event_type, event_date, guest_count, venue, package_tier, total_cost, menu_preferences, special_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $phone, $email, $event_type, $event_date, $guest_count, $venue, $package_tier, $total_cost, $final_menu_string, $special_notes]);
            
            $totalCount = $pdo->query("SELECT COUNT(*) FROM catering_requests")->fetchColumn();
            
            echo '<div class="success">';
            echo '✅ <strong>Thank you, ' . htmlspecialchars($name) . '!</strong><br>';
            echo 'Your catering request for <strong>' . htmlspecialchars($event_type) . '</strong><br>';
            echo 'on <strong>' . date('F j, Y', strtotime($event_date)) . '</strong> is confirmed!<br><br>';
            echo 'Estimated Total: <strong>₱' . number_format($total_cost, 2) . '</strong><br>';
            echo '📋 Request #' . $pdo->lastInsertId() . ' | Total Requests: ' . $totalCount;
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="error">❌ ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    } else {
        $totalCount = $pdo->query("SELECT COUNT(*) FROM catering_requests")->fetchColumn();
        echo '<div class="stats">📊 ' . $totalCount . ' catering events booked</div>';
    }
    ?>

    <form method="POST" action="">
      <div class="form-row">
        <div>
          <label for="name">👤 Full Name <span class="required">*</span></label>
          <input type="text" id="name" name="name" required placeholder="Event Organizer">
        </div>
        <div>
          <label for="phone">📱 Phone <span class="required">*</span></label>
          <input type="tel" id="phone" name="phone" required placeholder="09XX XXX XXXX">
        </div>
      </div>

      <label for="email">✉️ Email <span class="required">*</span></label>
      <input type="email" id="email" name="email" required placeholder="events@email.com">

      <div class="form-row">
        <div>
          <label for="event_type">🎉 Event Type <span class="required">*</span></label>
          <select id="event_type" name="event_type" required>
            <option value="">Select event...</option>
            <option value="Wedding">💒 Wedding</option>
            <option value="Corporate">💼 Corporate Event</option>
            <option value="Birthday">🎂 Birthday Party</option>
            <option value="Other">🎈 Other</option>
          </select>
        </div>
        <div>
          <label for="event_date">📅 Event Date <span class="required">*</span></label>
          <input type="date" id="event_date" name="event_date" required>
        </div>
      </div>

      <label for="venue">🏛️ Venue Address</label>
      <input type="text" id="venue" name="venue" placeholder="Event Location">

      <div class="form-row">
        <div>
          <label for="guest_count">👥 Guest Count <span class="required">*</span></label>
          <input type="number" id="guest_count" name="guest_count" required min="30" placeholder="e.g. 50">
        </div>
        <div>
          <label for="package_tier">🍽️ Package Rate <span class="required">*</span></label>
          <select id="package_tier" name="package_tier" required>
            <option value="">Select Package...</option>
            <option value="175">₱175/head (Pork, Veg, Water)</option>
            <option value="215">₱215/head (Pork, Chicken, Veg, Custom Drinks)</option>
            <option value="250">₱250/head (Pork, Beef, Chicken, Veg, Custom Drinks)</option>
            <option value="300">₱300/head (Pork, Beef, Chicken, Veg, Salad, Custom Drinks)</option>
          </select>
        </div>
      </div>

      <div class="price-display">
          Estimated Total Cost:
          <span id="display_total">₱0.00</span>
          <input type="hidden" id="calculated_total" name="calculated_total" value="0">
      </div>

      <div id="dynamic_menu_box" class="menu-selection-box">
          <h3>Customize Your Menu</h3>
          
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
                  <option value="Bottled Water">Bottled Water</option>
                  <option value="Coca-Cola Products">Coca-Cola Products</option>
                  <option value="Cucumber Lemonade">Cucumber Lemonade</option>
                  <option value="Iced Tea">Iced Tea</option>
                  <option value="Blue Lemonade">Blue Lemonade</option>
                  <option value="Red Tea">Red Tea</option>
              </select>
          </div>
      </div>

      <label for="menu_preferences">📝 Additional Menu Requests</label>
      <textarea id="menu_preferences" name="menu_preferences" style="min-height: 80px;" placeholder="Any dietary restrictions or manual requests?"></textarea>

      <button type="submit">📞 Submit Catering Request</button>
    </form>
  </div>

  <script>
    // Set min date to tomorrow
    document.getElementById('event_date').min = new Date(new Date().getTime() + 24*60*60*1000).toISOString().split('T')[0];
    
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
        // 1. Calculate Price
        const guests = parseFloat(guestInput.value) || 0;
        const price = parseFloat(packageInput.value) || 0;
        const total = guests * price;
        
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
<?php
session_start();
include("connect.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Restaurant | Home</title>
  <link rel="stylesheet" href="assets/css/styles.css" />
</head>
<body data-page="home" style="background-color: #c9d6ff;
              background:linear-gradient(to right,#e2e2e2,#c9d6ff);">
  

  <main class="container market">
    <aside class="sidebar">
      <div class="logo">
        <img class="logo-img" src="images/foodielogo.png" alt="Foodie Hunter logo" />
        <div class="logo-text">Harvest Soul</div>
      </div>
      <nav class="side-nav">
  <a href="indexx.php" class="side-link active">Home</a>
        <a href="services.html" class="side-link">Services</a>
        <a href="orders.html" class="side-link">Your Orders</a>
        <a href="cart.html" class="side-link">Cart</a>
        <a href="about.html" class="side-link">About</a>
        <a href="contact.html" class="side-link">Help</a>

      </nav>
    </aside>

    <section class="content">
      <div class="topbar">
        <button class="pill" id="pill-address">📍 <span id="address-text">Your Address</span></button>
        <div class="pill-row">
          <button class="pill" id="pill-search">🔎 Search</button>
          <a class="pill" href="cart.html" id="pill-cart">🛒 <span id="pill-cart-count">0 Items</span></a>
          <a class="pill" href="account.php" id="pill-account">👤 Account</a>
          <a class="btn primary" href="logout.php">Logout</a>
        </div>
      </div>

      <h2 class="section-head" id="paneer">Paneer Mania</h2>
      <div class="cards grid product-grid">
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images/paneer/Matar-Paneer.jpg" alt="Matar Paneer" /></div>
          <div class="p-body">
            <h3>Matar Paneer</h3>
            <p>Price : 150</p>
            <button class="btn primary add-to-cart" data-id="paneer-matar" data-name="Matar Paneer" data-price="150">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images/paneer/palak-paneer.jpg" alt="Palak Paneer" /></div>
          <div class="p-body">
            <h3>Palak Paneer</h3>
            <p>Price : 100</p>
            <button class="btn primary add-to-cart" data-id="paneer-palak" data-name="Palak Paneer" data-price="100">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images/paneer/paneer-butter-masala.jpg" alt="Paneer Butter Masala" /></div>
          <div class="p-body">
            <h3>Paneer Butter Masala</h3>
            <p>Price : 150</p>
            <button class="btn primary add-to-cart" data-id="paneer-masala" data-name="Paneer Butter Masala" data-price="150">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images\paneer\Paneer-Do-Pyaza.jpg" alt="Paneer Do Pyaza" /></div>
          <div class="p-body">
            <h3>Paneer Do Pyaza</h3>
            <p>Price : 180</p>
            <button class="btn primary add-to-cart" data-id="paneer-masala" data-name="Paneer Do Pyaza" data-price="180">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images\paneer\Paneer-Hyderabadi.jpg" alt="Paneer Hyderabadi" /></div>
          <div class="p-body">
            <h3>Paneer Hyderabadi</h3>
            <p>Price : 180</p>
            <button class="btn primary add-to-cart" data-id="paneer-masala" data-name="Paneer Hyderabadi" data-price="180">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images\paneer\paneer-lababdar.jpg" alt="Paneer lababdar" /></div>
          <div class="p-body">
            <h3>Paneer lababdar</h3>
            <p>Price : 190</p>
            <button class="btn primary add-to-cart" data-id="paneer-masala" data-name="Paneer lababdar" data-price="190">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img src="images\paneer\shahi-paneer.jpg" alt="Shahi Paneer" /></div>
          <div class="p-body">
            <h3>Shahi Paneer</h3>
            <p>Price : 200</p>
            <button class="btn primary add-to-cart" data-id="paneer-masala" data-name="Shahi Paneer" data-price="200">Add to cart</button>
          </div>
        </article>

      </div>
      
      <h2 class="section-head" id="biryani">Biryani</h2>
      <div class="cards grid product-grid">
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images/biryani/Ambur-Chicken-Biryani.jpg" alt="Ambur Biryani" /></div>
          <div class="p-body">
            <h3>Ambur Biryani</h3>
            <p>Price : 130</p>
            <button class="btn primary add-to-cart" data-id="biryani-ambur" data-name="Ambur Biryani" data-price="130">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images/biryani/Chicken-Biryani-hyd.jpg" alt="Hyderabadi Biryani" /></div>
          <div class="p-body">
            <h3>Hyderabadi Biryani</h3>
            <p>Price : 150</p>
            <button class="btn primary add-to-cart" data-id="biryani-hyd" data-name="Hyderabadi Biryani" data-price="150">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images/biryani/mughlai-biryani.jpg" alt="Mughlai Biryani" /></div>
          <div class="p-body">
            <h3>Mughlai Biryani</h3>
            <p>Price : 150</p>
            <button class="btn primary add-to-cart" data-id="biryani-mugh" data-name="Mughlai Biryani" data-price="150">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images\biryani\egg-biryani.jpeg" alt="Egg Biryani" /></div>
          <div class="p-body">
            <h3>Egg Biryani</h3>
            <p>Price : 120</p>
            <button class="btn primary add-to-cart" data-id="biryani-mugh" data-name="Egg Biryani" data-price="120">Add to cart</button>
          </div>
        </article>
        <article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images\biryani\goan-fish-biryani.jpg" alt="Goan fish Biryani" /></div>
          <div class="p-body">
            <h3>Goan fish Biryani</h3>
            <p>Price : 200</p>
            <button class="btn primary add-to-cart" data-id="biryani-mugh" data-name="Goan fish  Biryani" data-price="200">Add to cart</button>
          </div>
        </article><article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images\biryani\hyd-Mutton-Biryani.jpg" alt="Mutton Biryani" /></div>
          <div class="p-body">
            <h3>Mutton Biryani</h3>
            <p>Price : 320</p>
            <button class="btn primary add-to-cart" data-id="biryani-mugh" data-name="Mutton Biryani" data-price="320">Add to cart</button>
          </div>
        </article><article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images\biryani\kamrupi-biryani.jpg" alt="Kampuri Biryani" /></div>
          <div class="p-body">
            <h3>Kampuri Biryani</h3>
            <p>Price : 140</p>
            <button class="btn primary add-to-cart" data-id="biryani-mugh" data-name="Kampuri Biryani" data-price="140">Add to cart</button>
          </div>
        </article><article class="p-card">
          <div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div>
          <div class="p-img"><img loading="lazy" src="images\biryani\kashmiri.pulao.jpg" alt="kashmiri Biryani" /></div>
          <div class="p-body">
            <h3>kashmiri Biryani</h3>
            <p>Price : 150</p>
            <button class="btn primary add-to-cart" data-id="biryani-mugh" data-name="kashmiri Biryani" data-price="150">Add to cart</button>
          </div>
        </article>
      </div>

      <h2 class="section-head" id="chicken">Chicken Delicious</h2>
      <div class="cards grid product-grid">
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chicken/Chicken_roast.jpg" alt="Chicken Roast"/></div><div class="p-body"><h3>Chicken Roast</h3><p>Price : 110</p><button class="btn primary add-to-cart" data-id="chicken-roast" data-name="Chicken Roast" data-price="110">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chicken/Chicken-Curry.jpg" alt="Chicken Curry"/></div><div class="p-body"><h3>Chicken Curry</h3><p>Price : 100</p><button class="btn primary add-to-cart" data-id="chicken-curry" data-name="Chicken Curry" data-price="100">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chicken/Chicken-do-Pyaza.jpg" alt="Chicken Do Pyaza"/></div><div class="p-body"><h3>Chicken Do Pyaza</h3><p>Price : 140</p><button class="btn primary add-to-cart" data-id="chicken-dopyaza" data-name="Chicken Do Pyaza" data-price="140">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.2</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chicken/Handi-chicken.jpg" alt="Handi Chicken"/></div><div class="p-body"><h3>Handi Chicken</h3><p>Price : 170</p><button class="btn primary add-to-cart" data-id="chicken-handi" data-name="Handi Chicken" data-price="170">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.1</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chicken/Murgh-Musallam.jpg" alt="Murgh Musallam"/></div><div class="p-body"><h3>Murgh Musallam</h3><p>Price : 200</p><button class="btn primary add-to-cart" data-id="chicken-musallam" data-name="Murgh Musallam" data-price="200">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.0</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chicken/Chicken-Masala.jpeg" alt="Chicken Masala"/></div><div class="p-body"><h3>Chicken Masala</h3><p>Price : 120</p><button class="btn primary add-to-cart" data-id="chicken-masala" data-name="Chicken Masala" data-price="120">Add to cart</button></div></article>
      </div>

      <h2 class="section-head" id="chinese">Chinese Corner</h2>
      <div class="cards grid product-grid">
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/cabbage-momos-.jpg" alt="Momos"/></div><div class="p-body"><h3>Momos</h3><p>Price : 80</p><button class="btn primary add-to-cart" data-id="momos" data-name="Momos" data-price="80">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/ChickenManchurian.jpg" alt="Chicken Manchurian"/></div><div class="p-body"><h3>Chicken Manchurian</h3><p>Price : 95</p><button class="btn primary add-to-cart" data-id="manchurian" data-name="Chicken Manchurian" data-price="95">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/chowmin.jpg" alt="Chowmein"/></div><div class="p-body"><h3>Chowmein</h3><p>Price : 65</p><button class="btn primary add-to-cart" data-id="chowmein" data-name="Chowmein" data-price="65">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.1</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/Chili-Chicken.jpg" alt="Chili Chicken"/></div><div class="p-body"><h3>Chili Chicken</h3><p>Price : 130</p><button class="btn primary add-to-cart" data-id="chili-chicken" data-name="Chili Chicken" data-price="130">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.2</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/spring-rolls.jpg" alt="Spring Roll"/></div><div class="p-body"><h3>Spring Roll</h3><p>Price : 120</p><button class="btn primary add-to-cart" data-id="spring-roll" data-name="Spring Roll" data-price="120">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.0</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/szechuan-chicken.jpg" alt="Szechuan Chicken"/></div><div class="p-body"><h3>Szechuan Chicken</h3><p>Price : 150</p><button class="btn primary add-to-cart" data-id="szechuan" data-name="Szechuan Chicken" data-price="150">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.0</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/veg-fried-rice.jpg" alt="Fried Rice"/></div><div class="p-body"><h3>Fried Rice</h3><p>Price : 80</p><button class="btn primary add-to-cart" data-id="fried-rice" data-name="Fried Rice" data-price="80">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 3.9</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/chinese/mmos.jpg" alt="Momos"/></div><div class="p-body"><h3>Momos (alt)</h3><p>Price : 80</p><button class="btn primary add-to-cart" data-id="momos-alt" data-name="Momos (alt)" data-price="80">Add to cart</button></div></article>
      </div>

      <h2 class="section-head" id="vegetable">Pure Veg Dishes</h2>
      <div class="cards grid product-grid">
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/navratan-korma_-vegetable.png" alt="Navratan Korma"/></div><div class="p-body"><h3>Navratan Korma</h3><p>Price : 100</p><button class="btn primary add-to-cart" data-id="navratan" data-name="Navratan Korma" data-price="100">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/VEG-JALFREZI.jpg" alt="Veg Jalfrezi"/></div><div class="p-body"><h3>Veg Jalfrezi</h3><p>Price : 70</p><button class="btn primary add-to-cart" data-id="jalfrezi" data-name="Veg Jalfrezi" data-price="70">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/vegetable-kolhapuri.jpg" alt="Veg Kolhapuri"/></div><div class="p-body"><h3>Veg Kolhapuri</h3><p>Price : 100</p><button class="btn primary add-to-cart" data-id="kolhapuri" data-name="Veg Kolhapuri" data-price="100">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.2</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/vegetable-biryani.jpg" alt="Veg Biryani"/></div><div class="p-body"><h3>Veg Biryani</h3><p>Price : 75</p><button class="btn primary add-to-cart" data-id="veg-biryani" data-name="Veg Biryani" data-price="75">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.0</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/vegetable-curry.jpeg" alt="Vegetable Curry"/></div><div class="p-body"><h3>Vegetable Curry</h3><p>Price : 120</p><button class="btn primary add-to-cart" data-id="veg-curry" data-name="Vegetable Curry" data-price="120">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.1</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/vegetable-masala.jpg" alt="Vegetable Masala"/></div><div class="p-body"><h3>Vegetable Masala</h3><p>Price : 90</p><button class="btn primary add-to-cart" data-id="veg-masala" data-name="Vegetable Masala" data-price="90">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 3.9</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/vegetable/vegetable-pakora.jpg" alt="Veg Pakora"/></div><div class="p-body"><h3>Veg Pakora</h3><p>Price : 60</p><button class="btn primary add-to-cart" data-id="veg-pakora" data-name="Veg Pakora" data-price="60">Add to cart</button></div></article>
      </div>

      <h2 class="section-head" id="south-indian">South Indian</h2>
      <div class="cards grid product-grid">
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/masala-dosa.jpg" alt="Masala Dosa"/></div><div class="p-body"><h3>Masala Dosa</h3><p>Price : 60</p><button class="btn primary add-to-cart" data-id="masala-dosa" data-name="Masala Dosa" data-price="60">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/idli-with-rice-flour.jpg" alt="Idli"/></div><div class="p-body"><h3>Idli</h3><p>Price : 30</p><button class="btn primary add-to-cart" data-id="idli" data-name="Idli" data-price="30">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.3</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/mysore-bonda.jpg" alt="Mysore Bonda"/></div><div class="p-body"><h3>Mysore Bonda</h3><p>Price : 30</p><button class="btn primary add-to-cart" data-id="mysore-bonda" data-name="Mysore Bonda" data-price="30">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.2</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/Butter-Masala-Dosa.png" alt="Butter Masala Dosa"/></div><div class="p-body"><h3>Butter Masala Dosa</h3><p>Price : 48</p><button class="btn primary add-to-cart" data-id="butter-dosa" data-name="Butter Masala Dosa" data-price="48">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.1</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/onion-uttapam.jpg" alt="Onion Uttapam"/></div><div class="p-body"><h3>Onion Uttapam</h3><p>Price : 45</p><button class="btn primary add-to-cart" data-id="onion-uttapam" data-name="Onion Uttapam" data-price="45">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.0</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/plain-dosa.jpeg" alt="Plain Dosa"/></div><div class="p-body"><h3>Plain Dosa</h3><p>Price : 40</p><button class="btn primary add-to-cart" data-id="plain-dosa" data-name="Plain Dosa" data-price="40">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 4.0</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/Rava-Uttapam.jpg" alt="Rava Uttapam"/></div><div class="p-body"><h3>Rava Uttapam</h3><p>Price : 35</p><button class="btn primary add-to-cart" data-id="rava-uttapam" data-name="Rava Uttapam" data-price="35">Add to cart</button></div></article>
        <article class="p-card"><div class="p-badges"><span class="rate">★ 3.9</span><button class="wish" aria-label="wishlist">♡</button></div><div class="p-img"><img loading="lazy" src="images/south%20indian/sambhar-vada.jpg" alt="Sambhar Vada"/></div><div class="p-body"><h3>Sambhar Vada</h3><p>Price : 34</p><button class="btn primary add-to-cart" data-id="sambhar-vada" data-name="Sambhar Vada" data-price="34">Add to cart</button></div></article>
      </div>
    </section>

    <aside class="rightbar">
      <h3 class="right-head">Go For Hunt</h3>
      <ul class="hunt-list">
        <li><a href="#biryani"><span class="avatar"><img src="images/biryani/Ambur-Chicken-Biryani.jpg" alt=""/></span> Biryani</a></li>
        <li><a href="#chicken"><span class="avatar"><img src="images/chicken/Handi-chicken.jpg" alt=""/></span> Chicken</a></li>
        <li><a href="#paneer"><span class="avatar"><img src="images/paneer/paneer-butter-masala.jpg" alt=""/></span> Paneer</a></li>
        <li><a href="#vegetable"><span class="avatar"><img src="images/vegetable/vegetable-kolhapuri.jpg" alt=""/></span> Vegetable</a></li>
        <li><a href="#chinese"><span class="avatar"><img src="images/chinese/veg-fried-rice.jpg" alt=""/></span> Chinese</a></li>
        <li><a href="#south-indian"><span class="avatar"><img src="images/south%20indian/masala-dosa.jpg" alt=""/></span> South-Indian</a></li>
      </ul>
    </aside>
  </main>



  <script src="assets/js/app.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Check for user data in URL parameters
      const urlParams = new URLSearchParams(window.location.search);
      const userData = urlParams.get('user');
      if (userData) {
        // Store user data in localStorage
        localStorage.setItem('user', userData);
        // Clean up the URL by removing the user parameter
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
      }
    });
  </script>
</body>
</html>



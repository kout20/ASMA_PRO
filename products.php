<?php include('server1.php') ?>
<!DOCTYPE html>
<html>
     <head>
          <title> Products </title>
          <link rel="stylesheet" href="products.css">
     </head>
    <body>
      <header>
<div id="logo">

<h1> AURELIA JEWERLIES</h1>
   </div>

<div id="search">
<form>
<input id="searchbar" type="search" placeholder="search for jewelry">
<button id="btn"> search</button>
</form>

</div>
<div id="log">
     <a href="login.html"> Login</a>
     <a href="cart.html"> <img src="PNG image.png" alt="cart"> </a>

</div>
</div>
<nav>
        <ul>
            <li> <a href="Home.html"> Home</a></li>
            <li> <a href="About us.html"> About us</a></li>
            <li> <a href="products.html"> products</a></li>
             <li> <a href="contact us.html"> Contact us</a></li>
        </ul>
      </nav>

  

    </header>
    
        

        
        <h1> Products </h1>
        <div class="Products">
        <div id="x">
            <form id="left"></form>
            <div class="control filter"></div>
            <div class="filters">
                 <label class="filter-label"> Filter by</label>
                 <select>
                    <option value="all"> All Products</option>
                    <option value="Bracelets"> Bracelets</option>
                    <option value="Rings"> Rings</option>
                    <option value="Earings"> Earings</option>
                    <option value="Necklaces"> Necklaces</option>

                 </select>
            </div>
        </div>
            </form><br>
            <form id="right"></form>
            <div class="control sort">
                 <label class="filter-label"> Sort by </label>
                 <select>
                    <option value="default"> Default sorting</option>
                    <option value="popularity"> Popularity</option>
                    <option value="rating"> Average Rating</option>
                    <option value="New Arrivals"> New Arrivals</option>
                    <option value="price low to high"> Price: Low to High</option>
                    <option value="price high to low"> Price: High to Low</option>

                 </select>
            </div>
            </form><br>
            
                <div class="product-card">
            <img src="Tulip.jpeg" alt="Bracelet1" width="250" height="300">
            <h3> Red Tulip Gold Bracelet </h3>
            <p> Stainless Steel Bracelet</p>
            <p class="Price"> 150 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>
    
            <div class="product-card">
            <img src="star necklace.jpeg" alt="Necklace" width="230" height="300">
            <h3> Sea Star Golden Necklace </h3>
            <p> Gold Plated Stainless Steel Necklace </p>
            <p class="Price"> 250 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            <div class="product-card">
            <img src="flower ring.jpeg" alt="Ring1" width="250" height="300">
            <h3> Flowery Silver Ring </h3>
            <p> Stainless Steel Ring with pink studs </p>
            <p class="Price"> 120 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            <div class="product-card">
            <img src="pearl earrings.jpeg" alt="Earrings1" width="250" height="300">
            <h3> Pearl Golden Earrings </h3>
            <p> Gold Plated Stainless Steel Earrings with a white pearl</p>
            <p class="Price"> 175 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            <div class="product-card">
            <img src="coins.jpeg" alt="Bracelet2" width="250" height="300">
            <h3> Coins Gold Bracelet </h3>
            <p> Stainless Steel Bracelet</p>
            <p class="Price"> 220 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            <div class="product-card">
            <img src="nail.jpeg" alt="Bracelet3" width="250" height="300">
            <h3> Gold Cartier Nail Bracelet </h3>
            <p> Stainless Steel Bracelet with Cartier Stamp</p>
            <p class="Price"> 125 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            <div class="product-card">
            <img src="sea star.jpeg" alt="Earrings2" width="270" height="300">
            <h3> Gold Sea Star Earrings </h3>
            <p> Stainless Steel Earrings with shells and pearls </p>
            <p class="Price"> 200 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            <div class="product-card">
            <img src="vancleef.jpeg" alt="Set" width="270" height="300">
            <h3>Gold  Van Cleef Black Set </h3>
            <p> Gold Plated Stainless Steel Bracelet, Necklace, Earings, Ring</p>
            <p class="Price"> 450 EGP </p>
            <button oneclick="AddToCart()"> Add to Cart </button>
            </div>

            
         </div> 
         
    </body>
</html>
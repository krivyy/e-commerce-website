<?php
session_start(); // Starting the session
ob_start(); // Start output buffering

// Debugging session data
var_dump($_SESSION);

ob_end_clean(); // Discard output from var_dump
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ecom</title>
    <link rel="stylesheet" href="css/gallary.css">
    <link rel="stylesheet" href="css/style.css">
    
    <script src="https://kit.fontawesome.com/d66fe15ff7.js"></script>
</head>
<body>




<div class="top-bar">
    <h2>e-commerce</h2>
    <?php if (isset($_SESSION["user_id"]) && !empty($_SESSION["user_id"])): ?>
        <span>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></span>
        <button id="logoutBtn">Logout</button>
    <?php else: ?>
        <a href="http://localhost/websiteproject/signin.php">Sign In</a>
    <?php endif; ?>
</div>


    <div class="nav-bar" id="navbar">
        <nav>
            <div class="linktext" id="linktext">
                    <a href="#">Top</a>
                    <a href="#Electronic">Electronic</a>
                    <a href="#clothing">Clothing</a>
                    <a href="#book">Books</a>
                    <a href="#Home/Kitchen">Home & Kitchen</a>
                    <input type="text" class="sch" placeholder="Search..">
                    <i class="fas fa-search search-icon"></i>
                    <a href="http://127.0.0.1:5501/cart.html" class="cart-link"><i class="fas fa-shopping-cart"></i> Cart</a>
                </div>
            </nav>
          </div>


          <h1>SPECIAL OFFER 10% OFF</h1>


    
          <div class="slideshow-container"></div>
          <div class="mySlides fade">
            <div class="numbertext"></div>
                <a href="http://127.0.0.1:5501/product-headphones.html"> <!-- Add link to the image -->
                    <img src="pictures/headphones.png" class="img1" style="width: 100%">
                </a>
            </div>
        
            <div class="mySlides fade">
                <div class="numbertext"></div>
                <a href="http://127.0.0.1:5501/product-hunger.html"> <!-- Add link to the image -->
                    <img src="pictures/book.png" style="width:100%">
                </a>
               
            </div>
        
            <div class="mySlides fade">
                <div class="numbertext"></div>
                <a href="http://127.0.0.1:5501/product-kindle.html"> <!-- Add link to the image -->
                    <img src="pictures/kindleupscale.png" style="width:100%">
                </a>
            </div>
        
            <!-- Next and previous buttons -->
            <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
            <a class="next" onclick="plusSlides(1)">&#10095;</a>
        </div>

  <section id="book">
        <h2>Books</h2>
        <div class="image-row">
          <div class="row">
              <div class="column">
                <a href="http://127.0.0.1:5501/product-hunger.html">
                  <img src="pictures/book.png" alt="hunger">
                  </a>
                  
              </div>
              <div class="column">
                <a href="http://127.0.0.1:5501/product-TTMC.html">
                  <img src="pictures/book1.png" alt="TTMC">
                  </a>
                  
              </div>
          </div>
      </div>
    </section>

    <section id="clothing">
        <h2>Clothing</h2>
            <div class="image-row">
              <div class="row">
                  <div class="column">
                  <a href="http://127.0.0.1:5501/product-jeans.html">
                      <img src="pictures/jeans.png" id="jeans" alt="jean" >
                      </a>
                      
                  </div>
                  <div class="column">
                  <a href="http://127.0.0.1:5501/product-jacket.html">
                      <img src="pictures/jacket.png" alt="jacket">
                      </a>
                      
                  </div>
              </div>
          </div>
    </section>

    <section id="Electronic">
        <h2>Electronic</h2>
            <div class="image-row">
              <div class="row">
                  <div class="column">
                  <a href="http://127.0.0.1:5501/product-headphones.html">
                      <img src="pictures/headphones1.png" id="headphones" alt="headphones" >
                      </a>
                      
                  </div>
                  <div class="column">
                  <a href="http://127.0.0.1:5501/product-kindle.html">
                      <img src="pictures/kindle.png" alt="kindle">
                      </a>
                      
                  </div>
              </div>
          </div>
    </section>
    <section id="Home/Kitchen">
        <h2>Home & Kitchen</h2>
            <div class="image-row">
              <div class="row">
                  <div class="column">
                  <a href="http://127.0.0.1:5501/product-toaster.html">
                      <img src="pictures/toaster.png" id="toast" alt="toast" >
                      </a>
                      
                  </div>
                  <div class="column">
                  <a href="http://127.0.0.1:5501/product-pan.html">
                      <img src="pictures/pan.png" alt="pan">
                      </a>
                      
                  </div>
              </div>
          </div>
    </section>
</div>

<script src="js/java.js"></script>

</body>
</html>

<style>
    /* This helps get the font onto the website i tried putting it on the style.css but idk php wont work with me doing that*/
    @font-face {
    font-family: "kondk";
    src: url(konkhmer-sleokchher-khmer-400-normal.ttf);
}
body, html {
    font-family: "kondk";
}


#logoutBtn{
    font-family: "kondk";
    background-color: #29488d;
    color: white;
    border: none;
    font-size: 16px;
    cursor: pointer;
}
</style>

<script>
    // The logout button function
    document.getElementById("logoutBtn")?.addEventListener("click", function() {
        // Fetches the logout.php which destroys the session
        fetch("logout.php", {
            method: "POST",
            body: "logout=true"
        })
        .then(response => response.text())
        .then(data => {
            // Refreshes the page if successful and if not it will print the error
            window.location.reload();
        })
        .catch(error => console.error("Error:", error));
    });
</script>



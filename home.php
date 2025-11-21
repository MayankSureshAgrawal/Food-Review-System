<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home</title>
    <link rel="stylesheet" href="CSS/home.css">
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="logo">FoodHub</div>
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="admin_login.php">Admin</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <img src="Image/home.png" alt="Tasty_Bites" width="100%" height="800px"><br>

    <h3>Choose a Dish</h3>

    

    <div class="dish-card">
        <a href="dish.php?dish_name=Pizza">
            <img src="Image/pizza.jpeg" alt="Pizza" width="150" height="150"><br>
            Pizza
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Burger">
            <img src="Image/burger.avif" alt="Burger" width="150" height="150"><br>
            Burger
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Pasta">
            <img src="Image/pasta.png" alt="Pasta" width="150" height="150"><br>
            Pasta
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Idli">
            <img src="Image/idli.webp" alt="Idli" width="150" height="150"><br>
            Idli
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Paani_Puri">
            <img src="Image/paani_puri.jpg" alt="Pani_puri" width="150" height="150"><br>
            Paani_Puri
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Soup">
            <img src="Image/soup.jpg" alt="Soup" width="150" height="150"><br>
            Soup
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Biryani">
            <img src="Image/biryani.jpg" alt="Biryani" width="150" height="150"><br>
            Biryani
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Ice Cream">
            <img src="Image/ice_cream.jpg" alt="Ice Cream" width="150" height="150"><br>
            Ice Cream
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Dhosa">
            <img src="Image/dhosa.jpg" alt="Dhosa" width="150" height="150"><br>
            Dhosa
        </a>
    </div>

    <div class="dish-card">
        <a href="dish.php?dish_name=Fries">
            <img src="Image/french_fries.webp" alt="Fries" width="150" height="150"><br>
            Fries
        </a>
    </div><br><br><br><br><br><br><br><br>


</body>
</html>

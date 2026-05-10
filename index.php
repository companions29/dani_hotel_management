<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dani International Hotel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: #f4f7f6; 
            text-align: center; 
            padding-top: 60px; 
            margin: 0;
        }
        .profile-img {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            border: 6px solid #c0392b;
            object-fit: cover;
            margin-bottom: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background-color: #ddd; /* ፎቶው እስኪመጣ ባዶ እንዳይመስል */
        }
        h1 { 
            color: #2c3e50; 
            font-size: 2.5rem; 
            margin-bottom: 30px;
        }
        .container { 
            display: flex; 
            justify-content: center; 
            gap: 40px; 
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .box { 
            background: white; 
            padding: 45px; 
            border-radius: 20px; 
            width: 320px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            border-top: 5px solid #c0392b;
        }
        .box:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .btn { 
            display: block; 
            padding: 14px; 
            background: #c0392b; 
            color: white; 
            text-decoration: none; 
            border-radius: 10px; 
            margin-top: 25px; 
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        .btn:hover { background: #e74c3c; }
        i { color: #c0392b; margin-bottom: 15px; }
    </style>
</head>
<body>

    <!-- 1. ፎቶው እንዲሰራ በፎልደሩ ውስጥ ያለውን ፎቶ ስም me.png ብለህ ቀይረው -->
    <img src="me.png" alt="Dani" class="profile-img">

    <h1>Welcome to Dani International Hotel</h1>
    
    <div class="container">
        <!-- Staff Section -->
        <div class="box">
            <i class="fas fa-user-shield fa-4x"></i>
            <h2>Hotel Staff</h2>
            <p>Manage guests, rooms, and hotel transactions securely.</p>
            <a href="hotel_login.php" class="btn">Login as Staff</a>
        </div>

        <!-- Guest Section -->
        <div class="box">
            <i class="fas fa-concierge-bell fa-4x"></i>
            <h2>Guest Portal</h2>
            <p>Access your stay details, room balance, and history.</p>
            <a href="guest_login.php" class="btn">Login as Guest</a>
        </div>
    </div>

</body>
</html>
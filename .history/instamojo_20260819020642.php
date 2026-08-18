```php
<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed Successfully</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8f8f8;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .success-container {
            background: white;
            width: 90%;
            max-width: 600px;
            padding: 50px 30px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            border-top: 6px solid #ed3b08;
        }

        .success-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 25px;
            background: #ed3b08;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            font-weight: bold;
        }

        h1 {
            color: #222;
            font-size: 32px;
            margin-bottom: 15px;
        }

        p {
            color: #777;
            font-size: 17px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .order-text {
            color: #ed3b08;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #ed3b08;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #d83205;
            transform: translateY(-2px);
        }

        .continue {
            margin-left: 10px;
            background: #333;
        }

        .continue:hover {
            background: #222;
        }

        .brand {
            margin-top: 30px;
            color: #ed3b08;
            font-size: 22px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="success-container">

        <div class="success-icon">
            ✓
        </div>

        <h1>Order Placed Successfully!</h1>

        <p>
            Thank you for your order! 🎉<br>
            Your order has been successfully placed and is now being processed.
        </p>

        <p>
            You will receive your order soon.
        </p>

        <a href="index.php" class="btn">Continue Shopping</a>

        <div class="brand">
            TrendCart
        </div>

    </div>

</body>
</html>
```

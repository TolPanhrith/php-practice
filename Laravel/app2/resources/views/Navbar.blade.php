<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        /* Navbar */
        nav {
            background: linear-gradient(90deg, #5c8c14, #f3e0fb);
            padding: 15px 40px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        nav ul li a {
            color: rgb(1, 1, 1);
            text-decoration: none;
            font-size: 17px;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 5px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            background-color: #FFD54F;
            color: #4A148C;
        }

        /* Content */
        section {
            padding: 30px;
        }

        /* Mobile */
        @media(max-width: 768px){

            nav ul {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

        }

    </style>

</head>

<body>

    <nav>
        <ul>
            <li><a href="/home">Home</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/products">Products</a></li>
            <li><a href="/employees">Employee</a></li>
            <li><a href="/student">Student</a></li>
            <li><a href="/switch">Switch</a></li>
            <li><a href="/contact">Contact</a></li>
        </ul>
    </nav>


    <section>
        @yield('content')
    </section>


</body>
</html>